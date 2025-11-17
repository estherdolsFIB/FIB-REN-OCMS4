<?php
//include_once('../../config_impulsa/config_recursos.php');
$idioma='ca';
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
							<img style="margin-bottom:-20px;" src="img/banner_pdf1_vertical_ca.png"/>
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
$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:25px; color:#444; font-weight: normal;">Els meus beneficis</span><br/><br/></div>');
$mpdf->WriteHTML('<h3 style="padding-top: 10px; padding-left: 60px; border: 0px; font-family: Georgia; color: #bdbdbd; margin: 0px 0px 0px 0px !important; text-align: left; background: url(\'//www.impulsabalears.org/images/imatges/dobles_comes.png\') 15px 0% no-repeat; background-position-x: 0%; background-size:100px"><span style="color: #bdbdbd; font-family: Georgia;"><i>Com es relacionen el meu endeutament i la meva rendibilitat</i></span></h3><br/>');
$mpdf->WriteHTML('<div><p style="font-family:Raleway; font-size:13px; color:#444; text-align:justify">Una evolució favorable del nivell d’activitat de l’empresa, expressada principalment a través de la facturació, permet afrontar noves decisions que suposin incrementar el nivell d’endeutament actual. Això és així, sobretot, si la capitalització d’aquest nivell d’activitat (o rendibilitat econòmica) supera el cost financer que s’ha assumit per sostenir-la. En aquest cas, no tan sols es conté el risc financer, sinó que es produeix un efecte palanquejament positiu que afegeix un plus al retorn final de la inversió (o rendibilitat financera).</span><br/><br/></div>');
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
				<p style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Definicions:</span><br/>
				<span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Palanquejament operatiu: </span>
				<span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;"> relació entre la variació dels resultats ordinaris d’explotació i la variació de la xifra de negocis.</span><br/>
				<span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Palanquejament financer: </span>
				<span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;"> efecte de la càrrega financera sobre la rendibilitat.</span><br/>
				<span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Diferencial rendibilitat-cost financer: </span>
				<span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;"> punts percentuals en què la rendibilitat econòmica (ROA) excedeix el cost financer mitjà.</span><br/>
				<span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Quocient de càrrega financera: </span>
				<span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;"> percentatge de beneficis disponibles una vegada satisfetes les obligacions financeres.</span><br/>
				</p></div>');

$mpdf->AddPage();

$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:25px; color:#444; font-weight: normal;">La meva estructura</span><br/><br/></div>');
$mpdf->WriteHTML('<h3 style="padding-top: 10px; padding-left: 60px; border: 0px; font-family: Georgia; color: #bdbdbd; margin: 0px 0px 0px 0px !important; text-align: left; background: url(\'//www.impulsabalears.org/images/imatges/dobles_comes.png\') 15px 0% no-repeat; background-position-x: 0%; background-size:100px"><span style="color: #bdbdbd; font-family: Georgia;"><i>Com capitalitzo el meu negoci i adquireixo noves obligacions financeres</i></span></h3><br/>');
$mpdf->WriteHTML('<div><p style="font-family:Raleway; font-size:13px; color:#444; text-align:justify">Les decisions d’endeutament i d’inversió alteren el risc financer de l’empresa en funció de la seva estructura patrimonial. Des d’aquesta perspectiva, cal tenir en compte la importància de mantenir, en tot moment, un grau de capitalització adequat per fer front als objectius corporatius, analitzar fins a quin punt la necessitat d’accedir a fonts externes de finançament és recurrent i, en qualsevol cas, efectuar una distribució equilibrada de les obligacions financeres al llarg del temps.</span><br/><br/></div>');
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
				<p style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Definicions:</span><br/>
				<span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Autonomia financera: </span>
				<span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;"> percentatge que representa el patrimoni net sobre l’estructura del passiu. </span><br/>
				<span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Endeutament: </span>
				<span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;"> relació entre el passiu total i el patrimoni net.</span><br/>
				<span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Obligacions a llarg termini: </span>
				<span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;"> pes relatiu del passiu no corrent sobre el passiu total.</span><br/>
				<span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Fons de maniobra: </span>
				<span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;"> relació entre el deute a llarg termini i l’actiu no corrent.</span><br/></p>
				</div>');

$mpdf->AddPage();

