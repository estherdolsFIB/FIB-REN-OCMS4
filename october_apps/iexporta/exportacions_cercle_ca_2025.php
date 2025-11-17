
<!DOCTYPE html>
<html>
  <head>
    
    <meta charset="UTF-8">
<meta name="description" content="Free Web tutorials">
<meta name="keywords" content="HTML,CSS,XML,JavaScript">
<meta name="author" content="Hege Refsnes">
<?php
$sector;
if(!isset($_GET["sector"])){
	$sector=0;
	
}else{
	$sector = $_GET["sector"];
}
		
$any;
if(empty($_GET['any'])){
	$any='2024';
}else{
	$any=$_GET['any'];
}
?>
<script type="text/javascript">
	function valueselect(sel) {
		  var value = sel.options[sel.selectedIndex].value;
		  window.location.href = "exportacions_cercle_ca_2025.php?sector="+value+"&any=<?php echo $any; ?>";
	   }
</script>
<?php


if($any=='2013'){ 
$paisos_cercle="if(d.sname=='França'){d.stotal=99799.93363;}else if(d.sname=='Països Baixos'){d.stotal=10247.25274;}else if(d.sname=='Alemanya'){d.stotal=75159.15499;}else if(d.sname=='Itàlia'){d.stotal=34265.22785;}else if(d.sname=='Irlanda'){d.stotal=775.9542;}else if(d.sname=='Grècia'){d.stotal=5159.96664;}else if(d.sname=='Portugal'){d.stotal=22028.39693;}else if(d.sname=='Bèlgica'){d.stotal=9378.13724;}else if(d.sname=='Luxemburg'){d.stotal=309.64927;}else if(d.sname=='Finlàndia'){d.stotal=978.87274;}else if(d.sname=='Àustria'){d.stotal=2694.56252;}else if(d.sname=='Malta'){d.stotal=517.71695;}else if(d.sname=='Estònia'){d.stotal=616.71576;}else if(d.sname=='Letònia'){d.stotal=191.95947;}else if(d.sname=='Lituània'){d.stotal=197.76382;}else if(d.sname=='Eslovàquia'){d.stotal=146.42385;}else if(d.sname=='Eslovènia'){d.stotal=1606.14274;}else if(d.sname=='Xipre'){d.stotal=507.14353;}else if(d.sname=='Regne Unit'){d.stotal=26944.36928;}else if(d.sname=='Dinamarca'){d.stotal=7613.30221;}else if(d.sname=='Suècia'){d.stotal=2845.29178;}else if(d.sname=='Polònia'){d.stotal=3535.24391;}else if(d.sname=='República Txeca'){d.stotal=5407.18055;}else if(d.sname=='Hongria'){d.stotal=117126.5425;}else if(d.sname=='Romania'){d.stotal=299.56606;}else if(d.sname=='Bulgària'){d.stotal=735.7923;}else if(d.sname=='Croàcia'){d.stotal=452.93361;}else if(d.sname=='Islàndia'){d.stotal=101.20068;}else if(d.sname=='Noruega'){d.stotal=1020.15614;}else if(d.sname=='Liechtenstein'){d.stotal=4.1515;}else if(d.sname=='Suïssa'){d.stotal=12168.55288;}else if(d.sname=='illes Fèroe'){d.stotal=474.61838;}else if(d.sname=='Andorra'){d.stotal=1745.11961;}else if(d.sname=='Gibraltar'){d.stotal=1561.05396;}else if(d.sname=='Ciutat del Vaticà'){d.stotal=14.1216;}else if(d.sname=='San Marino'){d.stotal=73.27426;}else if(d.sname=='Turquia'){d.stotal=10522.95994;}else if(d.sname=='Albània'){d.stotal=4.606;}else if(d.sname=='Ucraïna'){d.stotal=800.23426;}else if(d.sname=='Bielorússia'){d.stotal=403.32593;}else if(d.sname=='Rússia'){d.stotal=1395.98668;}else if(d.sname=='Geòrgia'){d.stotal=133.05857;}else if(d.sname=='Armènia'){d.stotal=24.89038;}else if(d.sname=='Azerbaidjan'){d.stotal=178.85688;}else if(d.sname=='Bòsnia i Hercegovina'){d.stotal=41.34541;}else if(d.sname=='Kosovo'){d.stotal=0.01828;}else if(d.sname=='Macedònia'){d.stotal=6.62109;}else if(d.sname=='Montenegro'){d.stotal=234.40139;}else if(d.sname=='Sèrbia'){d.stotal=109.39854;}else if(d.sname=='Líban'){d.stotal=392.17879;}else if(d.sname=='Iraq'){d.stotal=100;}else if(d.sname=='Iran'){d.stotal=58.77921;}else if(d.sname=='Israel'){d.stotal=1415.80515;}else if(d.sname=='Jordània'){d.stotal=89.19741;}else if(d.sname=='Aràbia Saudita'){d.stotal=353.07425;}else if(d.sname=='Kuwait'){d.stotal=185.42829;}else if(d.sname=='Bahrain'){d.stotal=255.92763;}else if(d.sname=='Qatar'){d.stotal=220.29428;}else if(d.sname=='Emiratos Árabes Unidos'){d.stotal=1031.11386;}else if(d.sname=='Omán'){d.stotal=70.92979;}else if(d.sname=='Kazajstán'){d.stotal=217.52323;}else if(d.sname=='Turkmenistán'){d.stotal=1.53;}else if(d.sname=='Uzbekistan'){d.stotal=0.8966;}else if(d.sname=='Afganistan'){d.stotal=0.2;}else if(d.sname=='Pakistan'){d.stotal=17.78001;}else if(d.sname=='Índia'){d.stotal=55.46978;}else if(d.sname=='Sri Lanka'){d.stotal=59.32033;}else if(d.sname=='Mongòlia'){d.stotal=49.80518;}else if(d.sname=='China'){d.stotal=13611.98667;}else if(d.sname=='Corea del Sud'){d.stotal=454.7666;}else if(d.sname=='Japó'){d.stotal=5379.26396;}else if(d.sname=='Taiwan'){d.stotal=309.51617;}else if(d.sname=='Hong-Kong'){d.stotal=10715.92883;}else if(d.sname=='Macau'){d.stotal=43.62409;}else if(d.sname=='illes Maldives'){d.stotal=6.13165;}else if(d.sname=='Tailàndia'){d.stotal=3688.22749;}else if(d.sname=='Vietnam'){d.stotal=4332.44858;}else if(d.sname=='Indonèsia'){d.stotal=60.58765;}else if(d.sname=='Malàisia'){d.stotal=217.99309;}else if(d.sname=='Singapur'){d.stotal=969.69256;}else if(d.sname=='Filipines'){d.stotal=58.28562;}else if(d.sname=='Marroc'){d.stotal=2724.64804;}else if(d.sname=='Algèria'){d.stotal=3816.44639;}else if(d.sname=='Tunícia'){d.stotal=635.37635;}else if(d.sname=='Líbia'){d.stotal=167.12784;}else if(d.sname=='Egipte'){d.stotal=400.81201;}else if(d.sname=='Mauritània'){d.stotal=3536.67857;}else if(d.sname=='Mali'){d.stotal=26.052;}else if(d.sname=='Burkina Faso'){d.stotal=1.2;}else if(d.sname=='Níger'){d.stotal=79.575;}else if(d.sname=='Cap Verd'){d.stotal=554.06055;}else if(d.sname=='Senegal'){d.stotal=166.0622;}else if(d.sname=='Gàmbia'){d.stotal=1.3;}else if(d.sname=='Guinea'){d.stotal=6.8;}else if(d.sname=='Costa d\'Ivori'){d.stotal=8.5;}else if(d.sname=='Ghana'){d.stotal=57.378;}else if(d.sname=='Togo'){d.stotal=0.2;}else if(d.sname=='Benín'){d.stotal=2.8;}else if(d.sname=='Nigèria'){d.stotal=354.65907;}else if(d.sname=='Camerun'){d.stotal=1.75;}else if(d.sname=='Guinea Equatorial'){d.stotal=777.17187;}else if(d.sname=='Gabon'){d.stotal=18.044;}else if(d.sname=='Congo'){d.stotal=13;}else if(d.sname=='República Democràtica del Congo'){d.stotal=14.8;}else if(d.sname=='Burundi'){d.stotal=0.1881;}else if(d.sname=='Angola'){d.stotal=98.01806;}else if(d.sname=='Kènia'){d.stotal=14.64365;}else if(d.sname=='Uganda'){d.stotal=4.6415;}else if(d.sname=='Tanzània'){d.stotal=35.88;}else if(d.sname=='Seychelles'){d.stotal=10.47963;}else if(d.sname=='Madagascar'){d.stotal=0.444;}else if(d.sname=='Maurici'){d.stotal=8.81402;}else if(d.sname=='Zimbàbue'){d.stotal=2.84705;}else if(d.sname=='Sud-àfrica'){d.stotal=234.87241;}else if(d.sname=='Botswana'){d.stotal=0.09;}else if(d.sname=='Estats Units'){d.stotal=14055.1215;}else if(d.sname=='Canadà'){d.stotal=741.00331;}else if(d.sname=='Groenlàndia'){d.stotal=5.53967;}else if(d.sname=='Mèxic'){d.stotal=8892.77079;}else if(d.sname=='Bermudes'){d.stotal=662.97753;}else if(d.sname=='Guatemala'){d.stotal=12.52875;}else if(d.sname=='Hondures'){d.stotal=5.241;}else if(d.sname=='El Salvador'){d.stotal=65.06722;}else if(d.sname=='Nicaragua'){d.stotal=31.95706;}else if(d.sname=='Costa Rica'){d.stotal=91.93337;}else if(d.sname=='Panamà'){d.stotal=4816.46093;}else if(d.sname=='Cuba'){d.stotal=8415.21998;}else if(d.sname=='Haití'){d.stotal=190.68353;}else if(d.sname=='Bahames'){d.stotal=67.73962;}else if(d.sname=='República Dominicana'){d.stotal=10123.82256;}else if(d.sname=='illes Verges (EEUU)'){d.stotal=1046.97094;}else if(d.sname=='Antigua i Barbuda'){d.stotal=62.28862;}else if(d.sname=='illes Caiman'){d.stotal=8172.96809;}else if(d.sname=='Jamaica'){d.stotal=2759.7356;}else if(d.sname=='Saint Lucia'){d.stotal=2.95699;}else if(d.sname=='illes Verges Britàniques'){d.stotal=1390.28778;}else if(d.sname=='Barbados'){d.stotal=2.911;}else if(d.sname=='Trinitat i Tobago'){d.stotal=0.33058;}else if(d.sname=='Granada'){d.stotal=0.3;}else if(d.sname=='Aruba'){d.stotal=96.36417;}else if(d.sname=='Curaçao'){d.stotal=73.16186;}else if(d.sname=='Saint Martin'){d.stotal=684.80319;}else if(d.sname=='Colòmbia'){d.stotal=2360.40074;}else if(d.sname=='Veneçuela'){d.stotal=477.37897;}else if(d.sname=='Equador'){d.stotal=271.86839;}else if(d.sname=='Perú'){d.stotal=73.24243;}else if(d.sname=='Brasil'){d.stotal=677.68599;}else if(d.sname=='Xile'){d.stotal=707.86657;}else if(d.sname=='Bolivia'){d.stotal=341.50524;}else if(d.sname=='Paraguay'){d.stotal=111.71177;}else if(d.sname=='Uruguay'){d.stotal=452.58849;}else if(d.sname=='Argentina'){d.stotal=328.42097;}else if(d.sname=='Australia'){d.stotal=1468.50638;}else if(d.sname=='Nova Zelanda'){d.stotal=236.59284;}else if(d.sname=='Nova Caledònia i dependències'){d.stotal=14.77003;}else if(d.sname=='illes Wallis i Futuna'){d.stotal=0.42727;}else if(d.sname=='Polinèsia Francesa'){d.stotal=9.98326;}else if(d.sname=='illes Marshall'){d.stotal=3529.35353;}else if(d.sname=='illes Cook'){d.stotal=263.21097;}else if(d.sname=='Sense classificar'){d.stotal=12551.48498;}";
}else if($any=='2014'){
$paisos_cercle="if(d.sname=='França'){d.stotal=104264.77902;}else if(d.sname=='Països Baixos'){d.stotal=81698.95047;}else if(d.sname=='Alemanya'){d.stotal=85986.10827;}else if(d.sname=='Itàlia'){d.stotal=85103.43129;}else if(d.sname=='Regne Unit'){d.stotal=41403.97579;}else if(d.sname=='Irlanda'){d.stotal=2878.99611;}else if(d.sname=='Dinamarca'){d.stotal=7382.7361;}else if(d.sname=='Grècia '){d.stotal=19522.92802;}else if(d.sname=='Portugal'){d.stotal=18666.8593;}else if(d.sname=='Bèlgica'){d.stotal=24768.14862;}else if(d.sname=='Luxemburg'){d.stotal=109.23143;}else if(d.sname=='Islàndia'){d.stotal=76.7254;}else if(d.sname=='Noruega'){d.stotal=1032.8199;}else if(d.sname=='Suècia'){d.stotal=10253.50023;}else if(d.sname=='Finlàndia'){d.stotal=3254.51005;}else if(d.sname=='Liechtenstein'){d.stotal=8.5575;}else if(d.sname=='Àustria'){d.stotal=7100.3375;}else if(d.sname=='Suïssa'){d.stotal=19230.11493;}else if(d.sname=='Illes Fèroe'){d.stotal=293.03876;}else if(d.sname=='Andorra'){d.stotal=1748.02316;}else if(d.sname=='Gibraltar'){d.stotal=466.38787;}else if(d.sname=='Ciutat del Vaticà'){d.stotal=23.138;}else if(d.sname=='Malta'){d.stotal=774.91937;}else if(d.sname=='San Marino'){d.stotal=84.57228;}else if(d.sname=='Turquia'){d.stotal=7796.35648;}else if(d.sname=='Estònia'){d.stotal=415.13814;}else if(d.sname=='Letònia'){d.stotal=707.30909;}else if(d.sname=='Lituània'){d.stotal=204.9999;}else if(d.sname=='Polònia'){d.stotal=8932.85188;}else if(d.sname=='República Txeca'){d.stotal=6621.7266;}else if(d.sname=='Eslovàquia'){d.stotal=9022.10551;}else if(d.sname=='Hongria'){d.stotal=1808.07586;}else if(d.sname=='Romania'){d.stotal=252.69598;}else if(d.sname=='Bulgària'){d.stotal=626.09063;}else if(d.sname=='Albània'){d.stotal=17.6956;}else if(d.sname=='Ucraïna'){d.stotal=478.18632;}else if(d.sname=='Bielorússia'){d.stotal=581.23605;}else if(d.sname=='Moldàvia'){d.stotal=0.84928;}else if(d.sname=='Rússia'){d.stotal=2191.63175;}else if(d.sname=='Geòrgia'){d.stotal=199.99117;}else if(d.sname=='Armènia'){d.stotal=0.45932;}else if(d.sname=='Azerbaidjan'){d.stotal=191.34845;}else if(d.sname=='Kazakhstan'){d.stotal=188.23223;}else if(d.sname=='Turkmenistan'){d.stotal=114.97412;}else if(d.sname=='Uzbekistan'){d.stotal=7.13448;}else if(d.sname=='Tadjikistan'){d.stotal=72.51155;}else if(d.sname=='Kirguizistan'){d.stotal=36.44889;}else if(d.sname=='Eslovènia'){d.stotal=710.93219;}else if(d.sname=='Croàcia'){d.stotal=70.3925;}else if(d.sname=='Bòsnia i Hercegovina'){d.stotal=30.75066;}else if(d.sname=='Kosovo'){d.stotal=0.86184;}else if(d.sname=='Macedònia'){d.stotal=14.61828;}else if(d.sname=='Montenegro'){d.stotal=3010.17537;}else if(d.sname=='Sèrbia'){d.stotal=43.81985;}else if(d.sname=='Marroc'){d.stotal=1737.51422;}else if(d.sname=='Algèria'){d.stotal=4746.66797;}else if(d.sname=='Tunísia'){d.stotal=1050.74948;}else if(d.sname=='Líbia'){d.stotal=42.22486;}else if(d.sname=='Egipte'){d.stotal=184.27225;}else if(d.sname=='Mauritània'){d.stotal=447.35641;}else if(d.sname=='Mali'){d.stotal=29.55967;}else if(d.sname=='Burkina Faso'){d.stotal=0.17678;}else if(d.sname=='Níger'){d.stotal=87.60624;}else if(d.sname=='Cap Verd'){d.stotal=2019.50095;}else if(d.sname=='Senegal'){d.stotal=170.67521;}else if(d.sname=='Guinea Bissau'){d.stotal=7.30306;}else if(d.sname=='Guinea'){d.stotal=7.665;}else if(d.sname=='Costa d\'Ivori'){d.stotal=5.3173;}else if(d.sname=='Ghana'){d.stotal=68.35569;}else if(d.sname=='Togo'){d.stotal=400.71306;}else if(d.sname=='Benín'){d.stotal=160.74693;}else if(d.sname=='Nigèria'){d.stotal=203.99084;}else if(d.sname=='Camerun'){d.stotal=6.01082;}else if(d.sname=='Guinea Equatorial'){d.stotal=116.13763;}else if(d.sname=='Gabon'){d.stotal=4.289;}else if(d.sname=='Congo'){d.stotal=111.62861;}else if(d.sname=='Rwanda'){d.stotal=0.69575;}else if(d.sname=='Angola'){d.stotal=5.26403;}else if(d.sname=='Etiòpia'){d.stotal=10.46547;}else if(d.sname=='Kenya'){d.stotal=13.09907;}else if(d.sname=='Uganda'){d.stotal=2.2605;}else if(d.sname=='Tanzània'){d.stotal=3.06821;}else if(d.sname=='Seychelles'){d.stotal=6.8039;}else if(d.sname=='Moçambic'){d.stotal=0.68108;}else if(d.sname=='Madagascar'){d.stotal=0.69025;}else if(d.sname=='Maurici'){d.stotal=3250.31692;}else if(d.sname=='Sud-àfrica'){d.stotal=210.86781;}else if(d.sname=='Estats Units'){d.stotal=11361.4628;}else if(d.sname=='Canadà'){d.stotal=699.4468;}else if(d.sname=='Mèxic'){d.stotal=13152.84154;}else if(d.sname=='Bermudes'){d.stotal=9.9584;}else if(d.sname=='Guatemala'){d.stotal=56.88494;}else if(d.sname=='Hondures'){d.stotal=21.9922;}else if(d.sname=='El Salvador'){d.stotal=40.39844;}else if(d.sname=='Nicaragua'){d.stotal=38.91886;}else if(d.sname=='Costa Rica'){d.stotal=101.08217;}else if(d.sname=='Panamà'){d.stotal=3986.73445;}else if(d.sname=='Cuba'){d.stotal=10287.30086;}else if(d.sname=='Haití'){d.stotal=1181.84215;}else if(d.sname=='Bahames'){d.stotal=26.69639;}else if(d.sname=='República Dominicana'){d.stotal=12504.28895;}else if(d.sname=='Illes Verges (EUA)'){d.stotal=28.56446;}else if(d.sname=='Antigua i Barbuda'){d.stotal=193.37511;}else if(d.sname=='Dominica'){d.stotal=85;}else if(d.sname=='Illes Caiman'){d.stotal=452.10025;}else if(d.sname=='Jamaica'){d.stotal=6208.13986;}else if(d.sname=='Saint Lucia'){d.stotal=15.56243;}else if(d.sname=='Illes Verges Britàniques'){d.stotal=29.909;}else if(d.sname=='Barbados'){d.stotal=16.439;}else if(d.sname=='Trinitat i Tobago'){d.stotal=0.27307;}else if(d.sname=='Granada'){d.stotal=2.00368;}else if(d.sname=='Aruba'){d.stotal=1546.76577;}else if(d.sname=='Curaçao'){d.stotal=10.2047;}else if(d.sname=='Sint Maarten'){d.stotal=43.10562;}else if(d.sname=='Colòmbia'){d.stotal=462.79335;}else if(d.sname=='Veneçuela'){d.stotal=160.02076;}else if(d.sname=='Equador'){d.stotal=321.66376;}else if(d.sname=='Perú'){d.stotal=84.59967;}else if(d.sname=='Brasil'){d.stotal=560.83986;}else if(d.sname=='Xile'){d.stotal=742.89097;}else if(d.sname=='Bolívia'){d.stotal=68.11062;}else if(d.sname=='Paraguai'){d.stotal=107.36843;}else if(d.sname=='Uruguai'){d.stotal=388.21935;}else if(d.sname=='Argentina'){d.stotal=245.30172;}else if(d.sname=='Xipre'){d.stotal=186.52386;}else if(d.sname=='Líban'){d.stotal=307.13914;}else if(d.sname=='Iraq'){d.stotal=64.2391;}else if(d.sname=='Iran'){d.stotal=0.14925;}else if(d.sname=='Israel'){d.stotal=1297.68612;}else if(d.sname=='Jordània'){d.stotal=75.01665;}else if(d.sname=='Aràbia Saudita'){d.stotal=377.95538;}else if(d.sname=='Kuwait'){d.stotal=189.5227;}else if(d.sname=='Bahrain'){d.stotal=187.84262;}else if(d.sname=='Qatar'){d.stotal=200.51099;}else if(d.sname=='Emirats Àrabs Units'){d.stotal=1513.67746;}else if(d.sname=='Oman'){d.stotal=188.57506;}else if(d.sname=='Afganistan'){d.stotal=0.07986;}else if(d.sname=='Pakistan'){d.stotal=58.08944;}else if(d.sname=='Índia'){d.stotal=116.16632;}else if(d.sname=='Bangladesh'){d.stotal=0.01;}else if(d.sname=='Illes Maldives'){d.stotal=0.86525;}else if(d.sname=='Sri Lanka'){d.stotal=102.75495;}else if(d.sname=='Nepal'){d.stotal=0.36943;}else if(d.sname=='Myanmar'){d.stotal=12.34133;}else if(d.sname=='Tailàndia'){d.stotal=368.15646;}else if(d.sname=='Laos'){d.stotal=3.25286;}else if(d.sname=='Vietnam'){d.stotal=2904.66149;}else if(d.sname=='Indonèsia'){d.stotal=609.17138;}else if(d.sname=='Malàisia'){d.stotal=169.34649;}else if(d.sname=='Brunei Darussalam'){d.stotal=11.2636;}else if(d.sname=='Singapur'){d.stotal=999.05677;}else if(d.sname=='Filipines'){d.stotal=11.8427;}else if(d.sname=='Mongòlia'){d.stotal=19.85805;}else if(d.sname=='Xina'){d.stotal=13308.27446;}else if(d.sname=='Corea del Sud'){d.stotal=1153.85204;}else if(d.sname=='Japó'){d.stotal=4408.92562;}else if(d.sname=='Taiwan'){d.stotal=916.62427;}else if(d.sname=='Hong Kong'){d.stotal=12417.39394;}else if(d.sname=='Macau'){d.stotal=18.71127;}else if(d.sname=='Austràlia'){d.stotal=1824.12862;}else if(d.sname=='Nova Zelanda'){d.stotal=660.63959;}else if(d.sname=='Nova Caledònia i dependències'){d.stotal=13.25411;}else if(d.sname=='Polinèsia Francesa'){d.stotal=10.72299;}else if(d.sname=='Illes Marshall'){d.stotal=212.35717;}else if(d.sname=='Samoa Nord-americana'){d.stotal=0.34038;}else if(d.sname=='Sense classificar'){d.stotal=12883.90014;}";
}else if($any=='2015'){
$paisos_cercle="if(d.sname=='França'){d.stotal=143127.48423;}else if(d.sname=='Països Baixos'){d.stotal=167382.33455;}else if(d.sname=='Alemanya'){d.stotal=110255.04608;}else if(d.sname=='Itàlia'){d.stotal=119194.72242;}else if(d.sname=='Irlanda'){d.stotal=3863.98875;}else if(d.sname=='Grècia '){d.stotal=26406.14584;}else if(d.sname=='Portugal'){d.stotal=23313.26878;}else if(d.sname=='Bèlgica'){d.stotal=11851.32946;}else if(d.sname=='Luxemburg'){d.stotal=607.91698;}else if(d.sname=='Finlàndia'){d.stotal=3550.27102;}else if(d.sname=='Àustria'){d.stotal=11953.79072;}else if(d.sname=='Malta'){d.stotal=2255.26136;}else if(d.sname=='Estònia'){d.stotal=956.95141;}else if(d.sname=='Letònia'){d.stotal=301.19464;}else if(d.sname=='Lituània'){d.stotal=256.80306;}else if(d.sname=='Eslovàquia'){d.stotal=864.2783;}else if(d.sname=='Eslovènia'){d.stotal=865.41431;}else if(d.sname=='Xipre'){d.stotal=742.83341;}else if(d.sname=='Regne Unit'){d.stotal=52211.01337;}else if(d.sname=='Dinamarca'){d.stotal=9852.48829;}else if(d.sname=='Suècia'){d.stotal=9541.07899;}else if(d.sname=='Polònia'){d.stotal=9345.53263;}else if(d.sname=='República Txeca'){d.stotal=7613.52521;}else if(d.sname=='Hongria'){d.stotal=2608.37532;}else if(d.sname=='Romania'){d.stotal=586.86392;}else if(d.sname=='Bulgària'){d.stotal=701.90176;}else if(d.sname=='Croàcia'){d.stotal=194.27002;}else if(d.sname=='Islàndia'){d.stotal=68.19353;}else if(d.sname=='Noruega'){d.stotal=784.20076;}else if(d.sname=='Liechtenstein'){d.stotal=10.871;}else if(d.sname=='Suïssa'){d.stotal=28270.28175;}else if(d.sname=='Illes Fèroe'){d.stotal=476.96705;}else if(d.sname=='Andorra'){d.stotal=1568.73361;}else if(d.sname=='Gibraltar'){d.stotal=14720.95969;}else if(d.sname=='Ciutat del Vaticà'){d.stotal=14.45577;}else if(d.sname=='San Marino'){d.stotal=104.46326;}else if(d.sname=='Turquia'){d.stotal=7210.93198;}else if(d.sname=='Albània'){d.stotal=2.5253;}else if(d.sname=='Ucraïna'){d.stotal=478.84544;}else if(d.sname=='Bielorússia'){d.stotal=390.22912;}else if(d.sname=='Moldàvia'){d.stotal=4.12868;}else if(d.sname=='Rússia'){d.stotal=1220.32016;}else if(d.sname=='Geòrgia'){d.stotal=162.81377;}else if(d.sname=='Armènia'){d.stotal=16.09279;}else if(d.sname=='Azerbaidjan'){d.stotal=139.41536;}else if(d.sname=='Bòsnia i Hercegovina'){d.stotal=31.94316;}else if(d.sname=='Macedònia'){d.stotal=9.75539;}else if(d.sname=='Montenegro'){d.stotal=91.28186;}else if(d.sname=='Sèrbia'){d.stotal=44.38656;}else if(d.sname=='Líban'){d.stotal=179.66906;}else if(d.sname=='Síria'){d.stotal=0.02;}else if(d.sname=='Iraq'){d.stotal=1603.30631;}else if(d.sname=='Iran'){d.stotal=48.25274;}else if(d.sname=='Israel'){d.stotal=2784.56497;}else if(d.sname=='Jordània'){d.stotal=40.09641;}else if(d.sname=='Aràbia Saudita'){d.stotal=582.29766;}else if(d.sname=='Kuwait'){d.stotal=409.31389;}else if(d.sname=='Bahrain'){d.stotal=325.33972;}else if(d.sname=='Qatar'){d.stotal=583.45823;}else if(d.sname=='Emirats Àrabs Units'){d.stotal=1658.57626;}else if(d.sname=='Oman'){d.stotal=163.33063;}else if(d.sname=='Kazakhstan'){d.stotal=199.56389;}else if(d.sname=='Turkmenistan'){d.stotal=9.024;}else if(d.sname=='Tadjikistan'){d.stotal=30.56603;}else if(d.sname=='Kirguizistan'){d.stotal=25.67854;}else if(d.sname=='Pakistan'){d.stotal=157.48874;}else if(d.sname=='Índia'){d.stotal=377.48328;}else if(d.sname=='Bangladesh'){d.stotal=0.47612;}else if(d.sname=='Sri Lanka'){d.stotal=1309.21393;}else if(d.sname=='Mongòlia'){d.stotal=66.43243;}else if(d.sname=='Xina'){d.stotal=12535.70489;}else if(d.sname=='Corea del Sud'){d.stotal=1039.67554;}else if(d.sname=='Japó'){d.stotal=3990.19145;}else if(d.sname=='Taiwan'){d.stotal=523.64476;}else if(d.sname=='Hong Kong'){d.stotal=12212.37435;}else if(d.sname=='Macau'){d.stotal=54.03583;}else if(d.sname=='Illes Maldives'){d.stotal=12.94775;}else if(d.sname=='Myanmar'){d.stotal=68.41472;}else if(d.sname=='Tailàndia'){d.stotal=294.28128;}else if(d.sname=='Vietnam'){d.stotal=590.179;}else if(d.sname=='Cambodja'){d.stotal=1.21684;}else if(d.sname=='Indonèsia'){d.stotal=162.8918;}else if(d.sname=='Malàisia'){d.stotal=311.25557;}else if(d.sname=='Brunei Darussalam'){d.stotal=2.49358;}else if(d.sname=='Singapur'){d.stotal=1744.0204;}else if(d.sname=='Filipines'){d.stotal=60.91445;}else if(d.sname=='Marroc'){d.stotal=2001.34622;}else if(d.sname=='Algèria'){d.stotal=1462.02859;}else if(d.sname=='Tunísia'){d.stotal=1339.31362;}else if(d.sname=='Líbia'){d.stotal=62.28728;}else if(d.sname=='Egipte'){d.stotal=191.46623;}else if(d.sname=='Mauritània'){d.stotal=182.78845;}else if(d.sname=='Mali'){d.stotal=6.985;}else if(d.sname=='Burkina Faso'){d.stotal=2.355;}else if(d.sname=='Níger'){d.stotal=27.10087;}else if(d.sname=='Txad'){d.stotal=2.57039;}else if(d.sname=='Cap Verd'){d.stotal=1660.78849;}else if(d.sname=='Senegal'){d.stotal=243.27316;}else if(d.sname=='Gàmbia'){d.stotal=4.35;}else if(d.sname=='Guinea Bissau'){d.stotal=1.8;}else if(d.sname=='Guinea'){d.stotal=11.37;}else if(d.sname=='Sierra Leone'){d.stotal=1200;}else if(d.sname=='Costa d\'Ivori'){d.stotal=68.48904;}else if(d.sname=='Ghana'){d.stotal=9.59407;}else if(d.sname=='Togo'){d.stotal=1991.56265;}else if(d.sname=='Benín'){d.stotal=120.76946;}else if(d.sname=='Nigèria'){d.stotal=189.14151;}else if(d.sname=='Camerun'){d.stotal=17.7024;}else if(d.sname=='Guinea Equatorial'){d.stotal=85.21521;}else if(d.sname=='São Tomé i Príncipe'){d.stotal=3.511;}else if(d.sname=='Gabon'){d.stotal=6.27117;}else if(d.sname=='Congo'){d.stotal=2.35;}else if(d.sname=='Angola'){d.stotal=10.53995;}else if(d.sname=='Etiòpia'){d.stotal=45.15948;}else if(d.sname=='Kenya'){d.stotal=18.36427;}else if(d.sname=='Uganda'){d.stotal=3.8235;}else if(d.sname=='Tanzània'){d.stotal=1;}else if(d.sname=='Seychelles'){d.stotal=17.33232;}else if(d.sname=='Moçambic'){d.stotal=0.31818;}else if(d.sname=='Maurici'){d.stotal=392.27739;}else if(d.sname=='Sud-àfrica'){d.stotal=288.07433;}else if(d.sname=='Estats Units'){d.stotal=18519.49793;}else if(d.sname=='Canadà'){d.stotal=1099.81834;}else if(d.sname=='Mèxic'){d.stotal=12242.0271;}else if(d.sname=='Bermudes'){d.stotal=0.7484;}else if(d.sname=='Guatemala'){d.stotal=37.65041;}else if(d.sname=='Hondures'){d.stotal=11.74485;}else if(d.sname=='El Salvador'){d.stotal=108.30654;}else if(d.sname=='Nicaragua'){d.stotal=40.43589;}else if(d.sname=='Costa Rica'){d.stotal=168.11492;}else if(d.sname=='Panamà'){d.stotal=347.09705;}else if(d.sname=='Cuba'){d.stotal=7284.24278;}else if(d.sname=='Saint Christopher i Nevis'){d.stotal=14.26982;}else if(d.sname=='Haití'){d.stotal=9.93578;}else if(d.sname=='Bahames'){d.stotal=48.11969;}else if(d.sname=='República Dominicana'){d.stotal=18979.96245;}else if(d.sname=='Illes Verges (EUA)'){d.stotal=37.84744;}else if(d.sname=='Antigua i Barbuda'){d.stotal=201.34053;}else if(d.sname=='Illes Caiman'){d.stotal=0.17536;}else if(d.sname=='Jamaica'){d.stotal=8437.22066;}else if(d.sname=='Saint Lucia'){d.stotal=235.54766;}else if(d.sname=='Sant Bartomeu'){d.stotal=17.27;}else if(d.sname=='Illes Verges Britàniques'){d.stotal=6.608;}else if(d.sname=='Barbados'){d.stotal=13.63662;}else if(d.sname=='Trinitat i Tobago'){d.stotal=1.14791;}else if(d.sname=='Aruba'){d.stotal=1936.02148;}else if(d.sname=='Curaçao'){d.stotal=6.55818;}else if(d.sname=='Sint Maarten'){d.stotal=577.09781;}else if(d.sname=='Colòmbia'){d.stotal=619.73516;}else if(d.sname=='Veneçuela'){d.stotal=299.19937;}else if(d.sname=='Equador'){d.stotal=273.5995;}else if(d.sname=='Perú'){d.stotal=192.85814;}else if(d.sname=='Brasil'){d.stotal=199.69374;}else if(d.sname=='Xile'){d.stotal=857.72433;}else if(d.sname=='Bolívia'){d.stotal=65.63552;}else if(d.sname=='Paraguai'){d.stotal=206.58447;}else if(d.sname=='Uruguai'){d.stotal=84.29972;}else if(d.sname=='Argentina'){d.stotal=306.67447;}else if(d.sname=='Austràlia'){d.stotal=1416.46138;}else if(d.sname=='Nova Zelanda'){d.stotal=233.69435;}else if(d.sname=='Nova Caledònia i dependències'){d.stotal=12.28;}else if(d.sname=='Illes Fiji'){d.stotal=0.408;}else if(d.sname=='Polinèsia Francesa'){d.stotal=3.23072;}else if(d.sname=='Sense classificar'){d.stotal=10881.87196;}";
}else if($any=='2016'){
$paisos_cercle="if(d.sname=='França'){d.stotal=105265.14902;}else if(d.sname=='Països Baixos'){d.stotal=70032.29303;}else if(d.sname=='Alemanya'){d.stotal=62898.85289;}else if(d.sname=='Itàlia'){d.stotal=92160.85909;}else if(d.sname=='Regne Unit'){d.stotal=47421.69006;}else if(d.sname=='Irlanda'){d.stotal=59226.29354;}else if(d.sname=='Dinamarca'){d.stotal=9103.10388;}else if(d.sname=='Grècia '){d.stotal=16362.32692;}else if(d.sname=='Portugal'){d.stotal=12058.39753;}else if(d.sname=='Bèlgica'){d.stotal=26189.39888;}else if(d.sname=='Luxemburg'){d.stotal=2662.91112;}else if(d.sname=='Islàndia'){d.stotal=120006.52697;}else if(d.sname=='Noruega'){d.stotal=495.21893;}else if(d.sname=='Suècia'){d.stotal=6745.2577;}else if(d.sname=='Finlàndia'){d.stotal=3952.28387;}else if(d.sname=='Liechtenstein'){d.stotal=12.81315;}else if(d.sname=='Àustria'){d.stotal=3367.10434;}else if(d.sname=='Suïssa'){d.stotal=17826.92404;}else if(d.sname=='Illes Fèroe'){d.stotal=294.35032;}else if(d.sname=='Andorra'){d.stotal=2247.7787;}else if(d.sname=='Gibraltar'){d.stotal=1155.11114;}else if(d.sname=='Ciutat del Vaticà'){d.stotal=5.14913;}else if(d.sname=='Malta'){d.stotal=5079.06379;}else if(d.sname=='San Marino'){d.stotal=88.25042;}else if(d.sname=='Turquia'){d.stotal=3560.97409;}else if(d.sname=='Estònia'){d.stotal=525.26786;}else if(d.sname=='Letònia'){d.stotal=173.09497;}else if(d.sname=='Lituània'){d.stotal=491.67227;}else if(d.sname=='Polònia'){d.stotal=13533.94836;}else if(d.sname=='República Txeca'){d.stotal=6272.26534;}else if(d.sname=='Eslovàquia'){d.stotal=996.53132;}else if(d.sname=='Hongria'){d.stotal=2024.918;}else if(d.sname=='Romania'){d.stotal=1033.36166;}else if(d.sname=='Bulgària'){d.stotal=1278.45448;}else if(d.sname=='Albània'){d.stotal=7.76275;}else if(d.sname=='Ucraïna'){d.stotal=335.12143;}else if(d.sname=='Bielorússia'){d.stotal=36.61146;}else if(d.sname=='Moldàvia'){d.stotal=45.53077;}else if(d.sname=='Rússia'){d.stotal=571.16473;}else if(d.sname=='Geòrgia'){d.stotal=299.14057;}else if(d.sname=='Armènia'){d.stotal=20.14971;}else if(d.sname=='Azerbaidjan'){d.stotal=65.20488;}else if(d.sname=='Kazakhstan'){d.stotal=187.83892;}else if(d.sname=='Turkmenistan'){d.stotal=39.74053;}else if(d.sname=='Uzbekistan'){d.stotal=6.75612;}else if(d.sname=='Eslovènia'){d.stotal=1147.41346;}else if(d.sname=='Croàcia'){d.stotal=273.80698;}else if(d.sname=='Bòsnia i Hercegovina'){d.stotal=45.81519;}else if(d.sname=='Macedònia'){d.stotal=18.8789;}else if(d.sname=='Montenegro'){d.stotal=223.13849;}else if(d.sname=='Sèrbia'){d.stotal=966.86312;}else if(d.sname=='Marroc'){d.stotal=1484.37861;}else if(d.sname=='Algèria'){d.stotal=530.97663;}else if(d.sname=='Tunísia'){d.stotal=597.22858;}else if(d.sname=='Líbia'){d.stotal=7.90627;}else if(d.sname=='Egipte'){d.stotal=98.83997;}else if(d.sname=='Mauritània'){d.stotal=725.13025;}else if(d.sname=='Mali'){d.stotal=89.93256;}else if(d.sname=='Burkina Faso'){d.stotal=4.39;}else if(d.sname=='Níger'){d.stotal=33;}else if(d.sname=='Cap Verd'){d.stotal=13583.27024;}else if(d.sname=='Senegal'){d.stotal=159.57715;}else if(d.sname=='Gàmbia'){d.stotal=18.7457;}else if(d.sname=='Guinea Bissau'){d.stotal=186.17687;}else if(d.sname=='Guinea'){d.stotal=6.133;}else if(d.sname=='Costa d\'Ivori'){d.stotal=2680.33969;}else if(d.sname=='Ghana'){d.stotal=77.02793;}else if(d.sname=='Togo'){d.stotal=16.19717;}else if(d.sname=='Benín'){d.stotal=1365.57388;}else if(d.sname=='Nigèria'){d.stotal=174.43995;}else if(d.sname=='Camerun'){d.stotal=29.35737;}else if(d.sname=='Guinea Equatorial'){d.stotal=49.39287;}else if(d.sname=='São Tomé i Príncipe'){d.stotal=7.76445;}else if(d.sname=='Gabon'){d.stotal=9.56745;}else if(d.sname=='Congo'){d.stotal=1.91932;}else if(d.sname=='República Democràtica del Congo'){d.stotal=0.31781;}else if(d.sname=='Rwanda'){d.stotal=48.15433;}else if(d.sname=='Angola'){d.stotal=0.45485;}else if(d.sname=='Etiòpia'){d.stotal=6.94089;}else if(d.sname=='Djibouti'){d.stotal=0.08875;}else if(d.sname=='Kenya'){d.stotal=17.23379;}else if(d.sname=='Uganda'){d.stotal=1.64799;}else if(d.sname=='Tanzània'){d.stotal=5.69401;}else if(d.sname=='Seychelles'){d.stotal=2.434;}else if(d.sname=='Moçambic'){d.stotal=0.7003;}else if(d.sname=='Madagascar'){d.stotal=0.07355;}else if(d.sname=='Maurici'){d.stotal=200.27936;}else if(d.sname=='Zàmbia'){d.stotal=0.29894;}else if(d.sname=='Zimbàbue'){d.stotal=0.87;}else if(d.sname=='Sud-àfrica'){d.stotal=3031.98386;}else if(d.sname=='Namíbia'){d.stotal=0.18508;}else if(d.sname=='Swazilàndia'){d.stotal=0.045;}else if(d.sname=='Estats Units'){d.stotal=62044.68472;}else if(d.sname=='Canadà'){d.stotal=1149.27513;}else if(d.sname=='Mèxic'){d.stotal=8565.72926;}else if(d.sname=='Guatemala'){d.stotal=18.4948;}else if(d.sname=='Hondures'){d.stotal=17.81538;}else if(d.sname=='El Salvador'){d.stotal=72.87031;}else if(d.sname=='Nicaragua'){d.stotal=5.1376;}else if(d.sname=='Costa Rica'){d.stotal=173.87414;}else if(d.sname=='Panamà'){d.stotal=473.19852;}else if(d.sname=='Cuba'){d.stotal=7634.11068;}else if(d.sname=='Saint Christopher i Nevis'){d.stotal=2680.57136;}else if(d.sname=='Haití'){d.stotal=4.29954;}else if(d.sname=='Bahames'){d.stotal=200.72775;}else if(d.sname=='República Dominicana'){d.stotal=61823.74703;}else if(d.sname=='Illes Verges (EUA)'){d.stotal=26.37177;}else if(d.sname=='Antigua i Barbuda'){d.stotal=307.50353;}else if(d.sname=='Illes Caiman'){d.stotal=0.5;}else if(d.sname=='Jamaica'){d.stotal=13947.60524;}else if(d.sname=='Saint Lucia'){d.stotal=2318.96009;}else if(d.sname=='Sant Bartomeu'){d.stotal=45.90353;}else if(d.sname=='Saint Vincent i les Grenadines'){d.stotal=3.7449;}else if(d.sname=='Illes Verges Britàniques'){d.stotal=27.8181;}else if(d.sname=='Barbados'){d.stotal=265.102;}else if(d.sname=='Trinitat i Tobago'){d.stotal=0.27137;}else if(d.sname=='Granada'){d.stotal=0.06;}else if(d.sname=='Aruba'){d.stotal=217.73549;}else if(d.sname=='Curaçao'){d.stotal=30.75729;}else if(d.sname=='Sint Maarten'){d.stotal=158.14343;}else if(d.sname=='Colòmbia'){d.stotal=837.51074;}else if(d.sname=='Veneçuela'){d.stotal=1099.44004;}else if(d.sname=='Equador'){d.stotal=69.13081;}else if(d.sname=='Perú'){d.stotal=271.08278;}else if(d.sname=='Brasil'){d.stotal=690.71855;}else if(d.sname=='Xile'){d.stotal=1111.37217;}else if(d.sname=='Bolívia'){d.stotal=198.08075;}else if(d.sname=='Paraguai'){d.stotal=185.04452;}else if(d.sname=='Uruguai'){d.stotal=109.37433;}else if(d.sname=='Argentina'){d.stotal=531.82951;}else if(d.sname=='Xipre'){d.stotal=478.41057;}else if(d.sname=='Líban'){d.stotal=252.03344;}else if(d.sname=='Iraq'){d.stotal=29.89357;}else if(d.sname=='Iran'){d.stotal=228.23181;}else if(d.sname=='Israel'){d.stotal=2040.86406;}else if(d.sname=='Jordània'){d.stotal=1684.53825;}else if(d.sname=='Aràbia Saudita'){d.stotal=341.47907;}else if(d.sname=='Kuwait'){d.stotal=417.96007;}else if(d.sname=='Bahrain'){d.stotal=183.49832;}else if(d.sname=='Qatar'){d.stotal=152.7422;}else if(d.sname=='Emirats Àrabs Units'){d.stotal=1566.2794;}else if(d.sname=='Oman'){d.stotal=120.16596;}else if(d.sname=='Iemen'){d.stotal=14;}else if(d.sname=='Pakistan'){d.stotal=45.08805;}else if(d.sname=='Índia'){d.stotal=590.51637;}else if(d.sname=='Bangladesh'){d.stotal=7.12903;}else if(d.sname=='Illes Maldives'){d.stotal=118.55697;}else if(d.sname=='Sri Lanka'){d.stotal=6310.933;}else if(d.sname=='Myanmar'){d.stotal=30.43518;}else if(d.sname=='Tailàndia'){d.stotal=340.51985;}else if(d.sname=='Vietnam'){d.stotal=1241.96792;}else if(d.sname=='Cambodja'){d.stotal=13.38085;}else if(d.sname=='Indonèsia'){d.stotal=268.47324;}else if(d.sname=='Malàisia'){d.stotal=336.74304;}else if(d.sname=='Brunei Darussalam'){d.stotal=1.54426;}else if(d.sname=='Singapur'){d.stotal=2067.14057;}else if(d.sname=='Filipines'){d.stotal=72.15412;}else if(d.sname=='Mongòlia'){d.stotal=4.17711;}else if(d.sname=='Xina'){d.stotal=11677.14343;}else if(d.sname=='Corea del Sud'){d.stotal=925.35727;}else if(d.sname=='Japó'){d.stotal=3343.08564;}else if(d.sname=='Taiwan'){d.stotal=577.26197;}else if(d.sname=='Hong Kong'){d.stotal=12185.01542;}else if(d.sname=='Macau'){d.stotal=140.11416;}else if(d.sname=='Austràlia'){d.stotal=1805.12931;}else if(d.sname=='Nova Zelanda'){d.stotal=278.72395;}else if(d.sname=='Nova Caledònia i dependències'){d.stotal=8.07683;}else if(d.sname=='Illes Wallis i Futuna'){d.stotal=0.08926;}else if(d.sname=='Kiribati'){d.stotal=0.57566;}else if(d.sname=='Illes Fiji'){d.stotal=0.3;}else if(d.sname=='Polinèsia Francesa'){d.stotal=56.00748;}else if(d.sname=='Palau'){d.stotal=0.455;}else if(d.sname=='Guam'){d.stotal=30.17303;}else if(d.sname=='Illa Niue'){d.stotal=4.65921;}else if(d.sname=='Sense classificar'){d.stotal=11550.46016;}";
}else if($any=='2017'){
$paisos_cercle="if(d.sname=='França'){d.stotal=302578.9855;}else if(d.sname=='Països Baixos'){d.stotal=315387.43292;}else if(d.sname=='Alemanya'){d.stotal=237566.2221;}else if(d.sname=='Itàlia'){d.stotal=132572.53832;}else if(d.sname=='Regne Unit'){d.stotal=120424.82471;}else if(d.sname=='Irlanda'){d.stotal=6002.98658;}else if(d.sname=='Dinamarca'){d.stotal=9448.63605;}else if(d.sname=='Grècia '){d.stotal=21442.83462;}else if(d.sname=='Portugal'){d.stotal=58518.50099;}else if(d.sname=='Bèlgica'){d.stotal=94563.00172;}else if(d.sname=='Luxemburg'){d.stotal=4032.3557;}else if(d.sname=='Islàndia'){d.stotal=293.46611;}else if(d.sname=='Noruega'){d.stotal=655.73286;}else if(d.sname=='Suècia'){d.stotal=12176.98353;}else if(d.sname=='Finlàndia'){d.stotal=6978.81458;}else if(d.sname=='Liechtenstein'){d.stotal=15.372;}else if(d.sname=='Àustria'){d.stotal=9501.02479;}else if(d.sname=='Suïssa'){d.stotal=12330.16321;}else if(d.sname=='Illes Fèroe'){d.stotal=306.27405;}else if(d.sname=='Andorra'){d.stotal=2023.1768;}else if(d.sname=='Gibraltar'){d.stotal=895.20538;}else if(d.sname=='Ciutat del Vaticà'){d.stotal=15.07413;}else if(d.sname=='Malta'){d.stotal=6083.72461;}else if(d.sname=='San Marino'){d.stotal=133.79007;}else if(d.sname=='Turquia'){d.stotal=3438.81932;}else if(d.sname=='Estònia'){d.stotal=206.62904;}else if(d.sname=='Letònia'){d.stotal=152.77227;}else if(d.sname=='Lituània'){d.stotal=531.92768;}else if(d.sname=='Polònia'){d.stotal=12015.014;}else if(d.sname=='República Txeca'){d.stotal=11131.59669;}else if(d.sname=='Eslovàquia'){d.stotal=1578.76328;}else if(d.sname=='Hongria'){d.stotal=3596.23146;}else if(d.sname=='Romania'){d.stotal=2451.32105;}else if(d.sname=='Bulgària'){d.stotal=14514.63892;}else if(d.sname=='Albània'){d.stotal=106.65085;}else if(d.sname=='Ucraïna'){d.stotal=261.21712;}else if(d.sname=='Bielorússia'){d.stotal=10.3329;}else if(d.sname=='Moldàvia'){d.stotal=6.24527;}else if(d.sname=='Rússia'){d.stotal=815.61822;}else if(d.sname=='Geòrgia'){d.stotal=37.74238;}else if(d.sname=='Armènia'){d.stotal=7.34597;}else if(d.sname=='Azerbaidjan'){d.stotal=82.31253;}else if(d.sname=='Kazakhstan'){d.stotal=187.36338;}else if(d.sname=='Uzbekistan'){d.stotal=4.76647;}else if(d.sname=='Kirguizistan'){d.stotal=0.28855;}else if(d.sname=='Eslovènia'){d.stotal=794.34155;}else if(d.sname=='Croàcia'){d.stotal=1272.99535;}else if(d.sname=='Bòsnia i Hercegovina'){d.stotal=41.90222;}else if(d.sname=='Macedònia'){d.stotal=13.62912;}else if(d.sname=='Montenegro'){d.stotal=194.02382;}else if(d.sname=='Sèrbia'){d.stotal=67.79255;}else if(d.sname=='Marroc'){d.stotal=1852.08374;}else if(d.sname=='Algèria'){d.stotal=566.43772;}else if(d.sname=='Tunísia'){d.stotal=820.28421;}else if(d.sname=='Líbia'){d.stotal=9.8622;}else if(d.sname=='Egipte'){d.stotal=79.5121;}else if(d.sname=='Mauritània'){d.stotal=589.94767;}else if(d.sname=='Mali'){d.stotal=84.43479;}else if(d.sname=='Burkina Faso'){d.stotal=12.1355;}else if(d.sname=='Cap Verd'){d.stotal=7013.01211;}else if(d.sname=='Senegal'){d.stotal=171.27346;}else if(d.sname=='Gàmbia'){d.stotal=9.0554;}else if(d.sname=='Guinea'){d.stotal=22.4268;}else if(d.sname=='Costa d\'Ivori'){d.stotal=963.24158;}else if(d.sname=='Ghana'){d.stotal=671.04806;}else if(d.sname=='Togo'){d.stotal=1.565;}else if(d.sname=='Benín'){d.stotal=306.9797;}else if(d.sname=='Nigèria'){d.stotal=164.85637;}else if(d.sname=='Camerun'){d.stotal=34.87885;}else if(d.sname=='Guinea Equatorial'){d.stotal=31.01983;}else if(d.sname=='Gabon'){d.stotal=9.5874;}else if(d.sname=='Congo'){d.stotal=0.46281;}else if(d.sname=='República Democràtica del Congo'){d.stotal=14.5;}else if(d.sname=='Rwanda'){d.stotal=15.20513;}else if(d.sname=='Angola'){d.stotal=1.93882;}else if(d.sname=='Djibouti'){d.stotal=15.36642;}else if(d.sname=='Kenya'){d.stotal=7.46852;}else if(d.sname=='Uganda'){d.stotal=0.25454;}else if(d.sname=='Seychelles'){d.stotal=4.05719;}else if(d.sname=='Moçambic'){d.stotal=1.58067;}else if(d.sname=='Madagascar'){d.stotal=0.34155;}else if(d.sname=='Maurici'){d.stotal=881.95376;}else if(d.sname=='Sud-àfrica'){d.stotal=338.78174;}else if(d.sname=='Estats Units'){d.stotal=27090.79047;}else if(d.sname=='Canadà'){d.stotal=909.92898;}else if(d.sname=='Mèxic'){d.stotal=21431.14897;}else if(d.sname=='Bermudes'){d.stotal=26.44966;}else if(d.sname=='Guatemala'){d.stotal=88.36128;}else if(d.sname=='Hondures'){d.stotal=19.00593;}else if(d.sname=='El Salvador'){d.stotal=60.72371;}else if(d.sname=='Nicaragua'){d.stotal=13.42876;}else if(d.sname=='Costa Rica'){d.stotal=679.52158;}else if(d.sname=='Panamà'){d.stotal=476.13795;}else if(d.sname=='Cuba'){d.stotal=7053.61495;}else if(d.sname=='Saint Christopher i Nevis'){d.stotal=187.18519;}else if(d.sname=='Haití'){d.stotal=9.10725;}else if(d.sname=='Bahames'){d.stotal=3239.31845;}else if(d.sname=='República Dominicana'){d.stotal=50341.16466;}else if(d.sname=='Illes Verges (EUA)'){d.stotal=1.388;}else if(d.sname=='Antigua i Barbuda'){d.stotal=232.03851;}else if(d.sname=='Illes Caiman'){d.stotal=29.42;}else if(d.sname=='Jamaica'){d.stotal=10832.03619;}else if(d.sname=='Saint Lucia'){d.stotal=28.83367;}else if(d.sname=='Sant Bartomeu'){d.stotal=16.067;}else if(d.sname=='Illes Verges Britàniques'){d.stotal=848.78067;}else if(d.sname=='Barbados'){d.stotal=104.89394;}else if(d.sname=='Granada'){d.stotal=2;}else if(d.sname=='Aruba'){d.stotal=211.01456;}else if(d.sname=='Curaçao'){d.stotal=22.12687;}else if(d.sname=='Bonaire. Sint Eustatius i Saba'){d.stotal=3.431;}else if(d.sname=='Sint Maarten'){d.stotal=210.51282;}else if(d.sname=='Colòmbia'){d.stotal=233.22743;}else if(d.sname=='Veneçuela'){d.stotal=195.97747;}else if(d.sname=='Equador'){d.stotal=208.75846;}else if(d.sname=='Perú'){d.stotal=249.14615;}else if(d.sname=='Brasil'){d.stotal=624.66456;}else if(d.sname=='Xile'){d.stotal=2067.7319;}else if(d.sname=='Bolívia'){d.stotal=281.56153;}else if(d.sname=='Paraguai'){d.stotal=175.18159;}else if(d.sname=='Uruguai'){d.stotal=174.43377;}else if(d.sname=='Argentina'){d.stotal=222.93648;}else if(d.sname=='Xipre'){d.stotal=1000.61656;}else if(d.sname=='Líban'){d.stotal=167.69794;}else if(d.sname=='Iraq'){d.stotal=0.71372;}else if(d.sname=='Iran'){d.stotal=109.37484;}else if(d.sname=='Israel'){d.stotal=2466.03385;}else if(d.sname=='Jordània'){d.stotal=52.24935;}else if(d.sname=='Aràbia Saudita'){d.stotal=348.83685;}else if(d.sname=='Kuwait'){d.stotal=342.32064;}else if(d.sname=='Bahrain'){d.stotal=162.31728;}else if(d.sname=='Qatar'){d.stotal=198.74098;}else if(d.sname=='Emirats Àrabs Units'){d.stotal=1402.08101;}else if(d.sname=='Oman'){d.stotal=125.24672;}else if(d.sname=='Afganistan'){d.stotal=1.93172;}else if(d.sname=='Pakistan'){d.stotal=136.86755;}else if(d.sname=='Índia'){d.stotal=305.4782;}else if(d.sname=='Bangladesh'){d.stotal=0.003;}else if(d.sname=='Illes Maldives'){d.stotal=176.21596;}else if(d.sname=='Sri Lanka'){d.stotal=218.33559;}else if(d.sname=='Myanmar'){d.stotal=77.47678;}else if(d.sname=='Tailàndia'){d.stotal=329.52183;}else if(d.sname=='Vietnam'){d.stotal=499.90558;}else if(d.sname=='Cambodja'){d.stotal=9.65761;}else if(d.sname=='Indonèsia'){d.stotal=154.45842;}else if(d.sname=='Malàisia'){d.stotal=415.29062;}else if(d.sname=='Brunei Darussalam'){d.stotal=1.25977;}else if(d.sname=='Singapur'){d.stotal=2646.40599;}else if(d.sname=='Filipines'){d.stotal=59.14472;}else if(d.sname=='Mongòlia'){d.stotal=25.67536;}else if(d.sname=='Xina'){d.stotal=10318.48198;}else if(d.sname=='Corea del Sud'){d.stotal=1537.57414;}else if(d.sname=='Japó'){d.stotal=4029.06901;}else if(d.sname=='Taiwan'){d.stotal=416.75636;}else if(d.sname=='Hong Kong'){d.stotal=15184.9466;}else if(d.sname=='Macau'){d.stotal=48.25881;}else if(d.sname=='Austràlia'){d.stotal=5838.70193;}else if(d.sname=='Nova Zelanda'){d.stotal=552.71345;}else if(d.sname=='Nova Caledònia i dependències'){d.stotal=21.83815;}else if(d.sname=='Kiribati'){d.stotal=0.70345;}else if(d.sname=='Illes Fiji'){d.stotal=3;}else if(d.sname=='Polinèsia Francesa'){d.stotal=25.07706;}else if(d.sname=='Sense classificar'){d.stotal=12772.93827;}";	
}else if($any=='2018'){
$paisos_cercle="if(d.sname=='Països Baixos'){d.stotal=308412.65664;}
else if(d.sname=='Alemanya'){d.stotal=306773.97991;}
else if(d.sname=='França'){d.stotal=261594.35099;}
else if(d.sname=='Itàlia'){d.stotal=149746.58659;}
else if(d.sname=='Portugal'){d.stotal=73800.18418;}
else if(d.sname=='Bèlgica'){d.stotal=52272.91436;}
else if(d.sname=='Grècia'){d.stotal=14593.14788;}
else if(d.sname=='Àustria'){d.stotal=13169.11583;}
else if(d.sname=='Finlàndia'){d.stotal=8908.65392;}
else if(d.sname=='Irlanda'){d.stotal=4883.57262;}
else if(d.sname=='Malta'){d.stotal=3846.69877;}
else if(d.sname=='Eslovàquia'){d.stotal=1622.20899;}
else if(d.sname=='Eslovènia'){d.stotal=1239.00935;}
else if(d.sname=='Letònia'){d.stotal=1222.78516;}
else if(d.sname=='Luxemburg'){d.stotal=1072.00066;}
else if(d.sname=='Lituània'){d.stotal=844.81366;}
else if(d.sname=='Xipre'){d.stotal=715.7293;}
else if(d.sname=='Estònia'){d.stotal=285.1161;}
else if(d.sname=='Regne Unit'){d.stotal=59196.64035;}
else if(d.sname=='Polònia'){d.stotal=15669.32583;}
else if(d.sname=='Dinamarca'){d.stotal=13839.65784;}
else if(d.sname=='República Txeca'){d.stotal=12300.53336;}
else if(d.sname=='Suècia'){d.stotal=10367.09581;}
else if(d.sname=='Hongria'){d.stotal=7607.48103;}
else if(d.sname=='Romania'){d.stotal=3922.68949;}
else if(d.sname=='Bulgària'){d.stotal=3484.98305;}
else if(d.sname=='Croàcia'){d.stotal=1731.93117;}
else if(d.sname=='Suïssa'){d.stotal=9306.15817;}
else if(d.sname=='Turquia'){d.stotal=2454.12263;}
else if(d.sname=='Gibraltar'){d.stotal=2281.32593;}
else if(d.sname=='Andorra'){d.stotal=1962.29896;}
else if(d.sname=='Rússia'){d.stotal=789.54507;}
else if(d.sname=='Montenegro'){d.stotal=577.20922;}
else if(d.sname=='Noruega'){d.stotal=572.84861;}
else if(d.sname=='Illes Fèroe'){d.stotal=378.92581;}
else if(d.sname=='Ucraïna'){d.stotal=272.49157;}
else if(d.sname=='Sèrbia'){d.stotal=183.38548;}
else if(d.sname=='Azerbaidjan'){d.stotal=156.70821;}
else if(d.sname=='San Marino'){d.stotal=108.18344;}
else if(d.sname=='Albània'){d.stotal=102.3053;}
else if(d.sname=='Geòrgia'){d.stotal=64.67474;}
else if(d.sname=='Bòsnia i Hercegovina'){d.stotal=50.88577;}
else if(d.sname=='Islàndia'){d.stotal=44.6977;}
else if(d.sname=='Bielorússia'){d.stotal=27.41916;}
else if(d.sname=='Liechtenstein'){d.stotal=20.40617;}
else if(d.sname=='Moldàvia'){d.stotal=19.17338;}
else if(d.sname=='Ciutat del Vaticà'){d.stotal=16.66237;}
else if(d.sname=='Armènia'){d.stotal=11.88261;}
else if(d.sname=='Macedònia'){d.stotal=11.45052;}
else if(d.sname=='Kosovo'){d.stotal=2.84868;}
else if(d.sname=='Israel'){d.stotal=4671.2105;}
else if(d.sname=='Emirats Àrabs Units'){d.stotal=1020.54233;}
else if(d.sname=='Kuwait'){d.stotal=344.6229;}
else if(d.sname=='Aràbia Saudita'){d.stotal=331.3924;}
else if(d.sname=='Qatar'){d.stotal=272.46999;}
else if(d.sname=='Líban'){d.stotal=261.02171;}
else if(d.sname=='Oman'){d.stotal=158.27869;}
else if(d.sname=='Iran'){d.stotal=152.12393;}
else if(d.sname=='Bahrain'){d.stotal=109.69457;}
else if(d.sname=='Jordània'){d.stotal=40.72157;}
else if(d.sname=='Iraq'){d.stotal=0.15072;}
else if(d.sname=='Sri Lanka'){d.stotal=284.54743;}
else if(d.sname=='Kazakhstan'){d.stotal=143.7202;}
else if(d.sname=='Índia'){d.stotal=124.4261;}
else if(d.sname=='Afganistan'){d.stotal=59.93162;}
else if(d.sname=='Pakistan'){d.stotal=58.51479;}
else if(d.sname=='Bangladesh'){d.stotal=14.39019;}
else if(d.sname=='Uzbekistan'){d.stotal=8.61135;}
else if(d.sname=='Kirguizistan'){d.stotal=5.62354;}
else if(d.sname=='Nepal'){d.stotal=0.64359;}
else if(d.sname=='Hong Kong'){d.stotal=13827.16748;}
else if(d.sname=='Xina'){d.stotal=10399.37641;}
else if(d.sname=='Japó'){d.stotal=4991.78457;}
else if(d.sname=='Corea del Sud'){d.stotal=1279.95594;}
else if(d.sname=='Taiwan'){d.stotal=447.87196;}
else if(d.sname=='Macau'){d.stotal=31.07267;}
else if(d.sname=='Mongòlia'){d.stotal=15.51401;}
else if(d.sname=='Corea del Nord'){d.stotal=0.594;}
else if(d.sname=='Singapur'){d.stotal=4581.538;}
else if(d.sname=='Illes Maldives'){d.stotal=3991.4206;}
else if(d.sname=='Vietnam'){d.stotal=367.56363;}
else if(d.sname=='Malàisia'){d.stotal=296.12922;}
else if(d.sname=='Tailàndia'){d.stotal=214.32695;}
else if(d.sname=='Indonèsia'){d.stotal=94.83797;}
else if(d.sname=='Myanmar'){d.stotal=61.35677;}
else if(d.sname=='Filipines'){d.stotal=55.0908;}
else if(d.sname=='Cambodja'){d.stotal=19.33329;}
else if(d.sname=='Brunei Darussalam'){d.stotal=4.17217;}
else if(d.sname=='Marroc'){d.stotal=1556.30309;}
else if(d.sname=='Tunísia'){d.stotal=896.73331;}
else if(d.sname=='Algèria'){d.stotal=559.98238;}
else if(d.sname=='Líbia'){d.stotal=251.34013;}
else if(d.sname=='Egipte'){d.stotal=181.78267;}
else if(d.sname=='Cap Verd'){d.stotal=17217.7062;}
else if(d.sname=='Mauritània'){d.stotal=885.5825;}
else if(d.sname=='Costa d\'Ivori'){d.stotal=561.96734;}
else if(d.sname=='Ghana'){d.stotal=307.56287;}
else if(d.sname=='Nigèria'){d.stotal=267.79525;}
else if(d.sname=='Tanzània'){d.stotal=232.70181;}
else if(d.sname=='Senegal'){d.stotal=214.47023;}
else if(d.sname=='Sud-àfrica'){d.stotal=204.21461;}
else if(d.sname=='Mali'){d.stotal=118.48334;}
else if(d.sname=='Maurici'){d.stotal=108.85049;}
else if(d.sname=='Guinea Equatorial'){d.stotal=57.02623;}
else if(d.sname=='Camerun'){d.stotal=38.43763;}
else if(d.sname=='Kenya'){d.stotal=29.66568;}
else if(d.sname=='República Democràtica del Congo'){d.stotal=27.79866;}
else if(d.sname=='Gàmbia'){d.stotal=16.67887;}
else if(d.sname=='Djibouti'){d.stotal=15.84247;}
else if(d.sname=='Gabon'){d.stotal=15.40283;}
else if(d.sname=='Seychelles'){d.stotal=12.06171;}
else if(d.sname=='Guinea'){d.stotal=7.492;}
else if(d.sname=='Togo'){d.stotal=7.39264;}
else if(d.sname=='Burkina Faso'){d.stotal=6.953;}
else if(d.sname=='Moçambic'){d.stotal=4.82895;}
else if(d.sname=='Angola'){d.stotal=4.52324;}
else if(d.sname=='Madagascar'){d.stotal=2.23769;}
else if(d.sname=='Uganda'){d.stotal=1.8675;}
else if(d.sname=='Txad'){d.stotal=1.16047;}
else if(d.sname=='Lesotho'){d.stotal=0.92639;}
else if(d.sname=='Zàmbia'){d.stotal=0.71495;}
else if(d.sname=='Zimbàbue'){d.stotal=0.70839;}
else if(d.sname=='Níger'){d.stotal=0.06496;}
else if(d.sname=='Estats Units'){d.stotal=31890.82515;}
else if(d.sname=='Canadà'){d.stotal=1496.98258;}
else if(d.sname=='Grenlàndia'){d.stotal=0.40636;}
else if(d.sname=='Mèxic'){d.stotal=40657.73536;}
else if(d.sname=='República Dominicana'){d.stotal=36487.37721;}
else if(d.sname=='Jamaica'){d.stotal=19152.9367;}
else if(d.sname=='Cuba'){d.stotal=12440.34064;}
else if(d.sname=='Xile'){d.stotal=2165.81134;}
else if(d.sname=='Costa Rica'){d.stotal=1557.83348;}
else if(d.sname=='Antigua i Barbuda'){d.stotal=1049.67592;}
else if(d.sname=='Argentina'){d.stotal=977.19621;}
else if(d.sname=='Panamà'){d.stotal=971.38841;}
else if(d.sname=='Brasil'){d.stotal=458.21994;}
else if(d.sname=='Perú'){d.stotal=369.11823;}
else if(d.sname=='Aruba'){d.stotal=266.44948;}
else if(d.sname=='Guatemala'){d.stotal=226.11696;}
else if(d.sname=='Colòmbia'){d.stotal=185.1715;}
else if(d.sname=='Paraguai'){d.stotal=175.78352;}
else if(d.sname=='Equador'){d.stotal=164.65923;}
else if(d.sname=='Uruguai'){d.stotal=119.71951;}
else if(d.sname=='Bolívia'){d.stotal=80.27556;}
else if(d.sname=='Granada'){d.stotal=77.77805;}
else if(d.sname=='Bahames'){d.stotal=74.23153;}
else if(d.sname=='Sint Maarten'){d.stotal=64.14592;}
else if(d.sname=='Veneçuela'){d.stotal=34.02098;}
else if(d.sname=='Curaçao'){d.stotal=21.19956;}
else if(d.sname=='Hondures'){d.stotal=14.06897;}
else if(d.sname=='Sant Bartomeu'){d.stotal=10.68767;}
else if(d.sname=='Illes Verges (EUA)'){d.stotal=10.30964;}
else if(d.sname=='El Salvador'){d.stotal=9.37362;}
else if(d.sname=='Illes Turks i Caicos'){d.stotal=2.94824;}
else if(d.sname=='Saint Lucia'){d.stotal=2.4653;}
else if(d.sname=='Saint Christopher i Nevis'){d.stotal=1.45257;}
else if(d.sname=='Saint Vincent i les Grenadines'){d.stotal=1.022;}
else if(d.sname=='Bermudes'){d.stotal=0.96436;}
else if(d.sname=='Haití'){d.stotal=0.43653;}
else if(d.sname=='Guyana'){d.stotal=0.34332;}
else if(d.sname=='Nicaragua'){d.stotal=0.1;}
else if(d.sname=='Austràlia'){d.stotal=2955.36493;}
else if(d.sname=='Nova Zelanda'){d.stotal=445.74903;}
else if(d.sname=='Polinèsia Francesa'){d.stotal=120.17665;}
else if(d.sname=='Illes Fiji'){d.stotal=15.76208;}
else if(d.sname=='Nova Caledònia i dependències'){d.stotal=10.42835;}
else if(d.sname=='Illes Salomon'){d.stotal=3.69689;}
else if(d.sname=='Sense classificar'){d.stotal=11842.80323;}
";		
}else if($any=='2019'){
$paisos_cercle="if(d.sname=='França'){d.stotal=293037.50098;}else if(d.sname=='Alemanya'){d.stotal=275484.78199;}else if(d.sname=='Països Baixos'){d.stotal=251783.49289;}else if(d.sname=='Itàlia'){d.stotal=167077.45906;}else if(d.sname=='Bèlgica'){d.stotal=80580.9601;}else if(d.sname=='Portugal'){d.stotal=66053.29583;}else if(d.sname=='Grècia '){d.stotal=16996.79462;}else if(d.sname=='Àustria'){d.stotal=13570.78587;}else if(d.sname=='Finlàndia'){d.stotal=7833.77203;}else if(d.sname=='Irlanda'){d.stotal=3954.81731;}else if(d.sname=='Eslovàquia'){d.stotal=1939.53113;}else if(d.sname=='Eslovènia'){d.stotal=1091.27618;}else if(d.sname=='Xipre'){d.stotal=1017.63377;}else if(d.sname=='Lituània'){d.stotal=725.31257;}else if(d.sname=='Malta'){d.stotal=685.87663;}else if(d.sname=='Estònia'){d.stotal=532.94761;}else if(d.sname=='Luxemburg'){d.stotal=483.86544;}else if(d.sname=='Letònia'){d.stotal=109.02872;}else if(d.sname=='Regne Unit'){d.stotal=67241.73937;}else if(d.sname=='Polònia'){d.stotal=23053.53682;}else if(d.sname=='Dinamarca'){d.stotal=14044.46283;}else if(d.sname=='República Txeca'){d.stotal=12322.98582;}else if(d.sname=='Suècia'){d.stotal=11500.53939;}else if(d.sname=='Hongria'){d.stotal=10354.93662;}else if(d.sname=='Romania'){d.stotal=2765.20878;}else if(d.sname=='Croàcia'){d.stotal=2419.93217;}else if(d.sname=='Bulgària'){d.stotal=839.20993;}else if(d.sname=='Suïssa'){d.stotal=10209.06186;}else if(d.sname=='Turquia'){d.stotal=5038.19758;}else if(d.sname=='Andorra'){d.stotal=1535.62399;}else if(d.sname=='Gibraltar'){d.stotal=857.55697;}else if(d.sname=='Montenegro'){d.stotal=847.47805;}else if(d.sname=='Rússia'){d.stotal=745.04251;}else if(d.sname=='Noruega'){d.stotal=687.87465;}else if(d.sname=='Illes Fèroe'){d.stotal=368.17132;}else if(d.sname=='Ucraïna'){d.stotal=249.90692;}else if(d.sname=='Sèrbia'){d.stotal=195.74377;}else if(d.sname=='Azerbaidjan'){d.stotal=134.27615;}else if(d.sname=='San Marino'){d.stotal=119.8928;}else if(d.sname=='Albània'){d.stotal=104.8979;}else if(d.sname=='Moldàvia'){d.stotal=63.03604;}else if(d.sname=='Bòsnia i Hercegovina'){d.stotal=62.28277;}else if(d.sname=='Islàndia'){d.stotal=60.57711;}else if(d.sname=='Bielorússia'){d.stotal=34.7951;}else if(d.sname=='Ciutat del Vaticà'){d.stotal=20.62166;}else if(d.sname=='Armènia'){d.stotal=10.51346;}else if(d.sname=='Liechtenstein'){d.stotal=10.15172;}else if(d.sname=='Macedònia'){d.stotal=7.62073;}else if(d.sname=='Geòrgia'){d.stotal=6.00273;}else if(d.sname=='Israel'){d.stotal=1736.64958;}else if(d.sname=='Emirats Àrabs Units'){d.stotal=937.28752;}else if(d.sname=='Aràbia Saudita'){d.stotal=503.29569;}else if(d.sname=='Kuwait'){d.stotal=379.53273;}else if(d.sname=='Líban'){d.stotal=209.78357;}else if(d.sname=='Qatar'){d.stotal=146.18531;}else if(d.sname=='Síria'){d.stotal=97.70824;}else if(d.sname=='Oman'){d.stotal=85.35118;}else if(d.sname=='Iran'){d.stotal=53.81201;}else if(d.sname=='Jordània'){d.stotal=51.3032;}else if(d.sname=='Iraq'){d.stotal=19.81861;}else if(d.sname=='Bahrain'){d.stotal=15.01296;}else if(d.sname=='Índia'){d.stotal=148.6468;}else if(d.sname=='Sri Lanka'){d.stotal=130.20388;}else if(d.sname=='Kazakhstan'){d.stotal=94.36026;}else if(d.sname=='Pakistan'){d.stotal=46.55726;}else if(d.sname=='Kirguizistan'){d.stotal=9.15666;}else if(d.sname=='Uzbekistan'){d.stotal=7.03156;}else if(d.sname=='Nepal'){d.stotal=2.5;}else if(d.sname=='Bangladesh'){d.stotal=1.47815;}else if(d.sname=='Afganistan'){d.stotal=0.25575;}else if(d.sname=='Hong Kong'){d.stotal=11015.85837;}else if(d.sname=='Japó'){d.stotal=7857.69804;}else if(d.sname=='Xina'){d.stotal=6791.81122;}else if(d.sname=='Corea del Sud'){d.stotal=3985.38143;}else if(d.sname=='Taiwan'){d.stotal=543.87839;}else if(d.sname=='Macau'){d.stotal=45.46048;}else if(d.sname=='Mongòlia'){d.stotal=5.77799;}else if(d.sname=='Singapur'){d.stotal=5363.01941;}else if(d.sname=='Illes Maldives'){d.stotal=4403.72218;}else if(d.sname=='Malàisia'){d.stotal=362.13;}else if(d.sname=='Tailàndia'){d.stotal=311.03196;}else if(d.sname=='Filipines'){d.stotal=156.45115;}else if(d.sname=='Vietnam'){d.stotal=145.29313;}else if(d.sname=='Indonèsia'){d.stotal=124.21731;}else if(d.sname=='Myanmar'){d.stotal=104.36871;}else if(d.sname=='Cambodja'){d.stotal=42.62111;}else if(d.sname=='Brunei Darussalam'){d.stotal=1.81914;}else if(d.sname=='Laos'){d.stotal=0.30547;}else if(d.sname=='Marroc'){d.stotal=1550.34529;}else if(d.sname=='Tunísia'){d.stotal=1416.75084;}else if(d.sname=='Egipte'){d.stotal=717.04589;}else if(d.sname=='Algèria'){d.stotal=708.00492;}else if(d.sname=='Líbia'){d.stotal=241.54548;}else if(d.sname=='Cap Verd'){d.stotal=6533.20104;}else if(d.sname=='Tanzània'){d.stotal=4935.26644;}else if(d.sname=='Costa d\'Ivori'){d.stotal=3027.05577;}else if(d.sname=='Ghana'){d.stotal=580.18985;}else if(d.sname=='Nigèria'){d.stotal=336.00902;}else if(d.sname=='Mauritània'){d.stotal=205.7664;}else if(d.sname=='Sud-àfrica'){d.stotal=187.07509;}else if(d.sname=='Senegal'){d.stotal=101.46568;}else if(d.sname=='Maurici'){d.stotal=99.20633;}else if(d.sname=='Guinea Equatorial'){d.stotal=59.34801;}else if(d.sname=='Kenya'){d.stotal=54.35852;}else if(d.sname=='Guinea'){d.stotal=40.3345;}else if(d.sname=='Togo'){d.stotal=30.32571;}else if(d.sname=='Seychelles'){d.stotal=28.74671;}else if(d.sname=='Angola'){d.stotal=26.07498;}else if(d.sname=='Etiòpia'){d.stotal=16.55397;}else if(d.sname=='Mali'){d.stotal=15.0602;}else if(d.sname=='Camerun'){d.stotal=13.92696;}else if(d.sname=='Gàmbia'){d.stotal=11.197;}else if(d.sname=='República Centreafricana'){d.stotal=8.77798;}else if(d.sname=='Burkina Faso'){d.stotal=7.43759;}else if(d.sname=='Djibouti'){d.stotal=3.44107;}else if(d.sname=='Uganda'){d.stotal=1.98715;}else if(d.sname=='Gabon'){d.stotal=1.98486;}else if(d.sname=='Guinea Bissau'){d.stotal=1.64;}else if(d.sname=='Moçambic'){d.stotal=0.86372;}else if(d.sname=='Swazilàndia'){d.stotal=0.72959;}else if(d.sname=='Namíbia'){d.stotal=0.70613;}else if(d.sname=='Zimbàbue'){d.stotal=0.67819;}else if(d.sname=='Sierra Leone'){d.stotal=0.54783;}else if(d.sname=='Eritrea'){d.stotal=0.25;}else if(d.sname=='República Democràtica del Congo'){d.stotal=0.21679;}else if(d.sname=='Congo'){d.stotal=0.14492;}else if(d.sname=='Estats Units'){d.stotal=24527.03679;}else if(d.sname=='Canadà'){d.stotal=1070.09558;}else if(d.sname=='Grenlàndia'){d.stotal=0.23582;}else if(d.sname=='Mèxic'){d.stotal=54098.67036;}else if(d.sname=='República Dominicana'){d.stotal=38211.58402;}else if(d.sname=='Jamaica'){d.stotal=21741.8347;}else if(d.sname=='Cuba'){d.stotal=13475.4552;}else if(d.sname=='Sint Maarten'){d.stotal=2241.24116;}else if(d.sname=='Xile'){d.stotal=1222.16163;}else if(d.sname=='Colòmbia'){d.stotal=710.29115;}else if(d.sname=='Costa Rica'){d.stotal=610.16929;}else if(d.sname=='Brasil'){d.stotal=603.73248;}else if(d.sname=='Illes Caiman'){d.stotal=600.962;}else if(d.sname=='Panamà'){d.stotal=556.77142;}else if(d.sname=='Antigua i Barbuda'){d.stotal=500.25877;}else if(d.sname=='Dominica'){d.stotal=288.18052;}else if(d.sname=='Argentina'){d.stotal=271.86895;}else if(d.sname=='Aruba'){d.stotal=173.73286;}else if(d.sname=='Equador'){d.stotal=151.64753;}else if(d.sname=='Perú'){d.stotal=142.40534;}else if(d.sname=='Uruguai'){d.stotal=125.57495;}else if(d.sname=='Paraguai'){d.stotal=121.44594;}else if(d.sname=='Guatemala'){d.stotal=74.21958;}else if(d.sname=='Granada'){d.stotal=62.41869;}else if(d.sname=='Bahames'){d.stotal=59.32099;}else if(d.sname=='Saint Lucia'){d.stotal=47.5152;}else if(d.sname=='Bolívia'){d.stotal=43.7871;}else if(d.sname=='Hondures'){d.stotal=13.83525;}else if(d.sname=='Illes Verges (EUA)'){d.stotal=13.76392;}else if(d.sname=='Veneçuela'){d.stotal=13.16597;}else if(d.sname=='Curaçao'){d.stotal=11.23302;}else if(d.sname=='El Salvador'){d.stotal=7.98082;}else if(d.sname=='Saint Christopher i Nevis'){d.stotal=7.58851;}else if(d.sname=='Barbados'){d.stotal=7.56176;}else if(d.sname=='Nicaragua'){d.stotal=6.08219;}else if(d.sname=='Haití'){d.stotal=4.59688;}else if(d.sname=='Sant Bartomeu'){d.stotal=3.53817;}else if(d.sname=='Bermudes'){d.stotal=2.0226;}else if(d.sname=='Surinam'){d.stotal=0.35716;}else if(d.sname=='Trinitat i Tobago'){d.stotal=0.13224;}else if(d.sname=='Austràlia'){d.stotal=2709.69307;}else if(d.sname=='Nova Zelanda'){d.stotal=352.77964;}else if(d.sname=='Polinèsia Francesa'){d.stotal=66.40865;}else if(d.sname=='Illes Fiji'){d.stotal=6.038;}else if(d.sname=='Nova Caledònia i dependències'){d.stotal=1.20954;}else if(d.sname=='Palau'){d.stotal=1;}else if(d.sname=='Guam'){d.stotal=0.63457;}else if(d.sname=='Illes Marshall'){d.stotal=0.62892;}else if(d.sname=='Sense classificar'){d.stotal=16468.06845;}";	
}else if($any=='2020'){
$paisos_cercle="if(d.sname=='França'){d.stotal=395767.4352;}
else if(d.sname=='Alemanya'){d.stotal=215290.66989;}
else if(d.sname=='Itàlia'){d.stotal=119251.96579;}
else if(d.sname=='Portugal'){d.stotal=58050.55255;}
else if(d.sname=='Bèlgica'){d.stotal=54430.14774;}
else if(d.sname=='Països Baixos'){d.stotal=47390.97001;}
else if(d.sname=='Grècia'){d.stotal=19613.75853;}
else if(d.sname=='Àustria'){d.stotal=11014.62351;}
else if(d.sname=='Malta'){d.stotal=9053.9628;}
else if(d.sname=='Finlàndia'){d.stotal=7350.38154;}
else if(d.sname=='Irlanda'){d.stotal=2879.1323;}
else if(d.sname=='Eslovàquia'){d.stotal=1407.25368;}
else if(d.sname=='Lituània'){d.stotal=1383.70385;}
else if(d.sname=='Xipre'){d.stotal=1092.7661;}
else if(d.sname=='Estònia'){d.stotal=571.77836;}
else if(d.sname=='Luxemburg'){d.stotal=239.97298;}
else if(d.sname=='Eslovènia'){d.stotal=217.18639;}
else if(d.sname=='Letònia'){d.stotal=123.57467;}
else if(d.sname=='Regne Unit'){d.stotal=186334.01201;}
else if(d.sname=='Polònia'){d.stotal=17055.3624;}
else if(d.sname=='Dinamarca'){d.stotal=13657.75828;}
else if(d.sname=='República Txeca'){d.stotal=9267.60268;}
else if(d.sname=='Hongria'){d.stotal=8304.76189;}
else if(d.sname=='Suècia'){d.stotal=6607.47321;}
else if(d.sname=='Croàcia'){d.stotal=5991.73064;}
else if(d.sname=='Romania'){d.stotal=3317.01732;}
else if(d.sname=='Bulgària'){d.stotal=675.76464;}
else if(d.sname=='Suïssa'){d.stotal=11516.42623;}
else if(d.sname=='Turquia'){d.stotal=4588.21809;}
else if(d.sname=='Andorra'){d.stotal=1917.67676;}
else if(d.sname=='Rússia'){d.stotal=791.61557;}
else if(d.sname=='Noruega'){d.stotal=685.88223;}
else if(d.sname=='Gibraltar'){d.stotal=587.19686;}
else if(d.sname=='Illes Fèroe'){d.stotal=369.96154;}
else if(d.sname=='Ucraïna'){d.stotal=274.34152;}
else if(d.sname=='Montenegro'){d.stotal=177.10586;}
else if(d.sname=='Albània'){d.stotal=120.74943;}
else if(d.sname=='Geòrgia'){d.stotal=119.25515;}
else if(d.sname=='Islàndia'){d.stotal=76.83576;}
else if(d.sname=='Moldàvia'){d.stotal=68.81772;}
else if(d.sname=='Sèrbia'){d.stotal=64.55893;}
else if(d.sname=='San Marino'){d.stotal=44.33328;}
else if(d.sname=='Azerbaidjan'){d.stotal=30.71786;}
else if(d.sname=='Bòsnia i Hercegovina'){d.stotal=27.75459;}
else if(d.sname=='Bielorússia'){d.stotal=8.33542;}
else if(d.sname=='Ciutat del Vaticà'){d.stotal=7.78331;}
else if(d.sname=='Macedònia'){d.stotal=4.54537;}
else if(d.sname=='Armènia'){d.stotal=2.77361;}
else if(d.sname=='Liechtenstein'){d.stotal=1.55539;}
else if(d.sname=='Kosovo'){d.stotal=0.95389;}
else if(d.sname=='Emirats Àrabs Units'){d.stotal=1518.6534;}
else if(d.sname=='Israel'){d.stotal=1464.79448;}
else if(d.sname=='Kuwait'){d.stotal=305.78035;}
else if(d.sname=='Aràbia Saudita'){d.stotal=286.16492;}
else if(d.sname=='Qatar'){d.stotal=275.53454;}
else if(d.sname=='Líban'){d.stotal=140.88658;}
else if(d.sname=='Oman'){d.stotal=78.45286;}
else if(d.sname=='Bahrain'){d.stotal=35.54332;}
else if(d.sname=='Jordània'){d.stotal=29.47007;}
else if(d.sname=='Iraq'){d.stotal=6.59024;}
else if(d.sname=='Síria'){d.stotal=5.01425;}
else if(d.sname=='Iran'){d.stotal=4.50938;}
else if(d.sname=='Índia'){d.stotal=103.66131;}
else if(d.sname=='Kazakhstan'){d.stotal=32.41966;}
else if(d.sname=='Sri Lanka'){d.stotal=29.80791;}
else if(d.sname=='Uzbekistan'){d.stotal=15.7558;}
else if(d.sname=='Kirguizistan'){d.stotal=4.5109;}
else if(d.sname=='Pakistan'){d.stotal=4.49172;}
else if(d.sname=='Nepal'){d.stotal=0.5038;}
else if(d.sname=='Bangladesh'){d.stotal=0.17944;}
else if(d.sname=='Xina'){d.stotal=7642.07314;}
else if(d.sname=='Hong Kong'){d.stotal=6838.29077;}
else if(d.sname=='Japó'){d.stotal=5666.7405;}
else if(d.sname=='Corea del Sud'){d.stotal=1121.15646;}
else if(d.sname=='Taiwan'){d.stotal=763.13107;}
else if(d.sname=='Mongòlia'){d.stotal=48.80882;}
else if(d.sname=='Macau'){d.stotal=15.64956;}
else if(d.sname=='Singapur'){d.stotal=2033.60312;}
else if(d.sname=='Vietnam'){d.stotal=210.8983;}
else if(d.sname=='Tailàndia'){d.stotal=100.37926;}
else if(d.sname=='Malàisia'){d.stotal=97.6369;}
else if(d.sname=='Illes Maldives'){d.stotal=96.39175;}
else if(d.sname=='Filipines'){d.stotal=92.28059;}
else if(d.sname=='Myanmar'){d.stotal=79.09522;}
else if(d.sname=='Indonèsia'){d.stotal=60.94717;}
else if(d.sname=='Cambodja'){d.stotal=34.9089;}
else if(d.sname=='Brunei Darussalam'){d.stotal=6.47688;}
else if(d.sname=='Laos'){d.stotal=0.17751;}
else if(d.sname=='Marroc'){d.stotal=1123.48057;}
else if(d.sname=='Tunísia'){d.stotal=869.76927;}
else if(d.sname=='Líbia'){d.stotal=120.98174;}
else if(d.sname=='Algèria'){d.stotal=95.52083;}
else if(d.sname=='Egipte'){d.stotal=79.64552;}
else if(d.sname=='Sudan'){d.stotal=0.28512;}
else if(d.sname=='Cap Verd'){d.stotal=17050.17617;}
else if(d.sname=='Kenya'){d.stotal=4535.35867;}
else if(d.sname=='Senegal'){d.stotal=2595.86262;}
else if(d.sname=='Tanzània'){d.stotal=1789.5246;}
else if(d.sname=='Costa d\'Ivori'){d.stotal=1450.14779;}
else if(d.sname=='Ghana'){d.stotal=284.46092;}
else if(d.sname=='Nigèria'){d.stotal=252.53284;}
else if(d.sname=='Maurici'){d.stotal=233.98702;}
else if(d.sname=='Sud-àfrica'){d.stotal=210.47159;}
else if(d.sname=='Mauritània'){d.stotal=87.89542;}
else if(d.sname=='Gabon'){d.stotal=84.67977;}
else if(d.sname=='Guinea'){d.stotal=36.36631;}
else if(d.sname=='Burkina Faso'){d.stotal=30.59678;}
else if(d.sname=='Mali'){d.stotal=29.62937;}
else if(d.sname=='Guinea Equatorial'){d.stotal=23.3138;}
else if(d.sname=='Angola'){d.stotal=22.67001;}
else if(d.sname=='Camerun'){d.stotal=22.15823;}
else if(d.sname=='Togo'){d.stotal=15.79614;}
else if(d.sname=='Eritrea'){d.stotal=8.89653;}
else if(d.sname=='Uganda'){d.stotal=3.27567;}
else if(d.sname=='Seychelles'){d.stotal=3.23628;}
else if(d.sname=='Burundi'){d.stotal=3.18592;}
else if(d.sname=='Moçambic'){d.stotal=3.05502;}
else if(d.sname=='Gàmbia'){d.stotal=2.4137;}
else if(d.sname=='República Democràtica del Congo'){d.stotal=2.04802;}
else if(d.sname=='Botswana'){d.stotal=0.955;}
else if(d.sname=='Sierra Leone'){d.stotal=0.83313;}
else if(d.sname=='Sudan del Sud'){d.stotal=0.70248;}
else if(d.sname=='Swazilàndia'){d.stotal=0.63055;}
else if(d.sname=='Benín'){d.stotal=0.56482;}
else if(d.sname=='Congo'){d.stotal=0.48028;}
else if(d.sname=='Namíbia'){d.stotal=0.45;}
else if(d.sname=='República Centreafricana'){d.stotal=0.27956;}
else if(d.sname=='Madagascar'){d.stotal=0.26903;}
else if(d.sname=='Zimbàbue'){d.stotal=0.238;}
else if(d.sname=='Zàmbia'){d.stotal=0.17895;}
else if(d.sname=='Etiòpia'){d.stotal=0.17795;}
else if(d.sname=='Malawi'){d.stotal=0.12796;}
else if(d.sname=='Estats Units'){d.stotal=67793.79769;}
else if(d.sname=='Canadà'){d.stotal=7440.6027;}
else if(d.sname=='República Dominicana'){d.stotal=19956.50229;}
else if(d.sname=='Jamaica'){d.stotal=13803.03382;}
else if(d.sname=='Mèxic'){d.stotal=9183.52128;}
else if(d.sname=='Cuba'){d.stotal=5690.62618;}
else if(d.sname=='Panamà'){d.stotal=1283.90843;}
else if(d.sname=='Xile'){d.stotal=1159.4831;}
else if(d.sname=='Brasil'){d.stotal=1126.84529;}
else if(d.sname=='Antigua i Barbuda'){d.stotal=828.5193;}
else if(d.sname=='Illes Caiman'){d.stotal=544.83755;}
else if(d.sname=='Saint Vincent i les Grenadines'){d.stotal=463.58492;}
else if(d.sname=='Argentina'){d.stotal=342.09923;}
else if(d.sname=='Colòmbia'){d.stotal=214.25863;}
else if(d.sname=='Perú'){d.stotal=208.87348;}
else if(d.sname=='Equador'){d.stotal=189.42338;}
else if(d.sname=='Costa Rica'){d.stotal=167.05915;}
else if(d.sname=='Sint Maarten'){d.stotal=141.68497;}
else if(d.sname=='Aruba'){d.stotal=84.4676;}
else if(d.sname=='Illes Verges Britàniques'){d.stotal=76.84953;}
else if(d.sname=='Veneçuela'){d.stotal=71.94095;}
else if(d.sname=='Curaçao'){d.stotal=63.43984;}
else if(d.sname=='Uruguai'){d.stotal=49.13114;}
else if(d.sname=='Dominica'){d.stotal=42.865;}
else if(d.sname=='Paraguai'){d.stotal=40.95806;}
else if(d.sname=='Bahames'){d.stotal=34.37317;}
else if(d.sname=='Bolívia'){d.stotal=29.562;}
else if(d.sname=='Granada'){d.stotal=25.0725;}
else if(d.sname=='Nicaragua'){d.stotal=19.36075;}
else if(d.sname=='Guatemala'){d.stotal=17.13928;}
else if(d.sname=='Illes Verges (EUA)'){d.stotal=10.56619;}
else if(d.sname=='El Salvador'){d.stotal=9.10601;}
else if(d.sname=='Surinam'){d.stotal=8.9605;}
else if(d.sname=='Hondures'){d.stotal=7.99488;}
else if(d.sname=='Sant Bartomeu'){d.stotal=5.53228;}
else if(d.sname=='Bermudes'){d.stotal=3.31108;}
else if(d.sname=='Haití'){d.stotal=2.70247;}
else if(d.sname=='Barbados'){d.stotal=0.498;}
else if(d.sname=='Trinitat i Tobago'){d.stotal=0.23184;}
else if(d.sname=='Austràlia'){d.stotal=2459.42449;}
else if(d.sname=='Nova Zelanda'){d.stotal=249.56257;}
else if(d.sname=='Palau'){d.stotal=2.834;}
else if(d.sname=='Nova Caledònia i dependències'){d.stotal=2.06994;}
else if(d.sname=='Polinèsia Francesa'){d.stotal=0.97313;}
else if(d.sname=='Illes Marshall'){d.stotal=0.458;}
else if(d.sname=='Guam'){d.stotal=0.42975;}
else if(d.sname=='Sense classificar'){d.stotal=21779.38432;}";	
}else if($any=='2021'){
	$paisos_cercle="if(d.sname=='Alemanya'){d.stotal=311639.41408;}
	else if(d.sname=='França'){d.stotal=287721.45527;}
	else if(d.sname=='Països Baixos'){d.stotal=207630.32409;}
	else if(d.sname=='Itàlia'){d.stotal=152795.19282;}
	else if(d.sname=='Portugal'){d.stotal=100587.04934;}
	else if(d.sname=='Bèlgica'){d.stotal=79941.87548;}
	else if(d.sname=='Grècia '){d.stotal=35543.14667;}
	else if(d.sname=='Àustria'){d.stotal=18346.84837;}
	else if(d.sname=='Finlàndia'){d.stotal=5299.46652;}
	else if(d.sname=='Irlanda'){d.stotal=4335.55084;}
	else if(d.sname=='Estònia'){d.stotal=1616.51986;}
	else if(d.sname=='Lituània'){d.stotal=1573.18546;}
	else if(d.sname=='Eslovènia'){d.stotal=1286.34432;}
	else if(d.sname=='Eslovàquia'){d.stotal=1141.9537;}
	else if(d.sname=='Xipre'){d.stotal=1000.92123;}
	else if(d.sname=='Luxemburg'){d.stotal=639.94658;}
	else if(d.sname=='Malta'){d.stotal=532.22439;}
	else if(d.sname=='Letònia'){d.stotal=133.97657;}
	else if(d.sname=='Polònia'){d.stotal=29914.82198;}
	else if(d.sname=='Dinamarca'){d.stotal=19166.69022;}
	else if(d.sname=='República Txeca'){d.stotal=12769.02586;}
	else if(d.sname=='Hongria'){d.stotal=12411.39934;}
	else if(d.sname=='Suècia'){d.stotal=9315.86333;}
	else if(d.sname=='Romania'){d.stotal=7942.51974;}
	else if(d.sname=='Croàcia'){d.stotal=1234.44842;}
	else if(d.sname=='Bulgària'){d.stotal=360.91199;}
	else if(d.sname=='Regne Unit'){d.stotal=101758.43284;}
	else if(d.sname=='Suïssa'){d.stotal=12271.9712;}
	else if(d.sname=='Turquia'){d.stotal=9398.96479;}
	else if(d.sname=='Andorra'){d.stotal=2881.02482;}
	else if(d.sname=='Gibraltar'){d.stotal=1737.89967;}
	else if(d.sname=='Noruega'){d.stotal=1378.29882;}
	else if(d.sname=='Rússia'){d.stotal=468.51895;}
	else if(d.sname=='Illes Fèroe'){d.stotal=458.66364;}
	else if(d.sname=='Ucraïna'){d.stotal=168.97167;}
	else if(d.sname=='San Marino'){d.stotal=95.86875;}
	else if(d.sname=='Geòrgia'){d.stotal=85.12374;}
	else if(d.sname=='Albània'){d.stotal=77.30916;}
	else if(d.sname=='Azerbaidjan'){d.stotal=75.33216;}
	else if(d.sname=='Islàndia'){d.stotal=66.99737;}
	else if(d.sname=='Sèrbia'){d.stotal=62.81026;}
	else if(d.sname=='Moldàvia'){d.stotal=44.45566;}
	else if(d.sname=='Bòsnia i Hercegovina'){d.stotal=39.37471;}
	else if(d.sname=='Montenegro'){d.stotal=34.51636;}
	else if(d.sname=='Armènia'){d.stotal=16.10167;}
	else if(d.sname=='Bielorússia'){d.stotal=7.50357;}
	else if(d.sname=='Kosovo'){d.stotal=6.7452;}
	else if(d.sname=='Macedònia'){d.stotal=2.92084;}
	else if(d.sname=='Liechtenstein'){d.stotal=2.50437;}
	else if(d.sname=='Emirats Àrabs Units'){d.stotal=2272.49402;}
	else if(d.sname=='Israel'){d.stotal=1659.45146;}
	else if(d.sname=='Iraq'){d.stotal=274.5294;}
	else if(d.sname=='Qatar'){d.stotal=186.42025;}
	else if(d.sname=='Kuwait'){d.stotal=170.3749;}
	else if(d.sname=='Oman'){d.stotal=159.0297;}
	else if(d.sname=='Líban'){d.stotal=122.32656;}
	else if(d.sname=='Aràbia Saudita'){d.stotal=99.24632;}
	else if(d.sname=='Jordània'){d.stotal=86.12576;}
	else if(d.sname=='Iran'){d.stotal=50;}
	else if(d.sname=='Bahrain'){d.stotal=11.33611;}
	else if(d.sname=='Kazakhstan'){d.stotal=114.01342;}
	else if(d.sname=='Pakistan'){d.stotal=84.1267;}
	else if(d.sname=='Índia'){d.stotal=82.53732;}
	else if(d.sname=='Uzbekistan'){d.stotal=25.46646;}
	else if(d.sname=='Sri Lanka'){d.stotal=9.10152;}
	else if(d.sname=='Nepal'){d.stotal=0.38716;}
	else if(d.sname=='Kirguizistan'){d.stotal=0.23446;}
	else if(d.sname=='Hong Kong'){d.stotal=10071.49299;}
	else if(d.sname=='Xina'){d.stotal=7601.01776;}
	else if(d.sname=='Japó'){d.stotal=6029.97362;}
	else if(d.sname=='Corea del Sud'){d.stotal=1716.80807;}
	else if(d.sname=='Taiwan'){d.stotal=516.32839;}
	else if(d.sname=='Macau'){d.stotal=116.45671;}
	else if(d.sname=='Mongòlia'){d.stotal=37.67039;}
	else if(d.sname=='Singapur'){d.stotal=2292.99829;}
	else if(d.sname=='Illes Maldives'){d.stotal=237.89911;}
	else if(d.sname=='Tailàndia'){d.stotal=125.41048;}
	else if(d.sname=='Malàisia'){d.stotal=111.89382;}
	else if(d.sname=='Vietnam'){d.stotal=88.56323;}
	else if(d.sname=='Filipines'){d.stotal=31.7204;}
	else if(d.sname=='Indonèsia'){d.stotal=27.03982;}
	else if(d.sname=='Brunei Darussalam'){d.stotal=6.01194;}
	else if(d.sname=='Cambodja'){d.stotal=2.10846;}
	else if(d.sname=='Marroc'){d.stotal=1598.77492;}
	else if(d.sname=='Egipte'){d.stotal=1122.95175;}
	else if(d.sname=='Tunísia'){d.stotal=477.55246;}
	else if(d.sname=='Líbia'){d.stotal=413.71168;}
	else if(d.sname=='Algèria'){d.stotal=178.41606;}
	else if(d.sname=='Sàhara Occidental'){d.stotal=0.8;}
	else if(d.sname=='República Democràtica del Congo'){d.stotal=54496.81877;}
	else if(d.sname=='Senegal'){d.stotal=14328.72471;}
	else if(d.sname=='Tanzània'){d.stotal=12584.88516;}
	else if(d.sname=='Kenya'){d.stotal=5190.85579;}
	else if(d.sname=='Costa d\'Ivori'){d.stotal=1659.6475;}
	else if(d.sname=='Cap Verd'){d.stotal=1567.77151;}
	else if(d.sname=='Ghana'){d.stotal=1418.18058;}
	else if(d.sname=='Mauritània'){d.stotal=673.61108;}
	else if(d.sname=='Nigèria'){d.stotal=514.16973;}
	else if(d.sname=='Congo'){d.stotal=301.94;}
	else if(d.sname=='Sud-àfrica'){d.stotal=255.44815;}
	else if(d.sname=='Maurici'){d.stotal=58.21476;}
	else if(d.sname=='Camerun'){d.stotal=53.9318;}
	else if(d.sname=='Seychelles'){d.stotal=35.90014;}
	else if(d.sname=='Mali'){d.stotal=34.94534;}
	else if(d.sname=='Djibouti'){d.stotal=33.6562;}
	else if(d.sname=='Madagascar'){d.stotal=31.70634;}
	else if(d.sname=='Burkina Faso'){d.stotal=25.05494;}
	else if(d.sname=='Gabon'){d.stotal=22.43361;}
	else if(d.sname=='Guinea Equatorial'){d.stotal=22.35744;}
	else if(d.sname=='Togo'){d.stotal=17.58565;}
	else if(d.sname=='Gàmbia'){d.stotal=16.28476;}
	else if(d.sname=='Guinea'){d.stotal=13.35;}
	else if(d.sname=='Angola'){d.stotal=5.6239;}
	else if(d.sname=='Benín'){d.stotal=2.7;}
	else if(d.sname=='Etiòpia'){d.stotal=1.97252;}
	else if(d.sname=='Namíbia'){d.stotal=0.50121;}
	else if(d.sname=='Guinea Bissau'){d.stotal=0.3;}
	else if(d.sname=='Níger'){d.stotal=0.20325;}
	else if(d.sname=='Zàmbia'){d.stotal=0.1649;}
	else if(d.sname=='Eritrea'){d.stotal=0.08446;}
	else if(d.sname=='Estats Units'){d.stotal=32024.59519;}
	else if(d.sname=='Canadà'){d.stotal=758.68372;}
	else if(d.sname=='Grenlàndia'){d.stotal=0.725;}
	else if(d.sname=='República Dominicana'){d.stotal=13487.8222;}
	else if(d.sname=='Mèxic'){d.stotal=7474.48064;}
	else if(d.sname=='Aruba'){d.stotal=5834.64147;}
	else if(d.sname=='Jamaica'){d.stotal=4894.66387;}
	else if(d.sname=='Cuba'){d.stotal=4188.04192;}
	else if(d.sname=='Xile'){d.stotal=2968.42806;}
	else if(d.sname=='Granada'){d.stotal=734.97457;}
	else if(d.sname=='Antigua i Barbuda'){d.stotal=520.75585;}
	else if(d.sname=='Guatemala'){d.stotal=381.81932;}
	else if(d.sname=='Panamà'){d.stotal=293.89467;}
	else if(d.sname=='Colòmbia'){d.stotal=281.89731;}
	else if(d.sname=='Perú'){d.stotal=276.12875;}
	else if(d.sname=='Hondures'){d.stotal=270.53149;}
	else if(d.sname=='Illes Verges Britàniques'){d.stotal=258.43432;}
	else if(d.sname=='Costa Rica'){d.stotal=240.94304;}
	else if(d.sname=='Brasil'){d.stotal=224.82235;}
	else if(d.sname=='Equador'){d.stotal=218.60014;}
	else if(d.sname=='Argentina'){d.stotal=170.38144;}
	else if(d.sname=='El Salvador'){d.stotal=130.42542;}
	else if(d.sname=='Paraguai'){d.stotal=116.33933;}
	else if(d.sname=='Nicaragua'){d.stotal=85.5041;}
	else if(d.sname=='Bolívia'){d.stotal=80.46934;}
	else if(d.sname=='Illes Turks i Caicos'){d.stotal=73.72;}
	else if(d.sname=='Uruguai'){d.stotal=65.40644;}
	else if(d.sname=='Veneçuela'){d.stotal=54.78357;}
	else if(d.sname=='Bahames'){d.stotal=35.91706;}
	else if(d.sname=='Illes Caiman'){d.stotal=26.30468;}
	else if(d.sname=='Saint Vincent i les Grenadines'){d.stotal=24.11625;}
	else if(d.sname=='Sint Maarten'){d.stotal=17.63199;}
	else if(d.sname=='Trinitat i Tobago'){d.stotal=11.35577;}
	else if(d.sname=='Curaçao'){d.stotal=8.30981;}
	else if(d.sname=='Sant Bartomeu'){d.stotal=6.79685;}
	else if(d.sname=='Haití'){d.stotal=3.773;}
	else if(d.sname=='Bermudes'){d.stotal=3.60105;}
	else if(d.sname=='AnguIlla'){d.stotal=1.273;}
	else if(d.sname=='Illes Verges (EUA)'){d.stotal=0.8837;}
	else if(d.sname=='Illes Malvines'){d.stotal=0.47521;}
	else if(d.sname=='Barbados'){d.stotal=0.19836;}
	else if(d.sname=='Saint Christopher i Nevis'){d.stotal=0.08721;}
	else if(d.sname=='Austràlia'){d.stotal=2822.1052;}
	else if(d.sname=='Nova Zelanda'){d.stotal=581.88256;}
	else if(d.sname=='Polinèsia Francesa'){d.stotal=15.97098;}
	else if(d.sname=='Papua Nova Guinea'){d.stotal=0.50175;}
	else if(d.sname=='Illes Marianes Septentrionals'){d.stotal=0.285;}
	else if(d.sname=='Nova Caledònia i dependències'){d.stotal=0.08513;}
	else if(d.sname=='Sense classificar'){d.stotal=100482.38686;}	
	";	
}else if($any=='2022'){
		$paisos_cercle="if(d.sname=='Alemanya'){d.stotal=378795.60848;}
		else if(d.sname=='França'){d.stotal=283212.43586;}
		else if(d.sname=='Itàlia'){d.stotal=217673.7733;}
		else if(d.sname=='Bèlgica'){d.stotal=111162.805;}
		else if(d.sname=='Irlanda'){d.stotal=106633.32371;}
		else if(d.sname=='Portugal'){d.stotal=104737.01274;}
		else if(d.sname=='Països Baixos'){d.stotal=90361.0643;}
		else if(d.sname=='Grècia '){d.stotal=33277.90556;}
		else if(d.sname=='Àustria'){d.stotal=18958.26473;}
		else if(d.sname=='Finlàndia'){d.stotal=8706.3813;}
		else if(d.sname=='Eslovènia'){d.stotal=3732.57416;}
		else if(d.sname=='Estònia'){d.stotal=2244.646;}
		else if(d.sname=='Eslovàquia'){d.stotal=1667.46671;}
		else if(d.sname=='Lituània'){d.stotal=1626.75914;}
		else if(d.sname=='Xipre'){d.stotal=1158.70917;}
		else if(d.sname=='Malta'){d.stotal=735.79314;}
		else if(d.sname=='Luxemburg'){d.stotal=301.62474;}
		else if(d.sname=='Letònia'){d.stotal=243.69861;}
		else if(d.sname=='Polònia'){d.stotal=39107.20355;}
		else if(d.sname=='Dinamarca'){d.stotal=30378.13903;}
		else if(d.sname=='República Txeca'){d.stotal=22796.83698;}
		else if(d.sname=='Suècia'){d.stotal=18307.91324;}
		else if(d.sname=='Hongria'){d.stotal=16546.87488;}
		else if(d.sname=='Romania'){d.stotal=8842.50789;}
		else if(d.sname=='Croàcia'){d.stotal=2132.14932;}
		else if(d.sname=='Bulgària'){d.stotal=837.71844;}
		else if(d.sname=='Regne Unit'){d.stotal=61160.31809;}
		else if(d.sname=='Suïssa'){d.stotal=13770.65403;}
		else if(d.sname=='Gibraltar'){d.stotal=4549.26367;}
		else if(d.sname=='Turquia'){d.stotal=4169.04383;}
		else if(d.sname=='Andorra'){d.stotal=3012.86524;}
		else if(d.sname=='Noruega'){d.stotal=1481.54424;}
		else if(d.sname=='Montenegro'){d.stotal=319.681;}
		else if(d.sname=='Illes Fèroe'){d.stotal=289.60693;}
		else if(d.sname=='Rússia'){d.stotal=177.07152;}
		else if(d.sname=='Sèrbia'){d.stotal=149.53303;}
		else if(d.sname=='San Marino'){d.stotal=132.15349;}
		else if(d.sname=='Geòrgia'){d.stotal=122.66484;}
		else if(d.sname=='Moldàvia'){d.stotal=91.51533;}
		else if(d.sname=='Azerbaidjan'){d.stotal=77.91249;}
		else if(d.sname=='Islàndia'){d.stotal=60.74202;}
		else if(d.sname=='Bòsnia i Hercegovina'){d.stotal=52.6918;}
		else if(d.sname=='Ucraïna'){d.stotal=39.95036;}
		else if(d.sname=='Albània'){d.stotal=28.8109;}
		else if(d.sname=='Armènia'){d.stotal=21.22;}
		else if(d.sname=='Kosovo'){d.stotal=13.17932;}
		else if(d.sname=='Bielorússia'){d.stotal=8.76298;}
		else if(d.sname=='Macedònia'){d.stotal=8.52362;}
		else if(d.sname=='Liechtenstein'){d.stotal=5.4;}
		else if(d.sname=='Emirats Àrabs Units'){d.stotal=5752.19589;}
		else if(d.sname=='Israel'){d.stotal=2030.11408;}
		else if(d.sname=='Aràbia Saudita'){d.stotal=890.93103;}
		else if(d.sname=='Líban'){d.stotal=579.28397;}
		else if(d.sname=='Kuwait'){d.stotal=372.58318;}
		else if(d.sname=='Jordània'){d.stotal=169.5366;}
		else if(d.sname=='Qatar'){d.stotal=126.337;}
		else if(d.sname=='Bahrain'){d.stotal=63.98359;}
		else if(d.sname=='Oman'){d.stotal=49.92078;}
		else if(d.sname=='Iraq'){d.stotal=44.74721;}
		else if(d.sname=='Kazakhstan'){d.stotal=249.32606;}
		else if(d.sname=='Índia'){d.stotal=172.37027;}
		else if(d.sname=='Sri Lanka'){d.stotal=92.91489;}
		else if(d.sname=='Kirguizstan'){d.stotal=39.70634;}
		else if(d.sname=='Pakistan'){d.stotal=12.12;}
		else if(d.sname=='Nepal'){d.stotal=6.65336;}
		else if(d.sname=='Hong Kong'){d.stotal=14241.10867;}
		else if(d.sname=='Japó'){d.stotal=12579.15642;}
		else if(d.sname=='Xina'){d.stotal=8933.6374;}
		else if(d.sname=='Corea del Sud'){d.stotal=3464.47375;}
		else if(d.sname=='Taiwan'){d.stotal=694.496;}
		else if(d.sname=='Macau'){d.stotal=56.89469;}
		else if(d.sname=='Mongòlia'){d.stotal=3.68895;}
		else if(d.sname=='Singapur'){d.stotal=1521.94167;}
		else if(d.sname=='Malàisia'){d.stotal=605.84391;}
		else if(d.sname=='Illes Maldives'){d.stotal=258.07734;}
		else if(d.sname=='Tailàndia'){d.stotal=143.63413;}
		else if(d.sname=='Vietnam'){d.stotal=116.70285;}
		else if(d.sname=='Myanmar'){d.stotal=83.7697;}
		else if(d.sname=='Indonèsia'){d.stotal=35.49001;}
		else if(d.sname=='Filipines'){d.stotal=24.65068;}
		else if(d.sname=='Cambodja'){d.stotal=3.21697;}
		else if(d.sname=='Brunei Darussalam'){d.stotal=1.11539;}
		else if(d.sname=='Tunísia'){d.stotal=5988.9655;}
		else if(d.sname=='Algèria'){d.stotal=4182.10192;}
		else if(d.sname=='Marroc'){d.stotal=1849.1741;}
		else if(d.sname=='Egipte'){d.stotal=698.51602;}
		else if(d.sname=='Líbia'){d.stotal=48.0886;}
		else if(d.sname=='Sàhara Occidental'){d.stotal=1;}
		else if(d.sname=='Cap Verd'){d.stotal=26513.32457;}
		else if(d.sname=='Tanzània'){d.stotal=4911.32786;}
		else if(d.sname=='Senegal'){d.stotal=2117.77157;}
		else if(d.sname=='Mauritània'){d.stotal=1056.73462;}
		else if(d.sname=='Maurici'){d.stotal=585.72556;}
		else if(d.sname=='Ghana'){d.stotal=522.94302;}
		else if(d.sname=='Sud-àfrica'){d.stotal=275.29809;}
		else if(d.sname=='Nigèria'){d.stotal=272.07938;}
		else if(d.sname=='Madagascar'){d.stotal=216.40871;}
		else if(d.sname=='Rwanda'){d.stotal=133.28018;}
		else if(d.sname=='Costa d\'Ivori'){d.stotal=92.29494;}
		else if(d.sname=='Guinea Equatorial'){d.stotal=73.17928;}
		else if(d.sname=='Seychelles'){d.stotal=72.02399;}
		else if(d.sname=='Gabon'){d.stotal=63.95253;}
		else if(d.sname=='Etiòpia'){d.stotal=52.56472;}
		else if(d.sname=='Camerun'){d.stotal=50.57851;}
		else if(d.sname=='Eritrea'){d.stotal=21.41241;}
		else if(d.sname=='Kenya'){d.stotal=15.65138;}
		else if(d.sname=='Mali'){d.stotal=13.43497;}
		else if(d.sname=='Gàmbia'){d.stotal=12.945;}
		else if(d.sname=='Guinea'){d.stotal=11.87;}
		else if(d.sname=='Angola'){d.stotal=11.52142;}
		else if(d.sname=='Benín'){d.stotal=10.45;}
		else if(d.sname=='República Democràtica del Congo'){d.stotal=8.20176;}
		else if(d.sname=='Burkina Faso'){d.stotal=3.414;}
		else if(d.sname=='Namíbia'){d.stotal=1.435;}
		else if(d.sname=='Uganda'){d.stotal=1.3423;}
		else if(d.sname=='Níger'){d.stotal=0.92035;}
		else if(d.sname=='Djibouti'){d.stotal=0.44254;}
		else if(d.sname=='Moçambic'){d.stotal=0.23358;}
		else if(d.sname=='Zàmbia'){d.stotal=0.1963;}
		else if(d.sname=='Botswana'){d.stotal=0.125;}
		else if(d.sname=='Estats Units'){d.stotal=47050.18465;}
		else if(d.sname=='Canadà'){d.stotal=2892.85082;}
		else if(d.sname=='República Dominicana'){d.stotal=33935.86829;}
		else if(d.sname=='Mèxic'){d.stotal=30385.83869;}
		else if(d.sname=='Cuba'){d.stotal=16857.76825;}
		else if(d.sname=='Jamaica'){d.stotal=11105.23741;}
		else if(d.sname=='Granada'){d.stotal=2450.69343;}
		else if(d.sname=='Xile'){d.stotal=1910.75771;}
		else if(d.sname=='Panamà'){d.stotal=585.47265;}
		else if(d.sname=='Argentina'){d.stotal=581.12539;}
		else if(d.sname=='Perú'){d.stotal=468.97057;}
		else if(d.sname=='Brasil'){d.stotal=409.55462;}
		else if(d.sname=='Antigua i Barbuda'){d.stotal=397.93887;}
		else if(d.sname=='El Salvador'){d.stotal=293.541;}
		else if(d.sname=='Aruba'){d.stotal=270.91713;}
		else if(d.sname=='Colòmbia'){d.stotal=255.23092;}
		else if(d.sname=='Costa Rica'){d.stotal=181.61881;}
		else if(d.sname=='Equador'){d.stotal=154.16241;}
		else if(d.sname=='Paraguai'){d.stotal=144.98424;}
		else if(d.sname=='Uruguai'){d.stotal=98.39447;}
		else if(d.sname=='Guatemala'){d.stotal=69.15094;}
		else if(d.sname=='Veneçuela'){d.stotal=57.09312;}
		else if(d.sname=='Sant Martí'){d.stotal=55.80925;}
		else if(d.sname=='Bahames'){d.stotal=49.60715;}
		else if(d.sname=='Bolívia'){d.stotal=49.41014;}
		else if(d.sname=='Curaçao'){d.stotal=47.20853;}
		else if(d.sname=='Dominica'){d.stotal=35.52892;}
		else if(d.sname=='Hondures'){d.stotal=26.96882;}
		else if(d.sname=='Illes Verges Britàniques'){d.stotal=26.0352;}
		else if(d.sname=='Illes Turks i Caicos'){d.stotal=25.9441;}
		else if(d.sname=='Nicaragua'){d.stotal=18.60425;}
		else if(d.sname=='Saint Vincent i les Grenadines'){d.stotal=7.40025;}
		else if(d.sname=='Sant Bartomeu'){d.stotal=6.65207;}
		else if(d.sname=='Trinitat i Tobago'){d.stotal=3.11493;}
		else if(d.sname=='Bermudes'){d.stotal=2.67066;}
		else if(d.sname=='Barbados'){d.stotal=2.64905;}
		else if(d.sname=='Saint Christopher i Nevis'){d.stotal=2.088;}
		else if(d.sname=='Illes Caiman'){d.stotal=1.157;}
		else if(d.sname=='Illes Verges (EUA)'){d.stotal=0.9822;}
		else if(d.sname=='Haití'){d.stotal=0.2;}
		else if(d.sname=='Austràlia'){d.stotal=5743.95461;}
		else if(d.sname=='Illes Marshall'){d.stotal=1200;}
		else if(d.sname=='Nova Zelanda'){d.stotal=393.83649;}
		else if(d.sname=='Polinèsia Francesa'){d.stotal=17.66207;}
		else if(d.sname=='Illes Fiji'){d.stotal=2.26;}
		else if(d.sname=='Nova Caledònia i dependències'){d.stotal=0.86;}
		else if(d.sname=='Vanuatu'){d.stotal=0.39018;}
		else if(d.sname=='Illes Marianes Septentrionals'){d.stotal=0.075;}
		else if(d.sname=='Sense classificar'){d.stotal=375122.58051;}						
		";	
	}else if($any=='2023'){
		$paisos_cercle="if(d.sname=='Països Baixos'){d.stotal=279507.52198;}
		else if(d.sname=='Alemanya'){d.stotal=276204.60203;}
		else if(d.sname=='França'){d.stotal=263216.88878;}
		else if(d.sname=='Itàlia'){d.stotal=192844.3851;}
		else if(d.sname=='Portugal'){d.stotal=108341.50586;}
		else if(d.sname=='Bèlgica'){d.stotal=84778.52446;}
		else if(d.sname=='Grècia '){d.stotal=25919.83073;}
		else if(d.sname=='Croàcia'){d.stotal=10718.56544;}
		else if(d.sname=='Àustria'){d.stotal=7331.20824;}
		else if(d.sname=='Finlàndia'){d.stotal=5744.00083;}
		else if(d.sname=='Irlanda'){d.stotal=5736.32916;}
		else if(d.sname=='Malta'){d.stotal=2279.85547;}
		else if(d.sname=='Eslovàquia'){d.stotal=1287.46059;}
		else if(d.sname=='Lituània'){d.stotal=1274.96654;}
		else if(d.sname=='Estònia'){d.stotal=1267.18902;}
		else if(d.sname=='Eslovènia'){d.stotal=825.83537;}
		else if(d.sname=='Xipre'){d.stotal=805.90327;}
		else if(d.sname=='Luxemburg'){d.stotal=674.26861;}
		else if(d.sname=='Letònia'){d.stotal=250.0695;}
		else if(d.sname=='Polònia'){d.stotal=37975.78271;}
		else if(d.sname=='República Txeca'){d.stotal=20129.50684;}
		else if(d.sname=='Dinamarca'){d.stotal=17495.58711;}
		else if(d.sname=='Hongria'){d.stotal=14449.52054;}
		else if(d.sname=='Suècia'){d.stotal=8976.33971;}
		else if(d.sname=='Romania'){d.stotal=3385.8452;}
		else if(d.sname=='Bulgària'){d.stotal=1583.65944;}
		else if(d.sname=='Regne Unit'){d.stotal=53257.19582;}
		else if(d.sname=='Suïssa'){d.stotal=15819.03457;}
		else if(d.sname=='Turquia'){d.stotal=3693.42467;}
		else if(d.sname=='Andorra'){d.stotal=3544.21054;}
		else if(d.sname=='Gibraltar'){d.stotal=1658.9362;}
		else if(d.sname=='Montenegro'){d.stotal=987.36615;}
		else if(d.sname=='Noruega'){d.stotal=705.41637;}
		else if(d.sname=='Illes Fèroe'){d.stotal=328.29179;}
		else if(d.sname=='Sèrbia'){d.stotal=265.95322;}
		else if(d.sname=='Rússia'){d.stotal=247.24935;}
		else if(d.sname=='Armènia'){d.stotal=162.51525;}
		else if(d.sname=='Bòsnia i Hercegovina'){d.stotal=124.36074;}
		else if(d.sname=='Geòrgia'){d.stotal=123.59276;}
		else if(d.sname=='Islàndia'){d.stotal=101.05736;}
		else if(d.sname=='Ucraïna'){d.stotal=91.57764;}
		else if(d.sname=='San Marino'){d.stotal=86.79817;}
		else if(d.sname=='Moldàvia'){d.stotal=68.73188;}
		else if(d.sname=='Liechtenstein'){d.stotal=42.83113;}
		else if(d.sname=='Albània'){d.stotal=41.35258;}
		else if(d.sname=='Azerbaidjan'){d.stotal=31.2013;}
		else if(d.sname=='Bielorússia'){d.stotal=24.42442;}
		else if(d.sname=='Macedònia'){d.stotal=13.0201;}
		else if(d.sname=='Kosovo'){d.stotal=7.07396;}
		else if(d.sname=='Emirats Àrabs Units'){d.stotal=4342.37015;}
		else if(d.sname=='Israel'){d.stotal=2141.23084;}
		else if(d.sname=='Aràbia Saudita'){d.stotal=885.65293;}
		else if(d.sname=='Kuwait'){d.stotal=252.53884;}
		else if(d.sname=='Oman'){d.stotal=175.52416;}
		else if(d.sname=='Jordània'){d.stotal=125.87748;}
		else if(d.sname=='Qatar'){d.stotal=111.20768;}
		else if(d.sname=='Líban'){d.stotal=90.66299;}
		else if(d.sname=='Iran'){d.stotal=42.9104;}
		else if(d.sname=='Bahrain'){d.stotal=34.4002;}
		else if(d.sname=='Iraq'){d.stotal=3.10755;}
		else if(d.sname=='Kazakhstan'){d.stotal=414.23614;}
		else if(d.sname=='Índia'){d.stotal=326.54397;}
		else if(d.sname=='Kirguizistan'){d.stotal=40.24894;}
		else if(d.sname=='Sri Lanka'){d.stotal=23.89022;}
		else if(d.sname=='Bangladesh'){d.stotal=13.39654;}
		else if(d.sname=='Pakistan'){d.stotal=10.63032;}
		else if(d.sname=='Xina'){d.stotal=8597.86569;}
		else if(d.sname=='Hong Kong'){d.stotal=7773.77618;}
		else if(d.sname=='Japó'){d.stotal=5047.95312;}
		else if(d.sname=='Corea del Sud'){d.stotal=1895.84399;}
		else if(d.sname=='Taiwan'){d.stotal=579.06654;}
		else if(d.sname=='Macau'){d.stotal=202.55512;}
		else if(d.sname=='Mongòlia'){d.stotal=42.20692;}
		else if(d.sname=='Singapur'){d.stotal=2297.48774;}
		else if(d.sname=='Illes Maldives'){d.stotal=541.65563;}
		else if(d.sname=='Tailàndia'){d.stotal=391.92792;}
		else if(d.sname=='Vietnam'){d.stotal=211.782;}
		else if(d.sname=='Filipines'){d.stotal=151.52074;}
		else if(d.sname=='Malàisia'){d.stotal=125.578;}
		else if(d.sname=='Indonèsia'){d.stotal=1.22016;}
		else if(d.sname=='Brunei Darussalam'){d.stotal=0.1635;}
		else if(d.sname=='Marroc'){d.stotal=4358.98467;}
		else if(d.sname=='Algèria'){d.stotal=3895.88776;}
		else if(d.sname=='Tunísia'){d.stotal=1459.39074;}
		else if(d.sname=='Egipte'){d.stotal=166.98021;}
		else if(d.sname=='Líbia'){d.stotal=93.58783;}
		else if(d.sname=='Maurici'){d.stotal=15749.13298;}
		else if(d.sname=='Cap Verd'){d.stotal=7263.34836;}
		else if(d.sname=='Tanzània'){d.stotal=1434.64622;}
		else if(d.sname=='Sud-àfrica'){d.stotal=757.41883;}
		else if(d.sname=='Senegal'){d.stotal=530.61584;}
		else if(d.sname=='Mauritània'){d.stotal=360.1628;}
		else if(d.sname=='Ghana'){d.stotal=321.45562;}
		else if(d.sname=='Nigèria'){d.stotal=226.17787;}
		else if(d.sname=='Gabon'){d.stotal=73.83538;}
		else if(d.sname=='Gàmbia'){d.stotal=56.19202;}
		else if(d.sname=='Guinea Equatorial'){d.stotal=55.84119;}
		else if(d.sname=='Costa d\'Ivori'){d.stotal=55.44898;}
		else if(d.sname=='Guinea'){d.stotal=46.11853;}
		else if(d.sname=='Kenya'){d.stotal=41.38545;}
		else if(d.sname=='Mali'){d.stotal=29.11259;}
		else if(d.sname=='Camerun'){d.stotal=26.40284;}
		else if(d.sname=='Djibouti'){d.stotal=26.05924;}
		else if(d.sname=='Seychelles'){d.stotal=16.32031;}
		else if(d.sname=='Benín'){d.stotal=13.204;}
		else if(d.sname=='Madagascar'){d.stotal=11.43137;}
		else if(d.sname=='Burkina Faso'){d.stotal=9.75308;}
		else if(d.sname=='Congo'){d.stotal=1.63184;}
		else if(d.sname=='Togo'){d.stotal=1.6;}
		else if(d.sname=='Etiòpia'){d.stotal=1.11266;}
		else if(d.sname=='Angola'){d.stotal=0.53471;}
		else if(d.sname=='Botswana'){d.stotal=0.125;}
		else if(d.sname=='Estats Units'){d.stotal=22679.19447;}
		else if(d.sname=='Canadà'){d.stotal=2977.94747;}
		else if(d.sname=='República Dominicana'){d.stotal=48499.88704;}
		else if(d.sname=='Jamaica'){d.stotal=45204.20668;}
		else if(d.sname=='Mèxic'){d.stotal=26196.81356;}
		else if(d.sname=='Cuba'){d.stotal=12988.0413;}
		else if(d.sname=='Granada'){d.stotal=1837.16231;}
		else if(d.sname=='Aruba'){d.stotal=1561.77514;}
		else if(d.sname=='Xile'){d.stotal=1380.9604;}
		else if(d.sname=='Antigua i Barbuda'){d.stotal=816.51083;}
		else if(d.sname=='Argentina'){d.stotal=541.17157;}
		else if(d.sname=='Panamà'){d.stotal=534.17474;}
		else if(d.sname=='Perú'){d.stotal=442.42369;}
		else if(d.sname=='Brasil'){d.stotal=441.62173;}
		else if(d.sname=='Costa Rica'){d.stotal=387.57588;}
		else if(d.sname=='Colòmbia'){d.stotal=327.92692;}
		else if(d.sname=='Uruguai'){d.stotal=311.26443;}
		else if(d.sname=='Saint Vincent i les Grenadines'){d.stotal=238.41853;}
		else if(d.sname=='Guatemala'){d.stotal=208.94606;}
		else if(d.sname=='Paraguai'){d.stotal=207.97185;}
		else if(d.sname=='Barbados'){d.stotal=195.16867;}
		else if(d.sname=='El Salvador'){d.stotal=188.30078;}
		else if(d.sname=='Sint Maarten'){d.stotal=175.15133;}
		else if(d.sname=='Bolívia'){d.stotal=81.69374;}
		else if(d.sname=='Bahames'){d.stotal=74.12423;}
		else if(d.sname=='Saint Lucia'){d.stotal=68.10866;}
		else if(d.sname=='Dominica'){d.stotal=50.26687;}
		else if(d.sname=='Veneçuela'){d.stotal=36.7884;}
		else if(d.sname=='Equador'){d.stotal=32.6822;}
		else if(d.sname=='Hondures'){d.stotal=28.57739;}
		else if(d.sname=='Bermudes'){d.stotal=9.44965;}
		else if(d.sname=='Curaçao'){d.stotal=6.22568;}
		else if(d.sname=='Nicaragua'){d.stotal=5.35388;}
		else if(d.sname=='Belize'){d.stotal=4.888;}
		else if(d.sname=='Sant Bartomeu'){d.stotal=4.42136;}
		else if(d.sname=='Saint Christopher i Nevis'){d.stotal=1.59;}
		else if(d.sname=='Illes Verges (EUA)'){d.stotal=1.461;}
		else if(d.sname=='Illes Verges Britàniques'){d.stotal=0.5;}
		else if(d.sname=='Illes Caiman'){d.stotal=0.18334;}
		else if(d.sname=='Illes Turks i Caicos'){d.stotal=0.14837;}
		else if(d.sname=='Austràlia'){d.stotal=1581.95898;}
		else if(d.sname=='Nova Zelanda'){d.stotal=284.78856;}
		else if(d.sname=='Nova Caledònia i dependències'){d.stotal=49.96018;}
		else if(d.sname=='Polinèsia Francesa'){d.stotal=25.385;}
		else if(d.sname=='Illes Fiji'){d.stotal=0.2;}
		else if(d.sname=='Illes Marianes Septentrionals'){d.stotal=0.06903;}
		else if(d.sname=='Sense classificar'){d.stotal=570671.50925;}
		";
	}else if($any=='2024'){
		$paisos_cercle="if(d.sname=='Alemanya'){d.stotal=290738.19555;}
		else if(d.sname=='Països Baixos'){d.stotal=281653.79405;}
		else if(d.sname=='Itàlia'){d.stotal=220884.10457;}
		else if(d.sname=='França'){d.stotal=218755.15338;}
		else if(d.sname=='Bèlgica'){d.stotal=118453.92481;}
		else if(d.sname=='Portugal'){d.stotal=82208.5907099999;}
		else if(d.sname=='Grècia '){d.stotal=26719.67669;}
		else if(d.sname=='Àustria'){d.stotal=11964.88467;}
		else if(d.sname=='Croàcia'){d.stotal=10685.91546;}
		else if(d.sname=='Finlàndia'){d.stotal=6610.88393;}
		else if(d.sname=='Irlanda'){d.stotal=4128.40939;}
		else if(d.sname=='Malta'){d.stotal=1962.58576;}
		else if(d.sname=='Lituània'){d.stotal=1897.86365;}
		else if(d.sname=='Eslovàquia'){d.stotal=1495.50884;}
		else if(d.sname=='Xipre'){d.stotal=1003.32227;}
		else if(d.sname=='Estònia'){d.stotal=719.04058;}
		else if(d.sname=='Eslovènia'){d.stotal=485.44573;}
		else if(d.sname=='Luxemburg'){d.stotal=193.96884;}
		else if(d.sname=='Letònia'){d.stotal=174.94926;}
		else if(d.sname=='Polònia'){d.stotal=45825.92269;}
		else if(d.sname=='República Txeca'){d.stotal=28088.37857;}
		else if(d.sname=='Hongria'){d.stotal=18081.9487;}
		else if(d.sname=='Dinamarca'){d.stotal=16667.66372;}
		else if(d.sname=='Suècia'){d.stotal=11026.24247;}
		else if(d.sname=='Romania'){d.stotal=7148.01734;}
		else if(d.sname=='Bulgària'){d.stotal=1340.9484;}
		else if(d.sname=='Noruega'){d.stotal=245260.88383;}
		else if(d.sname=='Regne Unit'){d.stotal=43412.47671;}
		else if(d.sname=='Suïssa'){d.stotal=17940.81409;}
		else if(d.sname=='Gibraltar'){d.stotal=10814.57989;}
		else if(d.sname=='Turquia'){d.stotal=10566.56415;}
		else if(d.sname=='Andorra'){d.stotal=4666.72137;}
		else if(d.sname=='Albània'){d.stotal=519.42721;}
		else if(d.sname=='Sèrbia'){d.stotal=468.79962;}
		else if(d.sname=='Montenegro'){d.stotal=393.73432;}
		else if(d.sname=='Armènia'){d.stotal=348.95971;}
		else if(d.sname=='Geòrgia'){d.stotal=279.24673;}
		else if(d.sname=='Ucraïna'){d.stotal=241.44614;}
		else if(d.sname=='San Marino'){d.stotal=123.74114;}
		else if(d.sname=='Rússia'){d.stotal=104.95057;}
		else if(d.sname=='Illes Fèroe'){d.stotal=102.23167;}
		else if(d.sname=='Bòsnia i Hercegovina'){d.stotal=75.21187;}
		else if(d.sname=='Moldàvia'){d.stotal=57.19749;}
		else if(d.sname=='Islàndia'){d.stotal=41.71347;}
		else if(d.sname=='Macedònia'){d.stotal=37.1816;}
		else if(d.sname=='Bielorússia'){d.stotal=19.99169;}
		else if(d.sname=='Liechtenstein'){d.stotal=16.9;}
		else if(d.sname=='Kosovo'){d.stotal=9.8968;}
		else if(d.sname=='Azerbaidjan'){d.stotal=4.57353;}
		else if(d.sname=='Aràbia Saudita'){d.stotal=7974.78242;}
		else if(d.sname=='Emirats Àrabs Units'){d.stotal=5191.5224;}
		else if(d.sname=='Israel'){d.stotal=1816.38093;}
		else if(d.sname=='Kuwait'){d.stotal=361.28131;}
		else if(d.sname=='Oman'){d.stotal=174.63033;}
		else if(d.sname=='Bahrain'){d.stotal=33.62105;}
		else if(d.sname=='Líban'){d.stotal=32.33574;}
		else if(d.sname=='Qatar'){d.stotal=31.27794;}
		else if(d.sname=='Jordània'){d.stotal=23.5008;}
		else if(d.sname=='Iran'){d.stotal=6.07937;}
		else if(d.sname=='Índia'){d.stotal=588.43858;}
		else if(d.sname=='Kazakhstan'){d.stotal=569.44851;}
		else if(d.sname=='Sri Lanka'){d.stotal=78.37959;}
		else if(d.sname=='Turkmenistan'){d.stotal=60.95281;}
		else if(d.sname=='Kirguizistan'){d.stotal=56.5166;}
		else if(d.sname=='Uzbekistan'){d.stotal=30.62779;}
		else if(d.sname=='Pakistan'){d.stotal=0.68776;}
		else if(d.sname=='Xina'){d.stotal=9242.3858;}
		else if(d.sname=='Hong Kong'){d.stotal=5829.33903;}
		else if(d.sname=='Japó'){d.stotal=2494.30701;}
		else if(d.sname=='Corea del Sud'){d.stotal=1564.94029;}
		else if(d.sname=='Taiwan'){d.stotal=275.16056;}
		else if(d.sname=='Mongòlia'){d.stotal=58.01303;}
		else if(d.sname=='Macau'){d.stotal=3.25931;}
		else if(d.sname=='Singapur'){d.stotal=1400.36838;}
		else if(d.sname=='Illes Maldives'){d.stotal=745.01642;}
		else if(d.sname=='Vietnam'){d.stotal=463.67829;}
		else if(d.sname=='Tailàndia'){d.stotal=441.6196;}
		else if(d.sname=='Malàisia'){d.stotal=259.30656;}
		else if(d.sname=='Indonèsia'){d.stotal=241.1471;}
		else if(d.sname=='Filipines'){d.stotal=52.6211;}
		else if(d.sname=='Brunei Darussalam'){d.stotal=0.81175;}
		else if(d.sname=='Algèria'){d.stotal=10375.0646;}
		else if(d.sname=='Egipte'){d.stotal=2371.70084;}
		else if(d.sname=='Marroc'){d.stotal=2297.30549;}
		else if(d.sname=='Tunísia'){d.stotal=760.98385;}
		else if(d.sname=='Líbia'){d.stotal=37.59095;}
		else if(d.sname=='Tanzània'){d.stotal=10090.26254;}
		else if(d.sname=='Maurici'){d.stotal=7652.0616;}
		else if(d.sname=='Cap Verd'){d.stotal=5536.62348;}
		else if(d.sname=='Guinea Equatorial'){d.stotal=901.3486;}
		else if(d.sname=='Senegal'){d.stotal=817.90663;}
		else if(d.sname=='Mauritània'){d.stotal=794.99487;}
		else if(d.sname=='Ghana'){d.stotal=485.18541;}
		else if(d.sname=='Sud-àfrica'){d.stotal=257.55454;}
		else if(d.sname=='Nigèria'){d.stotal=178.98025;}
		else if(d.sname=='Etiòpia'){d.stotal=176.96609;}
		else if(d.sname=='Uganda'){d.stotal=150.72;}
		else if(d.sname=='Guinea'){d.stotal=100.0922;}
		else if(d.sname=='Congo'){d.stotal=67.6819;}
		else if(d.sname=='Costa d\'Ivori'){d.stotal=67.24944;}
		else if(d.sname=='Seychelles'){d.stotal=51.22014;}
		else if(d.sname=='Kenya'){d.stotal=40.33203;}
		else if(d.sname=='Gabon'){d.stotal=24.65442;}
		else if(d.sname=='Libèria'){d.stotal=16.44;}
		else if(d.sname=='Mali'){d.stotal=13.47382;}
		else if(d.sname=='Togo'){d.stotal=11.50513;}
		else if(d.sname=='Angola'){d.stotal=9.29931;}
		else if(d.sname=='Gàmbia'){d.stotal=6.888;}
		else if(d.sname=='Camerun'){d.stotal=5.345;}
		else if(d.sname=='Benín'){d.stotal=5.199;}
		else if(d.sname=='Burkina Faso'){d.stotal=1.49086;}
		else if(d.sname=='Madagascar'){d.stotal=0.73259;}
		else if(d.sname=='Namíbia'){d.stotal=0.649;}
		else if(d.sname=='Guinea Bissau'){d.stotal=0.18;}
		else if(d.sname=='Botswana'){d.stotal=0.12584;}
		else if(d.sname=='Moçambic'){d.stotal=0.12531;}
		else if(d.sname=='Estats Units'){d.stotal=21236.33753;}
		else if(d.sname=='Canadà'){d.stotal=1388.01066;}
		else if(d.sname=='Grenlàndia'){d.stotal=0.42;}
		else if(d.sname=='República Dominicana'){d.stotal=74744.14435;}
		else if(d.sname=='Mèxic'){d.stotal=44326.95186;}
		else if(d.sname=='Jamaica'){d.stotal=34649.26427;}
		else if(d.sname=='Cuba'){d.stotal=15246.18873;}
		else if(d.sname=='Aruba'){d.stotal=6253.43755;}
		else if(d.sname=='Costa Rica'){d.stotal=3573.35033;}
		else if(d.sname=='Brasil'){d.stotal=1825.60182;}
		else if(d.sname=='Xile'){d.stotal=1333.43336;}
		else if(d.sname=='Hondures'){d.stotal=841.73392;}
		else if(d.sname=='Barbados'){d.stotal=831.9879;}
		else if(d.sname=='Argentina'){d.stotal=798.97251;}
		else if(d.sname=='Guatemala'){d.stotal=750.9458;}
		else if(d.sname=='Colòmbia'){d.stotal=715.92011;}
		else if(d.sname=='Antigua i Barbuda'){d.stotal=307.6967;}
		else if(d.sname=='Perú'){d.stotal=273.35902;}
		else if(d.sname=='Saint Lucia'){d.stotal=266.14841;}
		else if(d.sname=='Paraguai'){d.stotal=221.75649;}
		else if(d.sname=='Panamà'){d.stotal=211.80109;}
		else if(d.sname=='Saint Vincent i les Grenadines'){d.stotal=203.73456;}
		else if(d.sname=='El Salvador'){d.stotal=176.3803;}
		else if(d.sname=='Equador'){d.stotal=154.74657;}
		else if(d.sname=='Uruguai'){d.stotal=103.6498;}
		else if(d.sname=='Sint Maarten'){d.stotal=85.63942;}
		else if(d.sname=='Granada'){d.stotal=83.70978;}
		else if(d.sname=='Illes Verges (EUA)'){d.stotal=74.27183;}
		else if(d.sname=='Veneçuela'){d.stotal=59.91755;}
		else if(d.sname=='Bahames'){d.stotal=32.23035;}
		else if(d.sname=='Bolívia'){d.stotal=30.95777;}
		else if(d.sname=='Illes Caiman'){d.stotal=15.68875;}
		else if(d.sname=='Curaçao'){d.stotal=10.16413;}
		else if(d.sname=='Bermudes'){d.stotal=2.91036;}
		else if(d.sname=='Sant Bartomeu'){d.stotal=2.39301;}
		else if(d.sname=='Illes Verges Britàniques'){d.stotal=0.15;}
		else if(d.sname=='Austràlia'){d.stotal=3403.08528;}
		else if(d.sname=='Nova Zelanda'){d.stotal=2236.24689;}
		else if(d.sname=='Illes Fiji'){d.stotal=15.10902;}
		else if(d.sname=='Nova Caledònia i dependències'){d.stotal=2.65306;}
		else if(d.sname=='Sense classificar'){d.stotal=474192.08256;}
		";
	}

		
