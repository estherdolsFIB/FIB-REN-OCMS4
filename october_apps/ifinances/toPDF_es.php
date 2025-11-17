<?php
//include_once('../../config_impulsa/config_recursos.php');
include('../mpdf60/mpdf.php');
include('dades_form.php');
include('dades_resultats.php');


//define('FPDF_FONTPATH','mpdf60/font/');
$mpdf=new mPDF('utf-8','A4','','','15','15','50','0');
$mpdf->autoLangToFont=true;


$mpdf->SetHTMLHeader('
				 <table style="padding-bottom:50px">
					<tr>
						<td>
							<img style="margin-bottom:-20px;" src="img/banner_pdf1_vertical.png"/>
							<span style="color:#ccc; font-size:8px;margin-top:-20px; ">________________________________________________________________________________________________________________________________________________________________________________</span>
						</td>
					</tr>
				</table><p></p>');
$mpdf->SetHTMLFooter('
				<table width="100%" style="font-family:Raleway; color:#ffa101; font-size:13px">
					<tr>
						<td width="33%"></td>
						<td width="33%" align="center"><img src="//www.impulsabalears.org/images/newsletter/logo.jpg" width="100"/></td>
						<td width="33%" style="text-align: right;">{PAGENO}</td>
					</tr>
				</table>');
$cap = ' <html><head><link rel="stylesheet" type="text/css" href="//fonts.googleapis.com/css?family=Raleway" /><style>
    body {font-family: "dejavusanscondensed";}
    </style></head>';
$mpdf->writeHTML($cap);
$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:25px; color:#444; font-weight: normal;">Mis beneficios</span><br/><br/></div>');
$mpdf->WriteHTML('<h3 style="padding-top: 10px; padding-left: 60px; border: 0px; font-family: Georgia; color: #bdbdbd; margin: 0px 0px 0px 0px !important; text-align: left; background: url(\'//www.impulsabalears.org/images/imatges/dobles_comes.png\') 15px 0% no-repeat; background-position-x: 0%; background-size:100px"><span style="color: #bdbdbd; font-family: Georgia;"><i>Cómo se relacionan mi endeudamiento y mi rentabilidad</i></span></h3><br/>');
$mpdf->WriteHTML('<div><p style="font-family:Raleway; font-size:13px; color:#444; text-align:justify">Una favorable evolución del nivel de actividad de la empresa, expresada principalmente a través de la facturación, permite afrontar nuevas decisiones que supongan incrementar el actual nivel de endeudamiento. Esto es así, sobre todo, si la capitalización de dicho nivel de actividad (o rentabilidad económica) supera el coste financiero asumido para sostenerla. En este caso, no tan solo se contiene el riesgo financiero, sino que se produce un efecto apalancamiento positivo que añade un plus al retorno final de la inversión (o rentabilidad financiera).</span><br/><br/></div>');
$mpdf->WriteHTML('<img  src="img/1_'.$id_form.'/taula_subseccio1.png"/>');
$mpdf->WriteHTML('<img src="img/1_'.$id_form.'/taula_subseccio1_1.png"/>');

//llegenda
$mpdf->WriteHTML('<div style="text-align:center;"><br/><br/>
					<table style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal; padding:10px; margin: 10px 0 30px 0;">
						<tbody>
							<tr>
							<td style="width: 22px; padding:5px;">
								<img src="img/bolla_taronja.png"/>
							</td>
							<td style="padding-right:10px;">'.$desc_esc0.'</td>');

if ($llegenda_esc1=='visible') {
$mpdf->WriteHTML('
							<td style="width: 22px; padding:5px; visibility: '.$llegenda_esc1.'">
								<img src="img/bolla_negre.png"/>
							</td>
							<td style="padding-right:10px; visibility: '.$llegenda_esc1.'">'.$desc_esc1.'</td>');
}
if ($llegenda_esc2=='visible') {
$mpdf->WriteHTML('
							<td style="width: 22px; padding:5px; visibility: '.$llegenda_esc2.'">
								<img src="img/bolla_grisa.png"/>
							</td>
							<td style="padding-right:10px; visibility: '.$llegenda_esc2.'">'.$desc_esc2.'</td>');
}
if ($llegenda_esc3=='visible') {
$mpdf->WriteHTML('
							<td style="width: 22px; padding:5px; visibility: '.$llegenda_esc3.'">
								<img src="img/bolla_taronja2.png"/>
							</td>
							<td style=" visibility: '.$llegenda_esc3.'">'.$desc_esc3.'</td>');
}
$mpdf->WriteHTML('
						</tr>
						</tbody>
					</table>
				</div>
');
//definicions
$mpdf->WriteHTML('<div style="margin-top:30px;"><span style="color:#ccc; font-size:8px;">____________________________________________</span><br/>
				<p style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Definiciones:</span><br/>
				<span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Apalancamiento operativo: </span>
				<span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;"> relación entre la variación de los resultados ordinarios de explotación y la variación de la cifra de negocios.</span><br/>
				<span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Apalancamiento financiero: </span>
				<span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;"> efecto de la carga financiera sobre la rentabilidad.</span><br/>
				<span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Diferencial rentabilidad-coste financiero: </span>
				<span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;"> puntos porcentuales en los que la rentabilidad económica (ROA) excede el coste financiero medio.</span><br/>
				<span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Coeficiente de carga financiera: </span>
				<span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;"> porcentaje de beneficios disponibles una vez satisfechas las obligaciones financieras.</span><br/>
				</p></div>');

$mpdf->AddPage();

$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:25px; color:#444; font-weight: normal;">Mi estructura</span><br/><br/></div>');
$mpdf->WriteHTML('<h3 style="padding-top: 10px; padding-left: 60px; border: 0px; font-family: Georgia; color: #bdbdbd; margin: 0px 0px 0px 0px !important; text-align: left; background: url(\'//www.impulsabalears.org/images/imatges/dobles_comes.png\') 15px 0% no-repeat; background-position-x: 0%; background-size:100px"><span style="color: #bdbdbd; font-family: Georgia;"><i>Cómo capitalizo mi negocio y adquiero nuevas obligaciones financieras</i></span></h3><br/>');
$mpdf->WriteHTML('<div><p style="font-family:Raleway; font-size:13px; color:#444; text-align:justify">Las decisiones de endeudamiento e inversión alteran el riesgo financiero de la empresa en función de su estructura patrimonial. Desde esta perspectiva, cabe tener en cuenta la importancia de mantener, en todo momento, un grado de capitalización adecuado para hacer frente a los objetivos corporativos, analizar hasta qué punto la necesidad de acceder a fuentes externas de financiación es recurrente y, en cualquier caso, efectuar una distribución equilibrada de las obligaciones financieras a lo largo del tiempo.</span><br/><br/></div>');
$mpdf->WriteHTML('<img src="img/1_'.$id_form.'/taula_subseccio2.png"/>');
$mpdf->WriteHTML('<img src="img/1_'.$id_form.'/taula_subseccio2_2.png"/>');
//llegenda
$mpdf->WriteHTML('<div style="text-align:center;"><br/><br/>
					<table style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal; padding:10px; margin: 10px 0 30px 0;">
						<tbody>
							<tr>
							<td style="width: 22px; padding:5px;">
								<img src="img/bolla_taronja.png"/>
							</td>
							<td style="padding-right:10px;">'.$desc_esc0.'</td>');

if ($llegenda_esc1=='visible') {
$mpdf->WriteHTML('
							<td style="width: 22px; padding:5px; visibility: '.$llegenda_esc1.'">
								<img src="img/bolla_negre.png"/>
							</td>
							<td style="padding-right:10px; visibility: '.$llegenda_esc1.'">'.$desc_esc1.'</td>');
}
if ($llegenda_esc2=='visible') {
$mpdf->WriteHTML('
							<td style="width: 22px; padding:5px; visibility: '.$llegenda_esc2.'">
								<img src="img/bolla_grisa.png"/>
							</td>
							<td style="padding-right:10px; visibility: '.$llegenda_esc2.'">'.$desc_esc2.'</td>');
}
if ($llegenda_esc3=='visible') {
$mpdf->WriteHTML('
							<td style="width: 22px; padding:5px; visibility: '.$llegenda_esc3.'">
								<img src="img/bolla_taronja2.png"/>
							</td>
							<td style=" visibility: '.$llegenda_esc3.'">'.$desc_esc3.'</td>');
}
$mpdf->WriteHTML('
						</tr>
						</tbody>
					</table>
				</div>
');
//definicions
$mpdf->WriteHTML('<div style="margin-top:30px;"><span style="color:#ccc; font-size:8px;">____________________________________________</span><br/>
				<p style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Definiciones:</span><br/>
				<span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Autonomía financiera: </span>
				<span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;"> porcentaje que representa el patrimonio neto sobre la estructura del pasivo. </span><br/>
				<span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Endeudamiento: </span>
				<span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;"> relación entre el pasivo total y el patrimonio neto.</span><br/>
				<span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Obligaciones a largo plazo: </span>
				<span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;"> peso relativo del pasivo no corriente sobre el pasivo total.</span><br/>
				<span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Fondo de maniobra: </span>
				<span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;"> relación entre la deuda a largo plazo y el activo no corriente.</span><br/></p>
				</div>');

$mpdf->AddPage();

$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:25px; color:#444; font-weight: normal;">Mi capacidad de respuesta a corto plazo</span><br/><br/></div>');
$mpdf->WriteHTML('<h3 style="padding-top: 10px; padding-left: 60px; border: 0px; font-family: Georgia; color: #bdbdbd; margin: 0px 0px 0px 0px !important; text-align: left; background: url(\'//www.impulsabalears.org/images/imatges/dobles_comes.png\') 15px 0% no-repeat; background-position-x: 0%; background-size:100px"><span style="color: #bdbdbd; font-family: Georgia;"><i>Cómo afecta el estado de caja y la gestión de inventarios a mi liquidez</i></span></h3><br/>');
$mpdf->WriteHTML('<div><p style="font-family:Raleway; font-size:13px; color:#444; text-align:justify">Mantener en buena forma la tesorería de la empresa es esencial para asegurar que se pueden afrontar las obligaciones financieras a corto plazo sin generar costes adicionales. Una cuestión que mantiene una estrecha relación, especialmente en algunos ámbitos de actividad, con la gestión de los <i>stocks</i> y la capacidad de convertir en líquidos los activos disponibles. Se trata, en definitiva, de preservar la liquidez y mantener cualquier posible situación de impago lejos del negocio.</span><br/><br/></div>');
$mpdf->WriteHTML('<img src="img/1_'.$id_form.'/taula_subseccio3.png"/>');
$mpdf->WriteHTML('<img src="img/1_'.$id_form.'/taula_subseccio3_2.png"/>');
//llegenda
$mpdf->WriteHTML('<div style="text-align:center;"><br/><br/>
					<table style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal; padding:10px; margin: 10px 0 30px 0;">
						<tbody>
							<tr>
							<td style="width: 22px; padding:5px;">
								<img src="img/bolla_taronja.png"/>
							</td>
							<td style="padding-right:10px;">'.$desc_esc0.'</td>');

if ($llegenda_esc1=='visible') {
$mpdf->WriteHTML('
							<td style="width: 22px; padding:5px; visibility: '.$llegenda_esc1.'">
								<img src="img/bolla_negre.png"/>
							</td>
							<td style="padding-right:10px; visibility: '.$llegenda_esc1.'">'.$desc_esc1.'</td>');
}
if ($llegenda_esc2=='visible') {
$mpdf->WriteHTML('
							<td style="width: 22px; padding:5px; visibility: '.$llegenda_esc2.'">
								<img src="img/bolla_grisa.png"/>
							</td>
							<td style="padding-right:10px; visibility: '.$llegenda_esc2.'">'.$desc_esc2.'</td>');
}
if ($llegenda_esc3=='visible') {
$mpdf->WriteHTML('
							<td style="width: 22px; padding:5px; visibility: '.$llegenda_esc3.'">
								<img src="img/bolla_taronja2.png"/>
							</td>
							<td style=" visibility: '.$llegenda_esc3.'">'.$desc_esc3.'</td>');
}
$mpdf->WriteHTML('
						</tr>
						</tbody>
					</table>
				</div>
');
//definicions
$mpdf->WriteHTML('<div style="margin-top:30px;"><span style="color:#ccc; font-size:8px;">____________________________________________</span><br/>
				<p style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Definiciones:</span><br/>
				<span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Ratio de caja: </span>
				<span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;"> relación entre el efectivo y otros activos líquidos equivalentes y el pasivo corriente. </span><br/>
				<span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Test ácido: </span>
				<span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;"> relación entre el activo corriente, excepto existencias, y el pasivo corriente.</span><br/>
				<span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Periodo medio de cobro: </span>
				<span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;"> días de facturación necesarios para financiar la deuda comercial y otras cuentas a cobrar.</span><br/>
				<span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Liquidez: </span>
				<span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;"> relación entre el activo corriente y el pasivo corriente.</span><br/></p>
				</div>');

$mpdf->AddPage();

$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:25px; color:#444; font-weight: normal;">Mi capacidad de respuesta a largo plazo</span><br/><br/></div>');
$mpdf->WriteHTML('<h3 style="padding-top: 10px; padding-left: 60px; border: 0px; font-family: Georgia; color: #bdbdbd; margin: 0px 0px 0px 0px !important; text-align: left; background: url(\'//www.impulsabalears.org/images/imatges/dobles_comes.png\') 15px 0% no-repeat; background-position-x: 0%; background-size:100px"><span style="color: #bdbdbd; font-family: Georgia;"><i>Cómo el equilibrio entre derechos y obligaciones impacta sobre mi solvencia</i></span></h3><br/>');
$mpdf->WriteHTML('<div><p style="font-family:Raleway; font-size:13px; color:#444; text-align:justify">El principio de permanencia, que asume la empresa al inicio de su actividad, teje una particular trayectoria basada en decisiones de inversión y financiación que culminan en una variada carta de derechos y obligaciones. Disponer de fondos propios que apoyen la satisfacción de los compromisos adquiridos con terceros y generar anualmente resultados suficientes para mantener la estructura es fundamental para ejecutar nuevas acciones y, sobre todo, para convertir en marginal la probabilidad de quiebra.</span><br/><br/></div>');
$mpdf->WriteHTML('<img src="img/1_'.$id_form.'/taula_subseccio4.png"/>');
$mpdf->WriteHTML('<img src="img/1_'.$id_form.'/taula_subseccio4_2.png"/>');
//llegenda
$mpdf->WriteHTML('<div style="text-align:center;"><br/><br/>
					<table style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal; padding:10px; margin: 10px 0 30px 0;">
						<tbody>
							<tr>
							<td style="width: 22px; padding:5px;">
								<img src="img/bolla_taronja.png"/>
							</td>
							<td style="padding-right:10px;">'.$desc_esc0.'</td>');

if ($llegenda_esc1=='visible') {
$mpdf->WriteHTML('
							<td style="width: 22px; padding:5px; visibility: '.$llegenda_esc1.'">
								<img src="img/bolla_negre.png"/>
							</td>
							<td style="padding-right:10px; visibility: '.$llegenda_esc1.'">'.$desc_esc1.'</td>');
}
if ($llegenda_esc2=='visible') {
$mpdf->WriteHTML('
							<td style="width: 22px; padding:5px; visibility: '.$llegenda_esc2.'">
								<img src="img/bolla_grisa.png"/>
							</td>
							<td style="padding-right:10px; visibility: '.$llegenda_esc2.'">'.$desc_esc2.'</td>');
}
if ($llegenda_esc3=='visible') {
$mpdf->WriteHTML('
							<td style="width: 22px; padding:5px; visibility: '.$llegenda_esc3.'">
								<img src="img/bolla_taronja2.png"/>
							</td>
							<td style=" visibility: '.$llegenda_esc3.'">'.$desc_esc3.'</td>');
}
$mpdf->WriteHTML('
						</tr>
						</tbody>
					</table>
				</div>
');
//definicions
$mpdf->WriteHTML('<div style="margin-top:30px;"><span style="color:#ccc; font-size:8px;">____________________________________________</span><br/>
				<p style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Definiciones:</span><br/>
				<span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Ratio deuda/capital: </span>
				<span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;"> peso relativo del pasivo corriente y no corriente sobre la estructura del pasivo total.</span><br/>
				<span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Cobertura de intereses: </span>
				<span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;"> relación entre los resultados ordinarios antes de impuestos e intereses y los gastos financieros.</span><br/>
				<span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Cobertura de la deuda: </span>
				<span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;"> relación entre la deuda ordinaria total y los recursos líquidos generados.</span><br/>
				<span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Solvencia: </span>
				<span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;"> relación entre el activo total y el pasivo total.</span><br/></p>
				</div>');


$mpdf->SetHTMLHeader('
				 <table style="padding-bottom:50px">
					<tr>
						<td >
							<img width="950" style="margin-bottom:-20px;" src="img/banner_pdf1_horitzontal.png"/>
							<span style="color:#ccc; font-size:8px;margin-top:-20px; ">_______________________________________________________________________________________________________________________________________________________________________________________________________________________________________________________</span>
						</td>
					</tr>
				</table><p></p>');
$mpdf->SetHTMLFooter('
				<table width="100%" style="font-family:Raleway; color:#ffa101; font-size:13px">
					<tr>
						<td width="33%"></td>
						<td width="33%" align="center"><img src="//www.impulsabalears.org/images/newsletter/logo.jpg" width="100"/></td>
						<td width="33%" style="text-align: right;">{PAGENO}</td>
					</tr>
				</table>');
$mpdf->AddPage('L','','','','',15,13,45,0,10,10);

$mpdf->WriteHTML('<div ><span style="font-familiy:Raleway; font-size:25px; color:#444; font-weight: normal;">Anexo. Mis datos</span><br/><br/></div>');
$mpdf->WriteHTML('<table style="border:0; font-family:Raleway; font-size:13px; color:#444; vertical-align:top; text-align:center; margin-top:-15px;">
					<tr>
						<td width="250" style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;"></td>
						<td colspan="2" width="62" style="color:#fff; background-color:#ffa101; text-align:center; padding-top:5px; padding-bottom:5px;">'.$desc_esc0.'</td>
						<td colspan="2" width="62" style="color:#fff; background-color:#444; text-align:center; padding-top:5px; padding-bottom:5px;">'.$desc_esc1.'</td>
						<td colspan="2" width="62" style="color:#fff; background-color:#444; text-align:center; padding-top:5px; padding-bottom:5px;">'.$desc_esc2.'</td>
						<td colspan="2" width="62" style="color:#fff; background-color:#444; text-align:center; padding-top:5px; padding-bottom:5px;">'.$desc_esc3.'</td>
					</tr>
					<tr>
						<td width="250" style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal; text-align:left; padding-top:5px; padding-bottom:5px;">Balance</td>
						<td width="80" style="color:#ffa101; text-align:center; padding-top:5px; padding-bottom:5px;">Unidad</td>
						<td width="125" style="color:#ffa101; text-align:center; padding-top:5px; padding-bottom:5px;">Valor</td>
						<td width="125" style="color:#ffa101; text-align:center; padding-top:5px; padding-bottom:5px;">Valor</td>
						<td width="65" style="color:#ffa101; text-align:center; padding-top:5px; padding-bottom:5px;">Var.</td>
						<td width="125" style="color:#ffa101; text-align:center; padding-top:5px; padding-bottom:5px;">Valor</td>
						<td width="65" style="color:#ffa101; text-align:center; padding-top:5px; padding-bottom:5px;">Var.</td>
						<td width="125" style="color:#ffa101; text-align:center; padding-top:5px; padding-bottom:5px;">Valor</td>
						<td width="65" style="color:#ffa101; text-align:center; padding-top:5px; padding-bottom:5px;">Var.</td>
					</tr>');
$mpdf->WriteHTML('<tr>
					<td style="text-align:left;">Activo total</td>
					<td>'.str_replace('de euros','€',$text_unitats).'</td>
					<td>'.$actiu_total_esc0.'</td>
					<td>'.($actiu_total_esc1=='' ? '-' : $actiu_total_esc1).'</td>
					<td>'.($var_actiu_total_esc1=='' ? '-' : $var_actiu_total_esc1).'</td>
					<td>'.($actiu_total_esc2=='' ? '-' : $actiu_total_esc2).'</td>
					<td>'.($var_actiu_total_esc2=='' ? '-' : $var_actiu_total_esc2).'</td>
					<td>'.($actiu_total_esc3=='' ? '-' : $actiu_total_esc3).'</td>
					<td>'.($var_actiu_total_esc3=='' ? '-' : $var_actiu_total_esc3).'</td>
				  </tr>');
$mpdf->WriteHTML('<tr>
					<td style="text-align:left;">Activo no corriente</td>
					<td>'.str_replace('de euros','€',$text_unitats).'</td>
					<td>'.$actiu_no_corr_esc0.'</td>
					<td>'.($actiu_no_corr_esc1=='' ? '-' : $actiu_no_corr_esc1).'</td>
					<td>'.($var_actiu_no_corr_esc1=='' ? '-' : $var_actiu_no_corr_esc1).'</td>
					<td>'.($actiu_no_corr_esc2=='' ? '-' : $actiu_no_corr_esc2).'</td>
					<td>'.($var_actiu_no_corr_esc2=='' ? '-' : $var_actiu_no_corr_esc2).'</td>
					<td>'.($actiu_no_corr_esc3=='' ? '-' : $actiu_no_corr_esc3).'</td>
					<td>'.($var_actiu_no_corr_esc3=='' ? '-' : $var_actiu_no_corr_esc3).'</td>
				  </tr>');
$mpdf->WriteHTML('<tr>
					<td style="text-align:left;">Activo corriente</td>
					<td>'.str_replace('de euros','€',$text_unitats).'</td>
					<td>'.$actiu_corr_esc0.'</td>
					<td>'.($actiu_corr_esc1=='' ? '-' : $actiu_corr_esc1).'</td>
					<td>'.($var_actiu_corr_esc1=='' ? '-' : $var_actiu_corr_esc1).'</td>
					<td>'.($actiu_corr_esc2=='' ? '-' : $actiu_corr_esc2).'</td>
					<td>'.($var_actiu_corr_esc2=='' ? '-' : $var_actiu_corr_esc2).'</td>
					<td>'.($actiu_corr_esc3=='' ? '-' : $actiu_corr_esc3).'</td>
					<td>'.($var_actiu_corr_esc3=='' ? '-' : $var_actiu_corr_esc3).'</td>
				  </tr>');
$mpdf->WriteHTML('<tr>
					<td style="text-align:left;">Patrimonio neto</td>
					<td>'.str_replace('de euros','€',$text_unitats).'</td>
					<td>'.$patrimoni_net_esc0.'</td>
					<td>'.($patrimoni_net_esc1=='' ? '-' : $patrimoni_net_esc1).'</td>
					<td>'.($var_patrimoni_net_esc1=='' ? '-' : $var_patrimoni_net_esc1).'</td>
					<td>'.($patrimoni_net_esc2=='' ? '-' : $patrimoni_net_esc2).'</td>
					<td>'.($var_patrimoni_net_esc2=='' ? '-' : $var_patrimoni_net_esc2).'</td>
					<td>'.($patrimoni_net_esc3=='' ? '-' : $patrimoni_net_esc3).'</td>
					<td>'.($var_patrimoni_net_esc3=='' ? '-' : $var_patrimoni_net_esc3).'</td>
				  </tr>');
$mpdf->WriteHTML('<tr>
					<td style="text-align:left;">Pasivo no corriente</td>
					<td>'.str_replace('de euros','€',$text_unitats).'</td>
					<td>'.$passiu_no_corr_esc0.'</td>
					<td>'.($passiu_no_corr_esc1=='' ? '-' : $passiu_no_corr_esc1).'</td>
					<td>'.($var_passiu_no_corr_esc1=='' ? '-' : $var_passiu_no_corr_esc1).'</td>
					<td>'.($passiu_no_corr_esc2=='' ? '-' : $passiu_no_corr_esc2).'</td>
					<td>'.($var_passiu_no_corr_esc2=='' ? '-' : $var_passiu_no_corr_esc2).'</td>
					<td>'.($passiu_no_corr_esc3=='' ? '-' : $passiu_no_corr_esc3).'</td>
					<td>'.($var_passiu_no_corr_esc3=='' ? '-' : $var_passiu_no_corr_esc3).'</td>
				  </tr>');
$mpdf->WriteHTML('<tr>
					<td style="text-align:left;">Pasivo corriente</td>
					<td>'.str_replace('de euros','€',$text_unitats).'</td>
					<td>'.$passiu_corr_esc0.'</td>
					<td>'.($passiu_corr_esc1=='' ? '-' : $passiu_corr_esc1).'</td>
					<td>'.($var_passiu_corr_esc1=='' ? '-' : $var_passiu_corr_esc1).'</td>
					<td>'.($passiu_corr_esc2=='' ? '-' : $passiu_corr_esc2).'</td>
					<td>'.($var_passiu_corr_esc2=='' ? '-' : $var_passiu_corr_esc2).'</td>
					<td>'.($passiu_corr_esc3=='' ? '-' : $passiu_corr_esc3).'</td>
					<td>'.($var_passiu_corr_esc3=='' ? '-' : $var_passiu_corr_esc3).'</td>
				  </tr>');
$mpdf->WriteHTML('<tr>
					<td style="text-align:left;">Efectivo y activos líquidos equivalentes</td>
					<td>'.str_replace('de euros','€',$text_unitats).'</td>
					<td>'.$efectiu_esc0.'</td>
					<td>'.($efectiu_esc1 == '' ? '-' : $efectiu_esc1).'</td>
					<td>'.($var_efectiu_esc1 == '' ? '-' : $var_efectiu_esc1).'</td>
					<td>'.($efectiu_esc2 == '' ? '-' : $efectiu_esc2).'</td>
					<td>'.($var_efectiu_esc2 == '' ? '-' : $var_efectiu_esc2).'</td>
					<td>'.($efectiu_esc3 == '' ? '-' : $efectiu_esc3).'</td>
					<td>'.($var_efectiu_esc3 == '' ? '-' : $var_efectiu_esc3).'</td>
				  </tr>');
$mpdf->WriteHTML('<tr>
					<td style="text-align:left;">Existencias</td>
					<td>'.str_replace('de euros','€',$text_unitats).'</td>
					<td>'.$existencies_esc0.'</td>
					<td>'.($existencies_esc1=='' ? '-' : $existencies_esc1).'</td>
					<td>'.($var_existencies_esc1=='' ? '-' : $var_existencies_esc1).'</td>
					<td>'.($existencies_esc2=='' ? '-' : $existencies_esc2).'</td>
					<td>'.($var_existencies_esc2=='' ? '-' : $var_existencies_esc2).'</td>
					<td>'.($existencies_esc3=='' ? '-' : $existencies_esc3).'</td>
					<td>'.($var_existencies_esc3=='' ? '-' : $var_existencies_esc3).'</td>
				  </tr>');
$mpdf->WriteHTML('<tr>
					<td style="text-align:left;">Deudores comerciales y otras cuentas</td>
					<td>'.str_replace('de euros','€',$text_unitats).'</td>
					<td>'.$deutors_com_esc0.'</td>
					<td>'.($deutors_com_esc1=='' ? '-' : $deutors_com_esc1).'</td>
					<td>'.($var_deutors_com_esc1=='' ? '-' : $var_deutors_com_esc1).'</td>
					<td>'.($deutors_com_esc2=='' ? '-' : $deutors_com_esc2).'</td>
					<td>'.($var_deutors_com_esc2=='' ? '-' : $var_deutors_com_esc2).'</td>
					<td>'.($deutors_com_esc3=='' ? '-' : $deutors_com_esc3).'</td>
					<td>'.($var_deutors_com_esc3=='' ? '-' : $var_deutors_com_esc3).'</td>
				  </tr>');
$mpdf->WriteHTML('<tr>
					<td style="text-align:left;">Deuda ordinaria total</td>
					<td>'.str_replace('de euros','€',$text_unitats).'</td>
					<td>'.$deuta_ord_esc0.'</td>
					<td>'.($deuta_ord_esc1=='' ? '-' : $deuta_ord_esc1).'</td>
					<td>'.($var_deuta_ord_esc1=='' ? '-' : $var_deuta_ord_esc1).'</td>
					<td>'.($deuta_ord_esc2=='' ? '-' : $deuta_ord_esc2).'</td>
					<td>'.($var_deuta_ord_esc2=='' ? '-' : $var_deuta_ord_esc2).'</td>
					<td>'.($deuta_ord_esc3=='' ? '-' : $deuta_ord_esc3).'</td>
					<td>'.($var_deuta_ord_esc3=='' ? '-' : $var_deuta_ord_esc3).'</td>
				  </tr>');
$mpdf->WriteHTML('<tr>
						<td colspan="2" style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal; text-align:left; padding-top:5px; padding-bottom:5px;">Cuenta de resultados</td>
						<td width="100" style="color:#ffa101; text-align:center; padding-top:5px; padding-bottom:5px;"></td>
						<td width="100" style="color:#ffa101; text-align:center; padding-top:5px; padding-bottom:5px;"></td>
						<td width="60" style="color:#ffa101; text-align:center; padding-top:5px; padding-bottom:5px;"></td>
						<td width="100" style="color:#ffa101; text-align:center; padding-top:5px; padding-bottom:5px;"></td>
						<td width="60" style="color:#ffa101; text-align:center; padding-top:5px; padding-bottom:5px;"></td>
						<td width="100" style="color:#ffa101; text-align:center; padding-top:5px; padding-bottom:5px;"></td>
						<td width="60" style="color:#ffa101; text-align:center; padding-top:5px; padding-bottom:5px;"></td>
					</tr>');
$mpdf->WriteHTML('<tr>
					<td style="text-align:left;">Resultado antes de impuestos</td>
					<td>'.str_replace('de euros','€',$text_unitats).'</td>
					<td>'.$res_abans_imp_esc0.'</td>
					<td>'.($res_abans_imp_esc1=='' ? '-' : $res_abans_imp_esc1).'</td>
					<td>'.($var_res_abans_imp_esc1=='' ? '-' : $var_res_abans_imp_esc1).'</td>
					<td>'.($res_abans_imp_esc2=='' ? '-' : $res_abans_imp_esc2).'</td>
					<td>'.($var_res_abans_imp_esc2=='' ? '-' : $var_res_abans_imp_esc2).'</td>
					<td>'.($res_abans_imp_esc3=='' ? '-' : $res_abans_imp_esc3).'</td>
					<td>'.($var_res_abans_imp_esc3=='' ? '-' : $var_res_abans_imp_esc3).'</td>
				  </tr>');
$mpdf->WriteHTML('<tr>
					<td style="text-align:left;">Gastos financieros</td>
					<td>'.str_replace('de euros','€',$text_unitats).'</td>
					<td>'.$desp_finan_esc0.'</td>
					<td>'.($desp_finan_esc1=='' ? '-' : $desp_finan_esc1).'</td>
					<td>'.($var_desp_finan_esc1=='' ? '-' : $var_desp_finan_esc1).'</td>
					<td>'.($desp_finan_esc2=='' ? '-' : $desp_finan_esc2).'</td>
					<td>'.($var_desp_finan_esc2=='' ? '-' : $var_desp_finan_esc2).'</td>
					<td>'.($desp_finan_esc3=='' ? '-' : $desp_finan_esc3).'</td>
					<td>'.($var_desp_finan_esc3=='' ? '-' : $var_desp_finan_esc3).'</td>
				  </tr>');
$mpdf->WriteHTML('<tr>
					<td style="text-align:left;">%var. anual · EBIT</td>
					<td>'.str_replace('de euros','€',$text_unitats).'</td>
					<td>'.$ebit_esc0.'</td>
					<td>'.($ebit_esc1=='' ? '-' : $ebit_esc1).'</td>
					<td>'.($var_ebit_esc1=='' ? '-' : $var_ebit_esc1).'</td>
					<td>'.($ebit_esc2=='' ? '-' : $ebit_esc2).'</td>
					<td>'.($var_ebit_esc2=='' ? '-' : $var_ebit_esc2).'</td>
					<td>'.($ebit_esc3=='' ? '-' : $ebit_esc3).'</td>
					<td>'.($var_ebit_esc3=='' ? '-' : $var_ebit_esc3).'</td>
				  </tr>');
$mpdf->WriteHTML('<tr>
					<td style="text-align:left;">Cifra de negocios</td>
					<td>'.str_replace('de euros','€',$text_unitats).'</td>
					<td>'.$xifra_neg_esc0.'</td>
					<td>'.($xifra_neg_esc1 == '' ? '-' : $xifra_neg_esc1).'</td>
					<td>'.($var_xifra_neg_esc1 == '' ? '-' : $var_xifra_neg_esc1).'</td>
					<td>'.($xifra_neg_esc2 == '' ? '-' : $xifra_neg_esc2).'</td>
					<td>'.($var_xifra_neg_esc2 == '' ? '-' : $var_xifra_neg_esc2).'</td>
					<td>'.($xifra_neg_esc3 == '' ? '-' : $xifra_neg_esc3).'</td>
					<td>'.($var_xifra_neg_esc3 == '' ? '-' : $var_xifra_neg_esc3).'</td>
				  </tr>');
$mpdf->WriteHTML('<tr>
					<td style="text-align:left;">%var. anual · Cifra de negocios</td>
					<td>'.str_replace('de euros','€',$text_unitats).'</td>
					<td>'.$xifra_neg_var_esc0.'</td>
					<td>'.($xifra_neg_var_esc1=='' ? '-' : $xifra_neg_var_esc1).'</td>
					<td>'.($var_xifra_neg_var_esc1=='' ? '-' : $var_xifra_neg_var_esc1).'</td>
					<td>'.($xifra_neg_var_esc2=='' ? '-' : $xifra_neg_var_esc2).'</td>
					<td>'.($var_xifra_neg_var_esc2=='' ? '-' : $var_xifra_neg_var_esc2).'</td>
					<td>'.($xifra_neg_var_esc3=='' ? '-' : $xifra_neg_var_esc3).'</td>
					<td>'.($var_xifra_neg_var_esc3=='' ? '-' : $var_xifra_neg_var_esc3).'</td>
				  </tr>');
$mpdf->WriteHTML('<tr>
					<td style="text-align:left;">Cash-flow</td>
					<td>'.str_replace('de euros','€',$text_unitats).'</td>
					<td>'.$cashflow_esc0.'</td>
					<td>'.($cashflow_esc1=='' ? '-' : $cashflow_esc1).'</td>
					<td>'.($var_cashflow_esc1=='' ? '-' : $var_cashflow_esc1).'</td>
					<td>'.($cashflow_esc2=='' ? '-' : $cashflow_esc2).'</td>
					<td>'.($var_cashflow_esc2=='' ? '-' : $var_cashflow_esc2).'</td>
					<td>'.($cashflow_esc3=='' ? '-' : $cashflow_esc3).'</td>
					<td>'.($var_cashflow_esc3=='' ? '-' : $var_cashflow_esc3).'</td>
				  </tr>');
$mpdf->WriteHTML('</table>');
$mpdf->WriteHTML('<div style="margin-top:20px;"><span style="color:#ccc; font-size:8px;">____________________________________________</span><br/><br/><span style="font-familiy:Raleway; font-size:9.8px; color:#444; font-weight: normal; text-align:justify;">Los datos introducidos por el usuario no serán en ningún caso almacenados ni usados con ningún otro fin que ofrecer resultados en el momento de interactuar con esta i|aplicación. IMPULSA BALEARS no se responsabiliza del uso y/o las decisiones particulares que los usuarios lleven a cabo partir de dichos resultados.<br/><br/> <span style="color:#ffa101">Fecha del informe</span>:  '.$fecha_informe.'</span></div>');
$mpdf->Output('resultados_ifinanzas.pdf', 'D');  
//$mpdf->Output();   exit;

deleteDirectory('img/1_'.$id_form); exit;
?>