$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:25px; color:#444; font-weight: normal;">La meva capacitat de resposta a curt termini</span><br/><br/></div>');
$mpdf->WriteHTML('<h3 style="padding-top: 10px; padding-left: 60px; border: 0px; font-family: Georgia; color: #bdbdbd; margin: 0px 0px 0px 0px !important; text-align: left; background: url(\'//www.impulsabalears.org/images/imatges/dobles_comes.png\') 15px 0% no-repeat; background-position-x: 0%; background-size:100px"><span style="color: #bdbdbd; font-family: Georgia;"><i>Com afecta l’estat de caixa i la gestió d’inventaris a la meva liquiditat</i></span></h3><br/>');
$mpdf->WriteHTML('<div><p style="font-family:Raleway; font-size:13px; color:#444; text-align:justify">Mantenir en una bona forma la tresoreria de l’empresa és essencial per assegurar que es poden afrontar les obligacions financeres a curt termini sense generar costos addicionals. Una qüestió que manté una estreta relació, especialment en alguns àmbits d’activitat, amb la gestió dels estocs i la capacitat de convertir en líquids els actius disponibles. Es tracta, en definitiva, de preservar la liquiditat i de mantenir qualsevol possible situació d’impagament lluny del negoci.</span><br/><br/></div>');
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
				<p style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Definicions:</span><br/>
				<span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Ràtio de caixa: </span>
				<span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;"> relació entre l’efectiu i altres actius líquids equivalents i el passiu corrent. </span><br/>
				<span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Test àcid: </span>
				<span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;"> relació entre l’actiu corrent, excepte existències, i el passiu corrent.</span><br/>
				<span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Període mitjà de cobrament: </span>
				<span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;"> dies de facturació necessaris per finançar el deute comercial i altres comptes a cobrar.</span><br/>
				<span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Liquiditat: </span>
				<span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;"> relació entre l’actiu corrent i el passiu corrent.</span><br/></p>
				</div>');

$mpdf->AddPage();

$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:25px; color:#444; font-weight: normal;">La meva capacitat de resposta a llarg termini</span><br/><br/></div>');
$mpdf->WriteHTML('<h3 style="padding-top: 10px; padding-left: 60px; border: 0px; font-family: Georgia; color: #bdbdbd; margin: 0px 0px 0px 0px !important; text-align: left; background: url(\'//www.impulsabalears.org/images/imatges/dobles_comes.png\') 15px 0% no-repeat; background-position-x: 0%; background-size:100px"><span style="color: #bdbdbd; font-family: Georgia;"><i>Com l’equilibri entre drets i obligacions impacta sobre la meva solvència</i></span></h3><br/>');
$mpdf->WriteHTML('<div><p style="font-family:Raleway; font-size:13px; color:#444; text-align:justify">El principi de permanència, que assumeix l’empresa a l’inici de l’activitat, teixeix una trajectòria particular basada en decisions d’inversió i finançament que culminen en una carta variada de drets i obligacions. Disposar de fons propis que recolzin la satisfacció dels compromisos adquirits amb tercers i generar anualment resultats suficients per mantenir l’estructura és fonamental per executar noves accions i, sobretot, per convertir en marginal la probabilitat de fallida.</span><br/><br/></div>');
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
				<p style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Definicions:</span><br/>
				<span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Ràtio deute/capital: </span>
				<span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;"> pes relatiu del passiu corrent i no corrent sobre l’estructura del passiu total.</span><br/>
				<span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Cobertura d’interessos: </span>
				<span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;"> relació entre els resultats ordinaris abans d’impostos i interessos i les despeses financeres.</span><br/>
				<span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Cobertura del deute: </span>
				<span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;"> relació entre el deute ordinari total i els recursos líquids generats.</span><br/>
				<span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Solvència: </span>
				<span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;"> relació entre l’actiu total i el passiu total.</span><br/></p>
				</div>');