?>
    <style>
	
	body{
		font-family: Inter,Arial,sans-serif;
	  font-size:14px;
	  
	  }
	  
	  a {
	  color:#fff;
	  text-decoration:none;
	  }
	  
	  a:hover{
	  text-decoration:underline;
	  
	  }
	
	  .selector {
		position:absolute;
		right:-10px; 
		float:right; 
		margin-top:0px; 
		border:1px solid #999; 
		margin-right:10px; 
		width:300px; 
		height:auto;
		top:140px;
		z-index:1000
	  }
	  .selector_any {
		position:absolute;
		right:-10px; 
		float:right; 
		margin-top:0px; 
		border:1px solid #999; 
		border-radius:10px;
		margin-right:10px; 
		width:280px; 
		height:30px;
		top:70px;
		z-index:1000;
		padding:10px;
	  }
	  .selector2 {
		position:absolute;
		left:0px; 
		float:left; 
		margin-top:0px; 
		
		width:98%; 
		height:80px;
		top:0px;
		z-index:1000
	  }
      #tooltip {
        color: #444444;
        opacity: .9;
        background: #ffffff;
        padding: 5px;
        border: 1px solid #999;
        position: absolute;
        z-index: 10;
        visibility: hidden;
        white-space: nowrap;
        pointer-events: none;
		font-family: Inter,Arial,sans-serif;
		font-weight:normal;
      }
      #circle circle {
        fill: none;
        pointer-events: all;
      }
      path.group {
        fill-opacity: .8;
      }
      path.chord {
        fill-opacity: .8;
        stroke: #ffa101;
        stroke-width: .25px;
      }
      #circle:hover path.fade {
        display: none;
      }
		
			