$mpdf->SetHTMLHeader('
				 <table style="padding-bottom:50px">
					<tr>
						<td >
							<img width="950" style="margin-bottom:-20px;" src="img/banner_pdf1_horitzontal_ca.png"/>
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
$mpdf->AddPage('L','','','','',15,10,45,0,10,10);

$mpdf->WriteHTML('<div ><span style="font-familiy:Raleway; font-size:25px; color:#444; font-weight: normal;">Annex. Les meves dades</span><br/><br/></div>');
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
					<td style="text-align:left;">Actiu total</td>
					<td>'.str_replace('euros','€',$text_unitats).'</td>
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
					<td>'.str_replace('euros','€',$text_unitats).'</td>
					<td>'.$actiu_no_corr_esc0.'</td>
					<td>'.($actiu_no_corr_esc1=='' ? '-' : $actiu_no_corr_esc1).'</td>
					<td>'.($var_actiu_no_corr_esc1=='' ? '-' : $var_actiu_no_corr_esc1).'</td>
					<td>'.($actiu_no_corr_esc2=='' ? '-' : $actiu_no_corr_esc2).'</td>
					<td>'.($var_actiu_no_corr_esc2=='' ? '-' : $var_actiu_no_corr_esc2).'</td>
					<td>'.($actiu_no_corr_esc3=='' ? '-' : $actiu_no_corr_esc3).'</td>
					<td>'.($var_actiu_no_corr_esc3=='' ? '-' : $var_actiu_no_corr_esc3).'</td>
				  </tr>');
$mpdf->WriteHTML('<tr>
					<td style="text-align:left;">Actiu corrent</td>
					<td>'.str_replace('euros','€',$text_unitats).'</td>
					<td>'.$actiu_corr_esc0.'</td>
					<td>'.($actiu_corr_esc1=='' ? '-' : $actiu_corr_esc1).'</td>
					<td>'.($var_actiu_corr_esc1=='' ? '-' : $var_actiu_corr_esc1).'</td>
					<td>'.($actiu_corr_esc2=='' ? '-' : $actiu_corr_esc2).'</td>
					<td>'.($var_actiu_corr_esc2=='' ? '-' : $var_actiu_corr_esc2).'</td>
					<td>'.($actiu_corr_esc3=='' ? '-' : $actiu_corr_esc3).'</td>
					<td>'.($var_actiu_corr_esc3=='' ? '-' : $var_actiu_corr_esc3).'</td>
				  </tr>');
$mpdf->WriteHTML('<tr>
					<td style="text-align:left;">Patrimoni net</td>
					<td>'.str_replace('euros','€',$text_unitats).'</td>
					<td>'.$patrimoni_net_esc0.'</td>
					<td>'.($patrimoni_net_esc1=='' ? '-' : $patrimoni_net_esc1).'</td>
					<td>'.($var_patrimoni_net_esc1=='' ? '-' : $var_patrimoni_net_esc1).'</td>
					<td>'.($patrimoni_net_esc2=='' ? '-' : $patrimoni_net_esc2).'</td>
					<td>'.($var_patrimoni_net_esc2=='' ? '-' : $var_patrimoni_net_esc2).'</td>
					<td>'.($patrimoni_net_esc3=='' ? '-' : $patrimoni_net_esc3).'</td>
					<td>'.($var_patrimoni_net_esc3=='' ? '-' : $var_patrimoni_net_esc3).'</td>
				  </tr>');
$mpdf->WriteHTML('<tr>
					<td style="text-align:left;">Passiu no corrent</td>
					<td>'.str_replace('euros','€',$text_unitats).'</td>
					<td>'.$passiu_no_corr_esc0.'</td>
					<td>'.($passiu_no_corr_esc1=='' ? '-' : $passiu_no_corr_esc1).'</td>
					<td>'.($var_passiu_no_corr_esc1=='' ? '-' : $var_passiu_no_corr_esc1).'</td>
					<td>'.($passiu_no_corr_esc2=='' ? '-' : $passiu_no_corr_esc2).'</td>
					<td>'.($var_passiu_no_corr_esc2=='' ? '-' : $var_passiu_no_corr_esc2).'</td>
					<td>'.($passiu_no_corr_esc3=='' ? '-' : $passiu_no_corr_esc3).'</td>
					<td>'.($var_passiu_no_corr_esc3=='' ? '-' : $var_passiu_no_corr_esc3).'</td>
				  </tr>');
$mpdf->WriteHTML('<tr>
					<td style="text-align:left;">Passiu corrent</td>
					<td>'.str_replace('euros','€',$text_unitats).'</td>
					<td>'.$passiu_corr_esc0.'</td>
					<td>'.($passiu_corr_esc1=='' ? '-' : $passiu_corr_esc1).'</td>
					<td>'.($var_passiu_corr_esc1=='' ? '-' : $var_passiu_corr_esc1).'</td>
					<td>'.($passiu_corr_esc2=='' ? '-' : $passiu_corr_esc2).'</td>
					<td>'.($var_passiu_corr_esc2=='' ? '-' : $var_passiu_corr_esc2).'</td>
					<td>'.($passiu_corr_esc3=='' ? '-' : $passiu_corr_esc3).'</td>
					<td>'.($var_passiu_corr_esc3=='' ? '-' : $var_passiu_corr_esc3).'</td>
				  </tr>');
$mpdf->WriteHTML('<tr>
					<td style="text-align:left;">Efectiu i actius líquids equivalents</td>
					<td>'.str_replace('euros','€',$text_unitats).'</td>
					<td>'.$efectiu_esc0.'</td>
					<td>'.($efectiu_esc1 == '' ? '-' : $efectiu_esc1).'</td>
					<td>'.($var_efectiu_esc1 == '' ? '-' : $var_efectiu_esc1).'</td>
					<td>'.($efectiu_esc2 == '' ? '-' : $efectiu_esc2).'</td>
					<td>'.($var_efectiu_esc2 == '' ? '-' : $var_efectiu_esc2).'</td>
					<td>'.($efectiu_esc3 == '' ? '-' : $efectiu_esc3).'</td>
					<td>'.($var_efectiu_esc3 == '' ? '-' : $var_efectiu_esc3).'</td>
				  </tr>');
$mpdf->WriteHTML('<tr>
					<td style="text-align:left;">Existències</td>
					<td>'.str_replace('euros','€',$text_unitats).'</td>
					<td>'.$existencies_esc0.'</td>
					<td>'.($existencies_esc1=='' ? '-' : $existencies_esc1).'</td>
					<td>'.($var_existencies_esc1=='' ? '-' : $var_existencies_esc1).'</td>
					<td>'.($existencies_esc2=='' ? '-' : $existencies_esc2).'</td>
					<td>'.($var_existencies_esc2=='' ? '-' : $var_existencies_esc2).'</td>
					<td>'.($existencies_esc3=='' ? '-' : $existencies_esc3).'</td>
					<td>'.($var_existencies_esc3=='' ? '-' : $var_existencies_esc3).'</td>
				  </tr>');
$mpdf->WriteHTML('<tr>
					<td style="text-align:left;">Deutors comercials i altres comptes</td>
					<td>'.str_replace('euros','€',$text_unitats).'</td>
					<td>'.$deutors_com_esc0.'</td>
					<td>'.($deutors_com_esc1=='' ? '-' : $deutors_com_esc1).'</td>
					<td>'.($var_deutors_com_esc1=='' ? '-' : $var_deutors_com_esc1).'</td>
					<td>'.($deutors_com_esc2=='' ? '-' : $deutors_com_esc2).'</td>
					<td>'.($var_deutors_com_esc2=='' ? '-' : $var_deutors_com_esc2).'</td>
					<td>'.($deutors_com_esc3=='' ? '-' : $deutors_com_esc3).'</td>
					<td>'.($var_deutors_com_esc3=='' ? '-' : $var_deutors_com_esc3).'</td>
				  </tr>');
$mpdf->WriteHTML('<tr>
					<td style="text-align:left;">Deuta ordinària total</td>
					<td>'.str_replace('euros','€',$text_unitats).'</td>
					<td>'.$deuta_ord_esc0.'</td>
					<td>'.($deuta_ord_esc1=='' ? '-' : $deuta_ord_esc1).'</td>
					<td>'.($var_deuta_ord_esc1=='' ? '-' : $var_deuta_ord_esc1).'</td>
					<td>'.($deuta_ord_esc2=='' ? '-' : $deuta_ord_esc2).'</td>
					<td>'.($var_deuta_ord_esc2=='' ? '-' : $var_deuta_ord_esc2).'</td>
					<td>'.($deuta_ord_esc3=='' ? '-' : $deuta_ord_esc3).'</td>
					<td>'.($var_deuta_ord_esc3=='' ? '-' : $var_deuta_ord_esc3).'</td>
				  </tr>');
$mpdf->WriteHTML('<tr>
						<td colspan="2" style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal; text-align:left; padding-top:5px; padding-bottom:5px;">Compte de resultats</td>
						<td width="100" style="color:#ffa101; text-align:center; padding-top:5px; padding-bottom:5px;"></td>
						<td width="100" style="color:#ffa101; text-align:center; padding-top:5px; padding-bottom:5px;"></td>
						<td width="60" style="color:#ffa101; text-align:center; padding-top:5px; padding-bottom:5px;"></td>
						<td width="100" style="color:#ffa101; text-align:center; padding-top:5px; padding-bottom:5px;"></td>
						<td width="60" style="color:#ffa101; text-align:center; padding-top:5px; padding-bottom:5px;"></td>
						<td width="100" style="color:#ffa101; text-align:center; padding-top:5px; padding-bottom:5px;"></td>
						<td width="60" style="color:#ffa101; text-align:center; padding-top:5px; padding-bottom:5px;"></td>
					</tr>');
$mpdf->WriteHTML('<tr>
					<td style="text-align:left;">Resultats abans impostos</td>
					<td>'.str_replace('euros','€',$text_unitats).'</td>
					<td>'.$res_abans_imp_esc0.'</td>
					<td>'.($res_abans_imp_esc1=='' ? '-' : $res_abans_imp_esc1).'</td>
					<td>'.($var_res_abans_imp_esc1=='' ? '-' : $var_res_abans_imp_esc1).'</td>
					<td>'.($res_abans_imp_esc2=='' ? '-' : $res_abans_imp_esc2).'</td>
					<td>'.($var_res_abans_imp_esc2=='' ? '-' : $var_res_abans_imp_esc2).'</td>
					<td>'.($res_abans_imp_esc3=='' ? '-' : $res_abans_imp_esc3).'</td>
					<td>'.($var_res_abans_imp_esc3=='' ? '-' : $var_res_abans_imp_esc3).'</td>
				  </tr>');
$mpdf->WriteHTML('<tr>
					<td style="text-align:left;">Despeses financeres</td>
					<td>'.str_replace('euros','€',$text_unitats).'</td>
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
					<td>'.str_replace('euros','€',$text_unitats).'</td>
					<td>'.$ebit_esc0.'</td>
					<td>'.($ebit_esc1=='' ? '-' : $ebit_esc1).'</td>
					<td>'.($var_ebit_esc1=='' ? '-' : $var_ebit_esc1).'</td>
					<td>'.($ebit_esc2=='' ? '-' : $ebit_esc2).'</td>
					<td>'.($var_ebit_esc2=='' ? '-' : $var_ebit_esc2).'</td>
					<td>'.($ebit_esc3=='' ? '-' : $ebit_esc3).'</td>
					<td>'.($var_ebit_esc3=='' ? '-' : $var_ebit_esc3).'</td>
				  </tr>');
$mpdf->WriteHTML('<tr>
					<td style="text-align:left;">Xifra de negocis</td>
					<td>'.str_replace('euros','€',$text_unitats).'</td>
					<td>'.$xifra_neg_esc0.'</td>
					<td>'.($xifra_neg_esc1 == '' ? '-' : $xifra_neg_esc1).'</td>
					<td>'.($var_xifra_neg_esc1 == '' ? '-' : $var_xifra_neg_esc1).'</td>
					<td>'.($xifra_neg_esc2 == '' ? '-' : $xifra_neg_esc2).'</td>
					<td>'.($var_xifra_neg_esc2 == '' ? '-' : $var_xifra_neg_esc2).'</td>
					<td>'.($xifra_neg_esc3 == '' ? '-' : $xifra_neg_esc3).'</td>
					<td>'.($var_xifra_neg_esc3 == '' ? '-' : $var_xifra_neg_esc3).'</td>
				  </tr>');
$mpdf->WriteHTML('<tr>
					<td style="text-align:left;">%var. anual · Xifra de negocis</td>
					<td>'.str_replace('euros','€',$text_unitats).'</td>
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
					<td>'.str_replace('euros','€',$text_unitats).'</td>
					<td>'.$cashflow_esc0.'</td>
					<td>'.($cashflow_esc1=='' ? '-' : $cashflow_esc1).'</td>
					<td>'.($var_cashflow_esc1=='' ? '-' : $var_cashflow_esc1).'</td>
					<td>'.($cashflow_esc2=='' ? '-' : $cashflow_esc2).'</td>
					<td>'.($var_cashflow_esc2=='' ? '-' : $var_cashflow_esc2).'</td>
					<td>'.($cashflow_esc3=='' ? '-' : $cashflow_esc3).'</td>
					<td>'.($var_cashflow_esc3=='' ? '-' : $var_cashflow_esc3).'</td>
				  </tr>');
$mpdf->WriteHTML('</table>');
$mpdf->WriteHTML('<div style="margin-top:20px;"><span style="color:#ccc; font-size:8px;">____________________________________________</span><br/><br/><span style="font-familiy:Raleway; font-size:9.6px; color:#444; font-weight: normal; text-align:justify;">Les dades introduïdes per l’usuari no seran en cap cas emmagatzemades ni utilitzades amb cap altra finalitat que no sigui oferir resultats en el moment d’interactuar amb aquesta i|aplicació. IMPULSA BALEARS no es responsabilitza de l’ús i/o les decisions particulars que els usuaris duguin a terme a partir d’aquets resultats.<br/><br/> <span style="color:#ffa101">Data de l\'informe</span>:  '.$fecha_informe.'</span></div>');
$mpdf->Output('resultats_ifinances.pdf', 'D');  
//$mpdf->Output();   exit;

deleteDirectory('img/1_'.$id_form); exit;
?>