/***ESTILS SELECTOR D'ANYS ***/

input[type=range] {
  width: 100%;
  margin: 3.3px 0;
  background-color: transparent;
  -webkit-appearance: none;
}
input[type=range]:focus {
  outline: none;
}
input[type=range]::-webkit-slider-runnable-track {
  background: #ccc;
  border: 0.2px solid #ccc;
  border-radius: 25px;
  width: 100%;
  height: 8.4px;
  cursor: pointer;
}
input[type=range]::-webkit-slider-thumb {
  margin-top: -3.5px;
  width: 16px;
  height: 15px;
  background: #ffa101;
  border: 1px solid #ffa101;
  border-radius: 25px;
  cursor: pointer;
  -webkit-appearance: none;
}
input[type=range]:focus::-webkit-slider-runnable-track {
  background: #ff750f;
}
input[type=range]::-moz-range-track {
  background: #ccc;
  border: 0.2px solid #ccc;
  border-radius: 25px;
  width: 100%;
  height: 8.4px;
  cursor: pointer;
}
input[type=range]::-moz-range-thumb {
  width: 16px;
  height: 15px;
  background: #ffa101;
  border: 1px solid #ffa101;
  border-radius: 25px;
  cursor: pointer;
}
input[type=range]::-ms-track {
  background: transparent;
  border-color: transparent;
  border-width: 3.3px 0;
  color: transparent;
  width: 100%;
  height: 8.4px;
  cursor: pointer;
}
input[type=range]::-ms-fill-lower {
  background: #f06600;
  border: 0.2px solid #ccc;
  border-radius: 2.6px;
}
input[type=range]::-ms-fill-upper {
  background: #ccc;
  border: 0.2px solid #ccc;
  border-radius: 2.6px;
}
input[type=range]::-ms-thumb {
  width: 16px;
  height: 15px;
  background: #ffa101;
  border: 1px solid #ffa101;
  border-radius: 25px;
  cursor: pointer;
  margin-top: 0px;
  /*Needed to keep the Edge thumb centred*/
}
input[type=range]:focus::-ms-fill-lower {
  background: #ccc;
}
input[type=range]:focus::-ms-fill-upper {
  background: #ccc;
}

table{
	border-spacing:0px;
}


#taula_contingut tbody > tr:last-child > td {
  border-bottom: 0px solid #fff !important;
}
/*TODO: Use one of the selectors from https://stackoverflow.com/a/20541859/7077589 and figure out
how to remove the virtical space around the range input in IE*/
@supports (-ms-ime-align:auto) {
  /* Pre-Chromium Edge only styles, selector taken from hhttps://stackoverflow.com/a/32202953/7077589 */
  input[type=range] {
    margin: 0;
    /*Edge starts the margin from the thumb, not the track as other browsers do*/
  }
}
			
			
/*** FI ESTILS SELECTOR D'ANYS ***/
    </style>
	<link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" />
  <!--  <script type="text/javascript">
    var _gaq = _gaq || [];
    _gaq.push(['_setAccount', 'UA-45101494-1']);
    _gaq.push(['_setDomainName', 'delimited.io']);
    _gaq.push(['_trackPageview']);
    (function() {
        var ga = document.createElement('script'); ga.type = 'text/javascript'; ga.async = true;
        ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') + '.google-analytics.com/ga.js';
        var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(ga, s);
    })();
    </script>-->
  </head>
  <body>
  <?php
if($any=='2013'){ 
	$csv_totals = array_map('str_getcsv', file('csv_ca/total.csv'));
	$csv_arees = array_map('str_getcsv', file('csv_ca/Areas_sql_CA.csv'));
	  
	if($sector==0){
		$csv = array_map('str_getcsv', file('csv/total.csv'));
	}else if($sector==1){
		$csv = array_map('str_getcsv', file('csv_ca/S1.csv'));
	}else if($sector==2){
		$csv = array_map('str_getcsv', file('csv_ca/S2.csv'));
	}else if($sector==3){
		$csv = array_map('str_getcsv', file('csv_ca/S3.csv'));
	}else if($sector==4){
		$csv = array_map('str_getcsv', file('csv_ca/S4.csv'));
	}else if($sector==5){
		$csv = array_map('str_getcsv', file('csv_ca/S5.csv'));
	}else if($sector==6){
		$csv = array_map('str_getcsv', file('csv_ca/S6.csv'));
	}else if($sector==7){
		$csv = array_map('str_getcsv', file('csv_ca/S7.csv'));
	}else if($sector==8){
		$csv = array_map('str_getcsv', file('csv_ca/S8.csv'));
	}else if($sector==9){
		$csv = array_map('str_getcsv', file('csv_ca/S9.csv'));
	}else if($sector==10){
		$csv = array_map('str_getcsv', file('csv_ca/S10.csv'));
	}else if($sector==11){
		$csv = array_map('str_getcsv', file('csv_ca/S11.csv'));
	}else if($sector==12){
		$csv = array_map('str_getcsv', file('csv_ca/S12.csv'));
	}else if($sector==13){
		$csv = array_map('str_getcsv', file('csv_ca/S13.csv'));
	}else if($sector==14){
		$csv = array_map('str_getcsv', file('csv_ca/S14.csv'));
	}else if($sector==15){
		$csv = array_map('str_getcsv', file('csv_ca/S15.csv'));
	}else if($sector==16){
		$csv = array_map('str_getcsv', file('csv_ca/S16.csv'));
	}else if($sector==17){
		$csv = array_map('str_getcsv', file('csv_ca/S17.csv'));
	}else if($sector==18){
		$csv = array_map('str_getcsv', file('csv_ca/S18.csv'));
	}else if($sector==19){
		$csv = array_map('str_getcsv', file('csv_ca/S19.csv'));
	}else if($sector==20){
		$csv = array_map('str_getcsv', file('csv_ca/S20.csv'));
	}
}else{ 
	$any1=$any;
	if ($any==2015 || $any==2017 || $any == 2018 || $any == 2019 || $any == 2020 || $any == 2021|| $any == 2022 || $any == 2023) $any1=$any.'_def';
	$csv_totals = array_map('str_getcsv', file('csv_ca/'.$any1.'/total.csv'));
	$csv_arees = array_map('str_getcsv', file('csv_ca/'.$any1.'/Areas_sql_CA.csv'));
	  
	if($sector==0){
		$csv = array_map('str_getcsv', file('csv_ca/'.$any1.'/total.csv'));
	}else if($sector==1){
		$csv = array_map('str_getcsv', file('csv_ca/'.$any1.'/S1.csv'));
	}else if($sector==2){
		$csv = array_map('str_getcsv', file('csv_ca/'.$any1.'/S2.csv'));
	}else if($sector==3){
		$csv = array_map('str_getcsv', file('csv_ca/'.$any1.'/S3.csv'));
	}else if($sector==4){
		$csv = array_map('str_getcsv', file('csv_ca/'.$any1.'/S4.csv'));
	}else if($sector==5){
		$csv = array_map('str_getcsv', file('csv_ca/'.$any1.'/S5.csv'));
	}else if($sector==6){
		$csv = array_map('str_getcsv', file('csv_ca/'.$any1.'/S6.csv'));
	}else if($sector==7){
		$csv = array_map('str_getcsv', file('csv_ca/'.$any1.'/S7.csv'));
	}else if($sector==8){
		$csv = array_map('str_getcsv', file('csv_ca/'.$any1.'/S8.csv'));
	}else if($sector==9){
		$csv = array_map('str_getcsv', file('csv_ca/'.$any1.'/S9.csv'));
	}else if($sector==10){
		$csv = array_map('str_getcsv', file('csv_ca/'.$any1.'/S10.csv'));
	}else if($sector==11){
		$csv = array_map('str_getcsv', file('csv_ca/'.$any1.'/S11.csv'));
	}else if($sector==12){
		$csv = array_map('str_getcsv', file('csv_ca/'.$any1.'/S12.csv'));
	}else if($sector==13){
		$csv = array_map('str_getcsv', file('csv_ca/'.$any1.'/S13.csv'));
	}else if($sector==14){
		$csv = array_map('str_getcsv', file('csv_ca/'.$any1.'/S14.csv'));
	}else if($sector==15){
		$csv = array_map('str_getcsv', file('csv_ca/'.$any1.'/S15.csv'));
	}else if($sector==16){
		$csv = array_map('str_getcsv', file('csv_ca/'.$any1.'/S16.csv'));
	}else if($sector==17){
		$csv = array_map('str_getcsv', file('csv_ca/'.$any1.'/S17.csv'));
	}else if($sector==18){
		$csv = array_map('str_getcsv', file('csv_ca/'.$any1.'/S18.csv'));
	}else if($sector==19){
		$csv = array_map('str_getcsv', file('csv_ca/'.$any1.'/S19.csv'));
	}else if($sector==20){
		$csv = array_map('str_getcsv', file('csv_ca/'.$any1.'/S20.csv'));
	}
}

$cont1=0;
$cont=0;
$colors= "'#000000',";
/*$rango;

for ($i=1;$i<count($csv);$i++){
if($csv[$i][3]!=$csv[($i-1)][3]){
		if($csv[($i-1)][3]=='1'){
			$rango.= "'#ff8a45',";
		}else if($csv[($i-1)][3]=='2'){
			$rango.= "'#e66000',";
		}else if($csv[($i-1)][3]=='3'){
			$rango.= "'#ffd6a1',";
		}else if($csv[($i-1)][3]=='4'){
			$rango.= "'#d45500',";
		}else if($csv[($i-1)][3]=='5'){
			$rango.= "'#ffa61a',";
		}else if($csv[($i-1)][3]=='6'){
			$rango.= "'#ffa101',";
		}else if($csv[($i-1)][3]=='7'){
			$rango.= "'#f2c279',";
		}else if($csv[($i-1)][3]=='8'){
			$rango.= "'#222222',";
		}else if($csv[($i-1)][3]=='9'){
			$rango.= "'#ff690a',";
		}else if($csv[($i-1)][3]=='10'){
			$rango.= "'#e37b00',";
		}else if($csv[($i-1)][3]=='11'){
			$rango.= "'#cccccc',";
		}else if($csv[($i-1)][3]=='12'){
			$rango.= "'#666666',";
		}else if($csv[($i-1)][3]=='13'){
			$rango.= "'#444444,'";
		}else if($csv[($i-1)][3]=='14'){
			$rango.= "'#222222',";
		}else if($csv[($i-1)][3]=='15'){
			$rango.= "'#ff8a45',";
		}
		$cont1++;
}
}

echo substr($rango,0,-1).' - '.($cont1-1);*/
//echo "'#ff5200','#ff8a45','#e66000','#eb6300','#d45500','#ffa61a','#ffa101','#f2c279','#222222','#ff690a','#e37b00','#cccccc','#666666','#444444','#ffcf66','#fc7c00','#ffba3d','#a63a00','#ff8500','#ffd6a1'";

for ($i=0;$i<count($csv);$i++){
	if($csv[$i][3]!='0'){
		if($csv[$i][3]=='1'){
			$colors.= "'#ff5200',";
		}else if($csv[$i][3]=='2'){
			$colors.= "'#ff8a45',";
		}else if($csv[$i][3]=='3'){
			$colors.= "'#ffd800',";
		}else if($csv[$i][3]=='4'){
			$colors.= "'#ffa101',";
		}else if($csv[$i][3]=='5'){
			$colors.= "'#a25e1b',";
		}else if($csv[$i][3]=='6'){
			$colors.= "'#ffa61a',";
		}else if($csv[$i][3]=='7'){
			$colors.= "'#feaa78',";
		}else if($csv[$i][3]=='8'){
			$colors.= "'#f2c279',";
		}else if($csv[$i][3]=='9'){
			$colors.= "'#222222',";
		}else if($csv[$i][3]=='10'){
			$colors.= "'#ff690a',";
		}else if($csv[$i][3]=='11'){
			$colors.= "'#e37b00',";
		}else if($csv[$i][3]=='12'){
			$colors.= "'#cccccc',";
		}else if($csv[$i][3]=='13'){
			$colors.= "'#666666,'";
		}else if($csv[$i][3]=='14'){
			$colors.= "'#fc7c00',";
		}else if($csv[$i][3]=='15'){
			$colors.= "'#ffcf66',";
		}
		$cont++;
	}
	
}
$totals=array();
$paisos=array();
for ($i=1;$i<count($csv);$i++){
	if($csv_totals[$i][2]!='0'){
		$totals[$i]=$csv_totals[$i][2];
		$paisos[$i]=$csv_totals[$i][1];
		//echo $paisos[$i].', ';
	}
}
$arees=array();
$per_arees=array();

for ($i=1;$i<count($csv_arees);$i++){
	
		$arees[$i]=$csv_arees[$i][1];
		$per_arees[$i]=$csv_arees[$i][($sector+2)];
		
		//echo $arees[$i].', ';
	
}
//echo '<br>'.substr($colors,0,-1).' - '.($cont-1);

?>
    <div id="charts"></div>
    <div id="tooltip"></div>
    <!--<script src="http://projects.delimited.io/experiments/chord-diagrams/lib/d3.js"></script>
    <script src="http://projects.delimited.io/experiments/chord-diagrams/lib/underscore.js"></script>
    <script src="http://projects.delimited.io/experiments/chord-diagrams/js/mapper.js"></script>-->
	<script src="lib/d3.js"></script>
    <script src="lib/underscore.js"></script>
    <script src="js/mapper.js"></script>
    <script>
      //*******************************************************************
      //  CREATE MATRIX AND MAP
      //*******************************************************************
	
		<?php
if($any=='2013'){
		if($sector==0){
			echo "d3.csv('csv/total.csv', function (error, data) {";
		}else if($sector==1){
			echo "d3.csv('csv_ca/S1.csv', function (error, data) {";
		}else if($sector==2){
			echo "d3.csv('csv_ca/S2.csv', function (error, data) {";
		}else if($sector==3){
			echo "d3.csv('csv_ca/S3.csv', function (error, data) {";
		}else if($sector==4){
			echo "d3.csv('csv_ca/S4.csv', function (error, data) {";
		}else if($sector==5){
			echo "d3.csv('csv_ca/S5.csv', function (error, data) {";
		}else if($sector==6){
			echo "d3.csv('csv_ca/S6.csv', function (error, data) {";
		}else if($sector==7){
			echo "d3.csv('csv_ca/S7.csv', function (error, data) {";
		}else if($sector==8){
			echo "d3.csv('csv_ca/S8.csv', function (error, data) {";
		}else if($sector==9){
			echo "d3.csv('csv_ca/S9.csv', function (error, data) {";
		}else if($sector==10){
			echo "d3.csv('csv_ca/S10.csv', function (error, data) {";
		}else if($sector==11){
			echo "d3.csv('csv_ca/S11.csv', function (error, data) {";
		}else if($sector==12){
			echo "d3.csv('csv_ca/S12.csv', function (error, data) {";
		}else if($sector==13){
			echo "d3.csv('csv_ca/S13.csv', function (error, data) {";
		}else if($sector==14){
			echo "d3.csv('csv_ca/S14.csv', function (error, data) {";
		}else if($sector==15){
			echo "d3.csv('csv_ca/S15.csv', function (error, data) {";
		}else if($sector==16){
			echo "d3.csv('csv_ca/S16.csv', function (error, data) {";
		}else if($sector==17){
			echo "d3.csv('csv_ca/S17.csv', function (error, data) {";
		}else if($sector==18){
			echo "d3.csv('csv_ca/S18.csv', function (error, data) {";
		}else if($sector==19){
			echo "d3.csv('csv_ca/S19.csv', function (error, data) {";
		}else if($sector==20){
			echo "d3.csv('csv_ca/S20.csv', function (error, data) {";
		}
}else{
		$any1=$any;
		if ($any==2015 || $any==2017 || $any == 2018 || $any == 2019 || $any == 2020 || $any == 2021 || $any == 2022 || $any == 2023) $any1=$any.'_def';
		$csv_totals = array_map('str_getcsv', file('csv_ca/'.$any1.'/total.csv'));
		$csv_arees = array_map('str_getcsv', file('csv_ca/'.$any1.'/Areas_sql_CA.csv'));
		if($sector==0){
			echo "d3.csv('csv_ca/".$any1."/total.csv', function (error, data) {";
		}else if($sector==1){
			echo "d3.csv('csv_ca/".$any1."/S1.csv', function (error, data) {";
		}else if($sector==2){
			echo "d3.csv('csv_ca/".$any1."/S2.csv', function (error, data) {";
		}else if($sector==3){
			echo "d3.csv('csv_ca/".$any1."/S3.csv', function (error, data) {";
		}else if($sector==4){
			echo "d3.csv('csv_ca/".$any1."/S4.csv', function (error, data) {";
		}else if($sector==5){
			echo "d3.csv('csv_ca/".$any1."/S5.csv', function (error, data) {";
		}else if($sector==6){
			echo "d3.csv('csv_ca/".$any1."/S6.csv', function (error, data) {";
		}else if($sector==7){
			echo "d3.csv('csv_ca/".$any1."/S7.csv', function (error, data) {";
		}else if($sector==8){
			echo "d3.csv('csv_ca/".$any1."/S8.csv', function (error, data) {";
		}else if($sector==9){
			echo "d3.csv('csv_ca/".$any1."/S9.csv', function (error, data) {";
		}else if($sector==10){
			echo "d3.csv('csv_ca/".$any1."/S10.csv', function (error, data) {";
		}else if($sector==11){
			echo "d3.csv('csv_ca/".$any1."/S11.csv', function (error, data) {";
		}else if($sector==12){
			echo "d3.csv('csv_ca/".$any1."/S12.csv', function (error, data) {";
		}else if($sector==13){
			echo "d3.csv('csv_ca/".$any1."/S13.csv', function (error, data) {";
		}else if($sector==14){
			echo "d3.csv('csv_ca/".$any1."/S14.csv', function (error, data) {";
		}else if($sector==15){
			echo "d3.csv('csv_ca/".$any1."/S15.csv', function (error, data) {";
		}else if($sector==16){
			echo "d3.csv('csv_ca/".$any1."/S16.csv', function (error, data) {";
		}else if($sector==17){
			echo "d3.csv('csv_ca/".$any1."/S17.csv', function (error, data) {";
		}else if($sector==18){
			echo "d3.csv('csv_ca/".$any1."/S18.csv', function (error, data) {";
		}else if($sector==19){
			echo "d3.csv('csv_ca/".$any1."/S19.csv', function (error, data) {";
		}else if($sector==20){
			echo "d3.csv('csv_ca/".$any1."/S20.csv', function (error, data) {";
		}
}
		?>
      
        var mpr = chordMpr(data);
        _.each(data, function (d) {
          mpr.addToMap(d.debtor, d.risk)
        });
        // DIAGRAM #1
        mpr.setFilter(function (row, a, b) {
            return (row.creditor === a.name && row.debtor === b.name)
          })
          .setAccessor(function (recs, a, b) {
            if (!recs[0]) return 0;
            return {risk: recs[0].risk, amount: recs[0].amount, valueOf: value};
          });
        drawChords(mpr.getMatrix(), mpr.getMap(), 0);
        // DIAGRAM #2 - just switch out the filter and re-run
        /*mpr.setFilter(function (row, a, b) {
            return (row.debtor === a.name && row.creditor === b.name)
          })
        drawChords(mpr.getMatrix(), mpr.getMap(), 1);*/
        function value() { return +this.amount; }
      });
	 
      //*******************************************************************
      //  DRAW THE CHORD DIAGRAM
      //*******************************************************************
      function drawChords (matrix, mmap, owes) {
	  	var color_arc;
        var w = screen.width, h = 1000, r1 = h / 2.8, r0 = r1 - 100;
        var fill = d3.scale.ordinal()
            .domain(d3.range('13'))
            .range(['#000000','#ff5200','#ff8a45','#ffd800','#ffa101','#a25e1b','#ffa61a','#feaa78','#f2c279','#222222','#ff690a','#e37b00','#cccccc','#666666','#fc7c00','#ffcf66','#444444','#ffba3d','#a63a00','#ff8500','#ffd6a1']);
		var fill2 = d3.scale.ordinal()
            .domain(d3.range(<?php echo $cont; ?>))
            .range([<?php echo substr($colors,0,-1) ?>]);
			
        var chord = d3.layout.chord()
            .padding(.02)
            .sortSubgroups(d3.descending)
            .sortChords(d3.descending);
        var arc = d3.svg.arc()
            .innerRadius(r0)
            .outerRadius(r0 + 20);
        var svg = d3.select("#charts").append("svg:svg")
            .attr("width", w)
            .attr("height", h)
          .append("svg:g")
            .attr("id", "circle")
            .attr("transform", "translate(" + w / 4.3 + "," + h / 1.8 + ")");
            svg.append("circle")
                .attr("r", r0 + 20);
        var rdr = chordRdr(matrix, mmap);
        chord.matrix(matrix);
        var g = svg.selectAll("g.group")
            .data(chord.groups())
          .enter().append("svg:g")
            .attr("class", "group")
            .on("mouseover", mouseover)
            .on("mouseout", function (d) { d3.select("#tooltip").style("visibility", "hidden") });
			
			
        g.append("svg:path")
           
			.style("stroke", function(d) { return fill2(d.index); })
			.style("fill", function(d) { return fill2(d.index); })
            //.style("fill", "#444")
            .attr("d", arc);
		//	alert(d3.rgb(fill(+rdr(d).gdata.risk)));
        g.append("svg:text")
            .each(function(d) { d.angle = (d.startAngle + d.endAngle) / 2; })
            .attr("dy", ".35em")
            .style("font-family", "Inter,Arial,sans-serif;")
            .style("font-size", "9px")
			.style("color", function(d) { return d3.rgb(fill(+rdr(d).gdata.risk)); })
            .attr("text-anchor", function(d) { return d.angle > Math.PI ? "end" : null; })
            .attr("transform", function(d) {
              return "rotate(" + (d.angle * 180 / Math.PI - 90) + ")"
                  + "translate(" + (r0 + 26) + ")"
                  + (d.angle > Math.PI ? "rotate(180)" : "");
            })
            .text(function(d) {var nom_pais; if(rdr(d).gname=='Balears' || rdr(d).gname=='Illes Balears' || rdr(d).gname=='Illes balears'){nom_pais='BALEARS';}else{nom_pais=rdr(d).gname;} return nom_pais; });
          var chordPaths = svg.selectAll("path.chord")
                .data(chord.chords())
              .enter().append("svg:path")
                .attr("class", "chord")
                .style("stroke", function(d) { return d3.rgb(fill(+rdr(d).sdata.risk)); })
                .style("fill", function(d) {  return fill(+rdr(d).sdata.risk); })
                .attr("d", d3.svg.chord().radius(r0))
                .on("mouseover", function (d) {
                  d3.select("#tooltip")
                    .style("visibility", "visible")
                    .html(chordTip(rdr(d)))
                    .style("top", function () { return 500+"px"})
                    .style("left", function () { return 280+"px";})
                })
                .on("mouseout", function (d) { d3.select("#tooltip").style("visibility", "hidden") });
          function chordTip (d) {
		  	
            var p = d3.format(".2%"), q = d3.format(",.2f");
			
			<?php echo $paisos_cercle; ?>
			
            return "<?php if($sector==0){
			  echo '<table style=\'width:300px !important;\'><tr><td colspan=\'2\' style=\' padding:5px; color:#444; font-weight:bold; font-size:16px;\'><center>"+d.sname+"</center></td></tr><tr><td style=\'text-align:left;padding:5px;border-bottom:1px solid #444\'><span style=\'color:#ffa101; font-weight:bold;\'>Valor</span></td><td style=\'text-align:right; padding:5px; border-bottom:1px solid #444\'> "
              //+ (owes ? d.sname : d.tname)  + " owes "+ (owes ? d.tname : d.sname) + " "
              + q(d.svalue).split(".").toString().replace(/,(?=[^,]*,)/, ".") + " milers d\'€</td></tr><tr><td style=\'padding:5px;\'><span style=\'color:#ffa101; font-weight:bold;\'>% Total exportacions</span></td><td style=\'text-align:right; padding:5px;\'>"
              + p(d.svalue/d.mtotal).replace(\'.\',\',\') + "</td></tr></table>';
			  }else{
			  echo '<table><tr><td colspan=\'2\'><div style=\'display:inline; height:100%; margin-top:0px; vertical-align:middle;\'><div style=\'float:left; vertical-align:middle;\'><img src=\'icones/'.($sector-1).'.png\'  style=\' width:30px; vertical-align:middle; padding-right:10px;\'></div><p style=\'color:#444; font-weight:bold; padding:10px; margin-bottom:5px; float:right; width:220px; margin-top:0px;\'>"+d.sname+"</p></div></td></tr><tr><td style=\'text-align:left;padding:5px;border-bottom:1px solid #444\'><span style=\'color:#ffa101; font-weight:bold;\'>Valor</span></td><td style=\'text-align:right; padding:5px; border-bottom:1px solid #444\'> "
              //+ (owes ? d.sname : d.tname)  + " owes "+ (owes ? d.tname : d.sname) + " "
              + q(d.svalue).split(".").toString().replace(/,(?=[^,]*,)/, ".") + " milers d\'€</td></tr><tr><td style=\'text-align:left;padding:5px;border-bottom:1px solid #444; color:#ffa101; font-weight:bold;\'>% Total mercat</td><td style=\'text-align:left;padding:5px;border-bottom:1px solid #444; text-align:right\'>"+ p(d.svalue/d.stotal).replace(\'.\',\',\') +"</td></tr><tr><td style=\'padding:5px;\'><span style=\'color:#ffa101; font-weight:bold;\'>% Total categoria</span></td><td style=\'text-align:right; padding:5px;\'>"
              //+ p(d.svalue/d.stotal) + " of " + d.sname + "\'s Total (" + q(d.stotal) + "B)<br/>"
              + p(d.svalue/d.mtotal).replace(\'.\',\',\') + "</td></tr></table>';
			  } ?>"
			  //+ p(d.svalue/d.mtotal) + " of Matrix Total (" + q(d.mtotal) + "B)<br/></table>"
          }
		  
		  function groupTip (d) {
            var p = d3.format(".2%"), q = d3.format(",.2f");
			<?php echo str_replace('sname','gname',$paisos_cercle); ?>
			
            return "<?php if($sector==0){
					echo '<table style=\'width:300px !important;\'><tr><td colspan=\'2\' style=\' padding:5px; color:#444; font-weight:bold; font-size:16px;\'><center>"+d.gname+"</center></td></tr><tr><td style=\'text-align:left;padding:5px;border-bottom:1px solid #444\'><span style=\'color:#ffa101; font-weight:bold;\'>Valor</span></td><td style=\'text-align:right; padding:5px; border-bottom:1px solid #444\'> "
				  //+ (owes ? d.sname : d.tname)  + " owes "+ (owes ? d.tname : d.sname) + " "
				  + q(d.gvalue).split(".").toString().replace(/,(?=[^,]*,)/, ".") + " milers d\'€</td></tr><tr><td style=\'padding:5px;\'><span style=\'color:#ffa101; font-weight:bold;\'>% Total exportacions</span></td><td style=\'text-align:right; padding:5px;\'>"
				  //+ p(d.svalue/d.stotal) + " of " + d.sname + "\'s Total (" + q(d.stotal) + "B)<br/>"
				  + (p(d.gvalue/d.mtotal).replace(\'.\',\',\')== "0,00%" ? "<0,01%" : p(d.gvalue/d.mtotal).replace(\'.\',\',\')) + "</td></tr></table>';}
			  else{
			  echo '<table><tr><td colspan=\'2\' style=\'padding-top:-10px;\'><div style=\'display:inline; height:100%; margin-top:-10px; vertical-align:middle;\'><div style=\'float:left; vertical-align:middle;\'><img src=\'icones/'.($sector-1).'.png\'  style=\' width:30px; vertical-align:middle; padding-right:10px;\'></div><p style=\'color:#ffffff; margin-top:0px; color:#444; font-weight:bold; padding:10px; margin-bottom:5px; float:right; width:220px;\'>"+d.gname+"</p></div></td></td></tr><tr><td style=\'text-align:left;padding:5px;border-bottom:1px solid #444\'><span style=\'color:#ffa101; font-weight:bold;\'>Valor</span></td><td style=\'text-align:right; padding:5px; border-bottom:1px solid #444\'> "
              + q(d.gvalue).split(".").toString().replace(/,(?=[^,]*,)/, ".") + " milers d\'€</td></tr><tr><td style=\'text-align:left;padding:5px;border-bottom:1px solid #444; color:#ffa101; font-weight:bold;\'>% Total mercat</td><td style=\'text-align:left;padding:5px;border-bottom:1px solid #444; text-align:right\'>"+ (p(d.gvalue/d.stotal).replace(\'.\',\',\')=="0,00%" ? "<0,01%" : p(d.gvalue/d.stotal).replace(\'.\',\',\')) +"</td></tr><tr><td style=\'padding:5px;\'><span style=\'color:#ffa101; font-weight:bold;\'>% Total categoria</span></td><td style=\'text-align:right; padding:5px;\'>"
              + (p(d.gvalue/d.mtotal).replace(\'.\',\',\')== "0,00%" ? "<0,01%" : p(d.gvalue/d.mtotal).replace(\'.\',\',\')) + "</td></tr></table>';
			  } ?>"
			  //+ p(d.svalue/d.mtotal) + " of Matrix Total (" + q(d.mtotal) + "B)<br/></table>"
          }
         /* function groupTip (d) {
            var p = d3.format(".1%"), q = d3.format(",.3r")
            return "Group Info:<br/>"
                + d.gname + (owes ? " owes ": " is owed ") + q(d.gvalue) + "B<br/>"
                + p(d.gvalue/d.mtotal) + " of Matrix Total (" + q(d.mtotal) + "B)"
          }*/
          function mouseover(d, i) {
		  
		  	if(d.index==0){
			   d3.select("#tooltip")
              .style("visibility", "hidden")
              .html(groupTip(rdr(d)))
              .style("top", function () { return 500+"px"})
              .style("left", function () { return 280+"px";})
			}else{
			   d3.select("#tooltip")
              .style("visibility", "visible")
              .html(groupTip(rdr(d)))
              .style("top", function () { return 500+"px"})
              .style("left", function () { return 280+"px";})
			}
            
            chordPaths.classed("fade", function(p) {
              return p.source.index != i
                  && p.target.index != i;
            });
          }
      }
    </script>
    
    <div class="selector2"> 
    <h2>&Agrave;rees geogr&agrave;fiques</h2>
    <table style="padding:5px; width:850px; left:-9px; position:relative;">
    
    <tr>
    <td><center><div style="border-radius:50%; background-color:#ff5200; width:20px; height:20px"></div></center></td><td style="font-size:14px">UME</td>
    <td><center><div style="border-radius:50%; background-color:#ff8a45; width:20px; height:20px"></div></center></td><td style="font-size:14px"><?php if ($any<2021) echo "UE-28"; else echo "UE-27"; ?></td>
    <td><center><div style="border-radius:50%; background-color:#ffd800; width:20px; height:20px"></div></center></td><td style="font-size:14px">Resta d'Europa</td>
    <td><center><div style="border-radius:50%; background-color:#ffa101; width:20px; height:20px"></div></center></td><td style="font-size:14px">Orient mitj&agrave;</td>
    <td><center><div style="border-radius:50%; background-color:#a25e1b; width:20px; height:20px"></div></center></td><td style="font-size:14px">&Agrave;sia central</td>
    </tr>
    <tr>
    <td><center><div style="border-radius:50%; background-color:#ffa61a; width:20px; height:20px"></div></center></td><td style="font-size:14px">&Agrave;sia oriental</td>
    <td><center><div style="border-radius:50%; background-color:#feaa78; width:20px; height:20px"></div></center></td><td style="font-size:14px">Sud-est asi&agrave;tic</td>
    <td><center><div style="border-radius:50%; background-color:#f2c279; width:20px; height:20px"></div></center></td><td style="font-size:14px">Nord d'&Agrave;frica</td>
    <td><center><div style="border-radius:50%; background-color:#222222; width:20px; height:20px"></div></center></td><td style="font-size:14px">&Agrave;frica</td>
    <td><center><div style="border-radius:50%; background-color:#ff690a; width:20px; height:20px"></div></center></td><td style="font-size:14px">Am&egrave;rica del nord</td>
       
    </tr>
	<tr>
    <td><center><div style="border-radius:50%; background-color:#e37b00; width:20px; height:20px"></div></center></td><td style="font-size:14px">Llatinoam&egrave;rica</td>
    <td><center><div style="border-radius:50%; background-color:#cccccc; width:20px; height:20px"></div></center></td><td style="font-size:14px">Oceania</td>
    <td><center><div style="border-radius:50%; background-color:#666666; width:20px; height:20px"></div></center></td><td style="font-size:14px">Ant&agrave;rtida</td>
    <td><center><div style="border-radius:50%; background-color:#fc7c00; width:20px; height:20px"></div></center></td><td style="font-size:14px">Sense Classificar</td>
	</tr>
    </table></div>
    <?php
	//echo '<td><center><img src=\'http:icones/'.($sector-1).'.png\' style=\'width:30px;\'></center></td><td style=\'background:#444; padding:5px; color:#fff\'><center>"+d.sname+"</center></td>';
	$noms_categories=array('Total exportacions','Animals vius i productes d\'origen animal','Productes d\'origen vegetal','Greixos, olis i ceres d\'origen animal o vegetal','Aliments, begudes i tabac','Productes minerals','Productes qu&iacute;mics','Productes pl&agrave;stics i de cautx&uacute;','Pell, cuiro i les seves manufactures','Fusta, suro i les seves manufactures','Pasta de fusta, cel&middot;lulosa, paper i cartr&oacute;','Material t&egrave;xtil i les seves manufactures','Cal&ccedil;at, capelleria, paraig&uuml;es, plomes i flors artificials','Manufactures de pedra, guix, ciment, cer&agrave;mica o vidre','Joieria i bijuteria','Metalls comuns i les seves manufactures','Maquin&agrave;ria i equipament el&egrave;ctric, gravaci&oacute; o reproducci&oacute; de so i imatge en televisi&oacute;','Material de transport','Aparells &ograve;ptics, fotogr&agrave;fics o cinematogr&agrave;fics, instrumental medicoquir&uacute;rgic, rellotgeria i instruments musicals','Mercaderies i productes diversos','Objectes d\'art o colecci&oacute; i antiguitats');
	
	?>
    <div class="selector_any"> 
   <span style="position:relative; top:4px; font-size: 14px;">Any:</span>
<span style="position:relative; float:right; top:4px; padding-right:20px"><center><input type=range min=2013 max=2024 value=<?php echo $any; ?> id=fader step=1 oninput="outputUpdate(value)" style="width: 180px; margin-right: 10px;">
<div style="margin-bottom:15px; float:right"><output for=fader id=volume><?php echo $any; ?></output></div></center></span>
<script>
function outputUpdate(vol) {
document.querySelector('#volume').value = vol;
window.location.href = "exportacions_cercle_ca_2025.php?sector=<?php echo $sector; ?>&any="+vol;
}
</script>
</div>
    <div class="selector">  
    <form id="form1" name="form1" style="margin:10px;">Categoria:&nbsp;&nbsp;&nbsp;
        <select id="enterprisebox" onChange="javascript:valueselect(this)" style="width:190px; font-family: Inter,Arial,sans-serif; font-size: 14px;" >
            <option id="cap" disabled>Seleccioni un sector </option>
            <?php
				for($i=0;$i<count($noms_categories);$i++){
					echo "<option value='".$i."' "; if($i==$sector){echo"selected";}; echo">".$noms_categories[$i]."</option>";
				}
			?>
            
        </select>
	</form>
    <table style="width:280px; margin-top:0px; margin-bottom: 0px; margin-left: 10px;">
    <tr>
    <?php
	if($sector==0){
		echo '<td colspan="2" style=\'padding:5px; color:#444; font-weight:bold; font-size:16px; \'><center>'.$noms_categories[$sector].'</center></td>';
	}else{
		/*echo '<td colspan="2"><div style="width:70px; float:left"><center><img src=\'http:icones/'.($sector-1).'.png\' style=\'width:30px; padding-top:10px\'></center></div><div style="width:190px;  display: table;
    display: table-cell; float:right; padding:5px; background:#444; color:#fff"><div style="text-align:center; height:30px; vertical-align:middle; ">'.$noms_categories[$sector].'</div></div></td>';*/
		?>
		<td style="width: 30px; padding-left: 10px; padding-right: 5px;"><img src="icones/<?php echo ($sector-1); ?>.png" style="width: 30px; padding-top:10px;"/></td>
		<td style="text-align:left; vertical-align:middle; width: 300px; min-height: 30px; color: #444; font-weight:bold; font-size:15px; margin-right: 0px; padding-left: 10px; padding-right: 10px;"><?php echo $noms_categories[$sector]; ?></td>
		<?php
	}
	?>
    
    </tr>
	</table>
	<table style="width:280px; margin:10px; margin-top:0px;">
    <tr>
    <td colspan="2" style="padding:15px; color:#444; font-weight:bold; text-align:center;">Pres&egrave;ncia internacional</td>
    </tr>
    <tr>
    <td style="padding:10px; color:#ffa101; font-size:14px; padding-left: 5px; border-bottom:1px solid #444;">N&uacute;mero de mercats</td><td style="padding:10px; color:#444444; text-align:right; font-size:14px; border-bottom:1px solid #444;"><?php echo ($cont-1);?></td>
    
    </tr>
    <tr>
    <td colspan="2" style="padding:15px; color:#444; font-weight:bold;text-align:center;">% &Agrave;rea geogr&agrave;fica</td>
    
    </tr>
   
    <?php

		for($i=0;$i<count($csv_arees);$i++){
			if($i!=0 && !empty($per_arees[$i])){
				if ($i==count($csv_arees)-1)
					echo '<tr><td style="padding:5px; color:#ffa101; font-size:14px;">'.$arees[$i].'</td><td style="padding:5px; color:#444444; text-align:right; font-size:14px">'.($per_arees[$i]=="0.00%" ? "<0,01%" : str_replace('.',',',$per_arees[$i])).'</td></tr>';
				else
					echo '<tr><td style="padding:5px; border-bottom:1px solid #444; color:#ffa101; font-size:14px;">'.$arees[$i].'</td><td style="padding:5px; border-bottom:1px solid #444; color:#444444; text-align:right; font-size:14px;">'.($per_arees[$i]=="0.00%" ? "<0,01%" : str_replace('.',',',$per_arees[$i])).'</td></tr>';
			}
		}
	?>
 
    <!--<tr>
    <td colspan="2" style="padding:10px; background:#444444; color:#fff; font-size:14px"><a href="//impulsabalears.org/index.php/ca/recursos/i-eines/i-exporta-2022/productes?any=<?php echo $any; ?>" target="_parent">Vols con&egrave;ixer la cistella exportadora balear per tipus de productes?</a></td></td>
    </tr>
    <tr>
    <td colspan="2" style="padding:10px; background:#444444; color:#fff; font-size:14px"><a href="//impulsabalears.org/index.php/ca/recursos/i-eines/i-exporta-2022/avantatges-comparatius-revelats?sector=<?php echo ($sector-1); ?>&any=<?php echo $any; ?>" target="_parent">Vols con&egrave;ixer quins productes <?php if ($sector !=0) echo "d'aquesta categoria ";?>revelen l'exist&egrave;ncia d'un avantatge comparatiu a favor de les illes?</a></td></td>    
    </tr>-->
    </table>
</div>
  </body>
</html>