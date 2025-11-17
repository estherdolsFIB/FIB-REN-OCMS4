<?php
include_once('../../config_impulsa/config_recursos.php');

$mysqli->query("SET NAMES utf8"); 
$sql = $mysqli->query("SELECT * FROM taula_cnae_2023 ORDER BY CODI,NOM_CNAE_CAT");
//$result = mysqli_fetch_array($sql);
	
$index = 0;
while($row = mysqli_fetch_assoc($sql)){ // bucle per emmagatzemar les dades en una matriu associativa.
	 $array_dades[$index] = $row;
	 $index++;
}

$any = 2021;
$compt_anys = 5;

$usu_joomla = $_GET["usjml"];

//si ens arriba un ID de formulari hem de mostrar el formulari ple
$cnae = ""; $illa = ""; $mesura = "";
$treballadors_1 = ""; $treballadors_2 = ""; $treballadors_3 = ""; $treballadors_4 = ""; $treballadors_5 = ""; 
$actiu_corrent_1 = ""; $actiu_corrent_2 = ""; $actiu_corrent_3 = ""; $actiu_corrent_4 = ""; $actiu_corrent_5 = "";
$actiu_no_corrent_1 = ""; $actiu_no_corrent_2 = ""; $actiu_no_corrent_3 = ""; $actiu_no_corrent_4 = ""; $actiu_no_corrent_5 = "";
$passiu_corrent_1 = ""; $passiu_corrent_2 = ""; $passiu_corrent_3 = ""; $passiu_corrent_4 = ""; $passiu_corrent_5 = ""; 
$passiu_no_corrent_1 = ""; $passiu_no_corrent_2 = ""; $passiu_no_corrent_3 = ""; $passiu_no_corrent_4 = ""; $passiu_no_corrent_5 = ""; 
$patrimoni_net_1 = ""; $patrimoni_net_2 = ""; $patrimoni_net_3 = ""; $patrimoni_net_4 = ""; $patrimoni_net_5 = ""; 
$xifra_negocis_1 = ""; $xifra_negocis_2 = ""; $xifra_negocis_3 = ""; $xifra_negocis_4 = ""; $xifra_negocis_5 = ""; 
$altres_ingresos_1 = ""; $altres_ingresos_2 = ""; $altres_ingresos_3 = ""; $altres_ingresos_4 = ""; $altres_ingresos_5 = ""; 
$despeses_personal_1 = ""; $despeses_personal_2 = ""; $despeses_personal_3 = ""; $despeses_personal_4 = ""; $despeses_personal_5 = ""; 
$despeses_financeres_1 = ""; $despeses_financeres_2 = ""; $despeses_financeres_3 = ""; $despeses_financeres_4 = ""; $despeses_financeres_5 = ""; 
$amort_immo_1 = ""; $amort_immo_2 = ""; $amort_immo_3 = ""; $amort_immo_4 = ""; $amort_immo_5 = ""; 
$resultat_1 = ""; $resultat_2 = ""; $resultat_3 = ""; $resultat_4 = ""; $resultat_5 = ""; 
$deutors_com_1 = ""; $deutors_com_2 = ""; $deutors_com_3 = ""; $deutors_com_4 = ""; $deutors_com_5 = "";
$deutes_llarg_1 = ""; $deutes_llarg_2 = ""; $deutes_llarg_3 = ""; $deutes_llarg_4 = ""; $deutes_llarg_5 = ""; 
$deutes_llarg_emp_1 = ""; $deutes_llarg_emp_2 = ""; $deutes_llarg_emp_3 = ""; $deutes_llarg_emp_4 = ""; $deutes_llarg_emp_5 = ""; 
$deutes_curt_1 =  ""; $deutes_curt_2 =  ""; $deutes_curt_3 =  ""; $deutes_curt_4 =  ""; $deutes_curt_5 =  ""; 
$deutes_curt_emp_1 = ""; $deutes_curt_emp_2 = ""; $deutes_curt_emp_3 = ""; $deutes_curt_emp_4 = ""; $deutes_curt_emp_5 = ""; 
$resultat_exercici_1 = ""; $resultat_exercici_2 = ""; $resultat_exercici_3 = ""; $resultat_exercici_4 = ""; $resultat_exercici_5 = ""; 

if ((!empty($_GET['r']) && $_GET['r']==1) || !empty($_GET["id_form"])) {
	$sql_form = $mysqli->query("SELECT * FROM irating_calc_total_form WHERE usu_joomla = " . $usu_joomla . " ORDER BY id DESC limit 1");
	 
	if (!empty($_GET["id_form"]))
		$sql_form = $mysqli->query("SELECT * FROM irating_calc_total_form WHERE id = " . $_GET["id_form"] . " ORDER BY id DESC limit 1");
	
	
	$row = mysqli_fetch_assoc($sql_form);
	
	$cnae = $row["cnae"]; $illa = $row["illa"]; $mesura = $row["ud_mesura"];
	
	$treballadors_1 = number_format($row["treballadors_1"],0,",","."); $treballadors_2 = number_format($row["treballadors_2"],0,",","."); $treballadors_3 = number_format($row["treballadors_3"],0,",","."); $treballadors_4 = number_format($row["treballadors_4"],0,",","."); $treballadors_5 = number_format($row["treballadors_5"],0,",","."); 

	$actiu_corrent_1 = number_format($row["actiu_corr_1"],2,',','.'); $actiu_corrent_2 = number_format($row["actiu_corr_2"],2,',','.');	$actiu_corrent_3 = number_format($row["actiu_corr_3"],2,',','.');
	$actiu_corrent_4 = number_format($row["actiu_corr_4"],2,',','.'); $actiu_corrent_5 = number_format($row["actiu_corr_5"],2,',','.');
	
	$actiu_no_corrent_1 = number_format($row["actiu_no_corr_1"],2,',','.');	$actiu_no_corrent_2 = number_format($row["actiu_no_corr_2"],2,',','.');	$actiu_no_corrent_3 = number_format($row["actiu_no_corr_3"],2,',','.'); $actiu_no_corrent_4 = number_format($row["actiu_no_corr_4"],2,',','.');	$actiu_no_corrent_5 = number_format($row["actiu_no_corr_5"],2,',','.');
	
	$passiu_corrent_1 = number_format($row["passiu_corr_1"],2,',','.'); $passiu_corrent_2 = number_format($row["passiu_corr_2"],2,',','.'); $passiu_corrent_3 = number_format($row["passiu_corr_3"],2,',','.'); $passiu_corrent_4 = number_format($row["passiu_corr_4"],2,',','.');	$passiu_corrent_5 = number_format($row["passiu_corr_5"],2,',','.');
	
	$passiu_no_corrent_1 = number_format($row["passiu_no_corr_1"],2,',','.'); $passiu_no_corrent_2 = number_format($row["passiu_no_corr_2"],2,',','.');	$passiu_no_corrent_3 = number_format($row["passiu_no_corr_3"],2,',','.'); $passiu_no_corrent_4 = number_format($row["passiu_no_corr_4"],2,',','.');	$passiu_no_corrent_5 = number_format($row["passiu_no_corr_5"],2,',','.');
	
	
	$patrimoni_net_1 = number_format($row["patrimoni_net_1"],2,',','.'); $patrimoni_net_2 = number_format($row["patrimoni_net_2"],2,',','.'); $patrimoni_net_3 = number_format($row["patrimoni_net_3"],2,',','.'); $patrimoni_net_4 = number_format($row["patrimoni_net_4"],2,',','.'); $patrimoni_net_5 = number_format($row["patrimoni_net_5"],2,',','.'); 
	
	$xifra_negocis_1 = number_format($row["import_net_1"],2,',','.'); $xifra_negocis_2 = number_format($row["import_net_2"],2,',','.');	$xifra_negocis_3 = number_format($row["import_net_3"],2,',','.'); $xifra_negocis_4 = number_format($row["import_net_4"],2,',','.');	$xifra_negocis_5 = number_format($row["import_net_5"],2,',','.');
	
	$altres_ingresos_1 = number_format($row["altres_ingresos_1"],2,',','.'); $altres_ingresos_2 = number_format($row["altres_ingresos_2"],2,',','.');
	$altres_ingresos_3 = number_format($row["altres_ingresos_3"],2,',','.'); $altres_ingresos_4 = number_format($row["altres_ingresos_4"],2,',','.'); $altres_ingresos_5 = number_format($row["altres_ingresos_5"],2,',','.');
	
	$despeses_personal_1 = number_format($row["despeses_personal_1"],2,',','.'); $despeses_personal_2 = number_format($row["despeses_personal_2"],2,',','.'); $despeses_personal_3 = number_format($row["despeses_personal_3"],2,',','.'); $despeses_personal_4 = number_format($row["despeses_personal_4"],2,',','.'); $despeses_personal_5 = number_format($row["despeses_personal_5"],2,',','.');
	
	$despeses_financeres_1 = number_format($row["despeses_finan_1"],2,',','.'); $despeses_financeres_2 = number_format($row["despeses_finan_2"],2,',','.'); $despeses_financeres_3 = number_format($row["despeses_finan_3"],2,',','.'); $despeses_financeres_4 = number_format($row["despeses_finan_4"],2,',','.');	$despeses_financeres_5 = number_format($row["despeses_finan_5"],2,',','.');
	
	$amort_immo_1 = number_format($row["amort_immo_1"],2,',','.'); $amort_immo_2 = number_format($row["amort_immo_2"],2,',','.'); $amort_immo_3 = number_format($row["amort_immo_3"],2,',','.'); $amort_immo_4 = number_format($row["amort_immo_4"],2,',','.');	$amort_immo_5 = number_format($row["amort_immo_5"],2,',','.');
	
	$resultat_1 = number_format($row["res_abans_imp_1"],2,',','.'); $resultat_2 = number_format($row["res_abans_imp_2"],2,',','.'); $resultat_3 = number_format($row["res_abans_imp_3"],2,',','.'); $resultat_4 = number_format($row["res_abans_imp_4"],2,',','.'); $resultat_5 = number_format($row["res_abans_imp_5"],2,',','.');
	
	$deutors_com_1 = number_format($row["deutors_com_1"],2,',','.'); $deutors_com_2 = number_format($row["deutors_com_2"],2,',','.'); $deutors_com_3 = number_format($row["deutors_com_3"],2,',','.'); $deutors_com_4 = number_format($row["deutors_com_4"],2,',','.'); $deutors_com_5 = number_format($row["deutors_com_5"],2,',','.'); 
	
	$deutes_llarg_1 = number_format($row["deutes_llarg_1"],2,',','.'); $deutes_llarg_2 = number_format($row["deutes_llarg_2"],2,',','.'); $deutes_llarg_3 = number_format($row["deutes_llarg_3"],2,',','.'); $deutes_llarg_4 = number_format($row["deutes_llarg_4"],2,',','.'); $deutes_llarg_5 = number_format($row["deutes_llarg_5"],2,',','.');
	
	$deutes_llarg_emp_1 = number_format($row["deutes_llarg_emp_1"],2,',','.'); $deutes_llarg_emp_2 = number_format($row["deutes_llarg_emp_2"],2,',','.'); $deutes_llarg_emp_3 = number_format($row["deutes_llarg_emp_3"],2,',','.'); $deutes_llarg_emp_4 = number_format($row["deutes_llarg_emp_4"],2,',','.'); $deutes_llarg_emp_5 = number_format($row["deutes_llarg_emp_5"],2,',','.');
	
	$deutes_curt_1 = number_format($row["deutes_curt_1"],2,',','.'); $deutes_curt_2 = number_format($row["deutes_curt_2"],2,',','.'); $deutes_curt_3 = number_format($row["deutes_curt_3"],2,',','.'); $deutes_curt_4 = number_format($row["deutes_curt_4"],2,',','.');	$deutes_curt_5 = number_format($row["deutes_curt_5"],2,',','.');
	
	$deutes_curt_emp_1 = number_format($row["deutes_curt_emp_1"],2,',','.'); $deutes_curt_emp_2 = number_format($row["deutes_curt_emp_2"],2,',','.'); $deutes_curt_emp_3 = number_format($row["deutes_curt_emp_3"],2,',','.'); $deutes_curt_emp_4 = number_format($row["deutes_curt_emp_4"],2,',','.');	$deutes_curt_emp_5 = number_format($row["deutes_curt_emp_5"],2,',','.');
	
	$resultat_exercici_1 = number_format($row["resultat_exercici_1"],2,',','.'); $resultat_exercici_2 = number_format($row["resultat_exercici_2"],2,',','.'); $resultat_exercici_3 = number_format($row["resultat_exercici_3"],2,',','.'); $resultat_exercici_4 = number_format($row["resultat_exercici_4"],2,',','.'); $resultat_exercici_5 = number_format($row["resultat_exercici_5"],2,',','.');
}

/*** miram les plantilles que te generades l'usuari***/
/***	- Si ens arriba un id_form per paràmetre no votam el modal, i comprovam si n'hi ha menos de 5 per guardar-la 
		- Si ja en té 5, habilitam un botó per poder eliminar-ne alguna ('Gestionar plantilles')
		-Si no ens arriba id_form per paràmetre i l'usuari te plantilles creades votam el modal per elegir opció
***/

$query_plantilles = mysqli_query($mysqli, "select id, titol_plantilla from irating_calc_total_form where usu_joomla = ".$usu_joomla." AND exercici=2023 AND titol_plantilla<>''");
$array_plantilles = array();
if (mysqli_num_rows($query_plantilles) > 0) {
	while($row = mysqli_fetch_assoc($query_plantilles)){ // bucle per emmagatzemar les dades en una matriu associativa.
		 $array_plantilles[] = $row;
	}	
}

?>

<!DOCTYPE html>
<html>
   <head>
    <title>i|rating</title>

    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <link rel="stylesheet" href="css/kube.css<?php echo '?'.mt_rand(); ?>" />
    <link rel="stylesheet" href="css/style.css<?php echo '?'.mt_rand(); ?>" />
	
	
<script type="text/javascript">
	/**funcions de recuperar plantilla i eliminar plantilla ***/
	function recupera_form(id_form) {
		//window.parent.location.href='//www.impulsabalears.org/index.php/recursos/i-aplicaciones/i-rating/posicionador-de-rentabilidad?id_form='+id_form;

		document.location.href="formulari_conjunt_ca_2023.php?r=0&id_form="+id_form+"&usjml=<?php echo $usu_joomla; ?>";
	}
	
	function ajax_elimina_plantilla (id_form, calc) {
		$.ajax({
			type: "POST",
			url: "ajax_elimina_plantilla.php",
			data: "id_form="+id_form+"&calc="+calc,
			success: function(result) {
				if (result=="ok")
				//alert(result);
			    document.location="formulari_conjunt_ca_2023.php?id_form="+id_form+"&usjml=<?php echo $usu_joomla; ?>";
				//parent.document.location.href='//www.impulsabalears.org/index.php/recursos/i-aplicaciones/i-rating/posicionador-de-rentabilidad/resultados/index.php?id_form='+result+'&visible=r&&conjunt=0'
			}
		});
	}
	
	
	function punts_milers(x) {
		return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
	}
		
	function str_replace(search, position, replace, subject) {

		var f = search, r = replace, s = subject, p = position;
		var ra = r instanceof Array, sa = s instanceof Array, f = [].concat(f), r = [].concat(r), i = (s = [].concat(s)).length;

		while (j = 0, i--) {
			if (s[i]) {
				while (s[p] = s[p].split(f[j]).join(ra ? r[j] || "" : r[0]), ++j in f){};
			}
		};

		return sa ? s : s[0];

		}


function valida_nif_cif_nie( a ){
	var temp = a.toUpperCase();
	var cadenadni = "TRWAGMYFPDXBNJZSQVHLCKE";
 
	if( temp!= '' )
	{
		//si no tiene un formato valido devuelve error
		if( ( !/^[A-Z]{1}[0-9]{7}[A-Z0-9]{1}$/.test( temp ) && !/^[T]{1}[A-Z0-9]{8}$/.test( temp ) ) && !/^[0-9]{8}[A-Z]{1}$/.test( temp ) )
		{
			return 0;
		}
 
		//comprobacion de NIFs estandar
		if( /^[0-9]{8}[A-Z]{1}$/.test( temp ) )
		{
			posicion = a.substring( 8,0 ) % 23;
			letra = cadenadni.charAt( posicion );
			var letradni = temp.charAt( 8 );
			if( letra == letradni )
			{
				return 1;
			}
			else
			{
				return -1;
			}
		}
 
 
		//algoritmo para comprobacion de codigos tipo CIF
		suma = parseInt(a.charAt(2))+parseInt(a.charAt(4))+parseInt(a.charAt(6));
 
		for( i = 1; i < 8; i += 2 )
		{
			temp1 = 2 * parseInt( a.charAt( i ) );
			temp1 += '';
			temp1 = temp1.substring(0,1);
			temp2 = 2 * parseInt( a.charAt( i ) );
			temp2 += '';
			temp2 = temp2.substring( 1,2 );
			if( temp2 == '' )
			{
				temp2 = '0';
			}
 
			suma += ( parseInt( temp1 ) + parseInt( temp2 ) );
		}
		suma += '';
		n = 10-(parseInt(suma.substring((suma.length-1), suma.length)));
 
		//comprobacion de NIFs especiales (se calculan como CIFs)
		if( /^[KLM]{1}/.test( temp ) )
		{
			if( a.charAt( 8 ) == String.fromCharCode( 64 + n ) )
			{
				return 1;
			}
			else
			{
				return -1;
			}
		}
 
		//comprobacion de CIFs
		if( /^[ABCDEFGHJNPQRSUVW]{1}/.test( temp ) )
		{
			temp = n + '';
			if( a.charAt( 8 ) == String.fromCharCode( 64 + n ) || a.charAt( 8 ) == parseInt( temp.substring( temp.length-1, temp.length ) ) )
			{
				return 2;
			}
			else
			{
				return -2;
			}
		}
 
			//comprobacion de NIEs
		//T
		if (/^[T]{1}[A-Z0-9]{8}$/.test(temp))
		{
		if (a.charAt(8) == /^[T]{1}[A-Z0-9]{8}$/.test(temp))
		{
		return 3;
		}
		else
		{
		return -3;
		}
		}

		//XYZ
		if (/^[XYZ]{1}/.test(temp))
		{

		temp = temp.replace('X','0')
		temp = temp.replace('Y','1')
		temp = temp.replace('Z','2')
		pos = str_replace(['X', 'Y', 'Z'], 0, ['0','1','2'], temp).substring(0, 8) % 23;

		if (a.charAt(8) == cadenadni.substring(pos, pos + 1))
		{
		return 3;
		}
		else
		{
		return -3;
					}
				}
			}

			return 0;
	}

	function permite(elEvento, permitidos) {
		  // Variables que definen los caracteres permitidos
		  var numeros = "0123456789-,.";
		  var caracteres = " abcdefghijklmnñopqrstuvwxyzABCDEFGHIJKLMNÑOPQRSTUVWXYZ";
		  var numeros_caracteres = numeros + caracteres;
		  var teclas_especiales = [8, 37, 39, 46, 9];
		  // 8 = BackSpace, 46 = Supr, 37 = flecha izquierda, 39 = flecha derecha


		  // Seleccionar los caracteres a partir del parámetro de la función
		  switch(permitidos) {
			case 'num':
			  permitidos = numeros;
			  break;
			case 'car':
			  permitidos = caracteres;
			  break;
			case 'num_car':
			  permitidos = numeros_caracteres;
			  break;
		  }
		
		  // Obtener la tecla pulsada 
		  var evento = elEvento || window.event;
		  var codigoCaracter = evento.charCode || evento.keyCode;
		  var caracter = String.fromCharCode(codigoCaracter);
			//alert(permitidos);
		  // Comprobar si la tecla pulsada es alguna de las teclas especiales
		  // (teclas de borrado y flechas horizontales)
		  var tecla_especial = false;
		  for(var i in teclas_especiales) {
			if(codigoCaracter == teclas_especiales[i]) {
			  tecla_especial = true;
			  break;
			}
		  }

		  // Comprobar si la tecla pulsada se encuentra en los caracteres permitidos
		  // o si es una tecla especial
		 /*if (caracter==".") {
		  return true;
		 } else {  */
		  return permitidos.indexOf(caracter) != -1 || tecla_especial;
 		//}
}
	
	
	function ajax_calc (postdata, calculadora) {

		$.ajax({
			type: "POST",
			url: "ajax_calculadores_2023.php",
			data: postdata,
			success: function(result) {
				if (calculadora==1)	document.location="resultats_ca_2023.php?id_form="+result+"&visible=r&conjunt=1&usjml=<?php echo $usu_joomla; ?>";
				if (calculadora==2)	document.location="resultats2_ca_2023.php?id_form="+result+"&visible=r&conjunt=1&usjml=<?php echo $usu_joomla; ?>";
				if (calculadora==3)	document.location="resultats3_ca_2023.php?id_form="+result+"&visible=r&conjunt=1&usjml=<?php echo $usu_joomla; ?>";
				/*if (calculadora==1)
					parent.document.location.href='//www.impulsabalears.org/index.php/ca/recursos/i-aplicacions/i-rating/posicionador-de-rendibilitat/resultats/index.php?visible=r&conjunt=1';
				else if (calculadora==2)
					parent.document.location.href='//www.impulsabalears.org/index.php/ca/recursos/i-aplicacions/i-rating/calculadora-de-productivitat/resultats/index.php?visible=r&conjunt=1';
				else if (calculadora==3)
					parent.document.location.href='//www.impulsabalears.org/index.php/ca/recursos/i-aplicacions/i-rating/marcador-d-equilibri-financer/resultats/index.php?visible=r&conjunt=1';*/
			}
		});
	}
	function validacio_formulari(calculadora) {
		
		var sector = document.getElementById("sector").value;
		var illa = document.getElementById("illa").value;
		var formatdades = document.getElementById("format-dades").value;
		var num_ocupats = (document.getElementById("num_ocupats").value).split(".").join("").split(",").join(".");
		var actiu_corrent = (document.getElementById("actiu_corrent").value).split(".").join("").split(",").join(".");
		var actiu_no_corrent = (document.getElementById("actiu_no_corrent").value).split(".").join("").split(",").join(".");
		var passiu_corrent = (document.getElementById("passiu_corrent").value).split(".").join("").split(",").join(".");
		var passiu_no_corrent = (document.getElementById("passiu_no_corrent").value).split(".").join("").split(",").join(".");
		var patrimoni_net = (document.getElementById("patrimoni_net").value).split(".").join("").split(",").join(".");
		var xifra_negocis = (document.getElementById("xifra_negocis").value).split(".").join("").split(",").join(".");
		var altres_ingressos = (document.getElementById("altres_ingressos").value).split(".").join("").split(",").join(".");
		var despeses_personal = (document.getElementById("despeses_personal").value).split(".").join("").split(",").join(".");
		var despeses_financeres = (document.getElementById("despeses_financeres").value).split(".").join("").split(",").join(".");
		var amortitzacio_immobilitzat = (document.getElementById("amortitzacio_immobilitzat").value).split(".").join("").split(",").join(".");
		var resultat_abans_impostos = (document.getElementById("resultat_abans_impostos").value).split(".").join("").split(",").join(".");
		var deutors_com = (document.getElementById("deutors_com").value).split(".").join("").split(",").join(".");
		var deutes_llarg = (document.getElementById("deutes_llarg").value).split(".").join("").split(",").join(".");
		var deutes_llarg_emp = (document.getElementById("deutes_llarg_emp").value).split(".").join("").split(",").join(".");
		var deutes_curt = (document.getElementById("deutes_curt").value).split(".").join("").split(",").join(".");
		var deutes_curt_emp = (document.getElementById("deutes_curt_emp").value).split(".").join("").split(",").join(".");
		var resultat_exercici = (document.getElementById("resultat_exercici").value).split(".").join("").split(",").join(".");
		
		var total_passiu;
			total_passiu = parseFloat($("#passiu_corrent").val().split(".").join("").split(",").join("."))+parseFloat($("#passiu_no_corrent").val().split(".").join("").split(",").join("."))+parseFloat($("#patrimoni_net").val().split(".").join("").split(",").join("."));
			total_passiu = total_passiu.toFixed(2);
		var total_actiu;
			total_actiu = parseFloat($("#actiu_corrent").val().split(".").join("").split(",").join("."))+parseFloat($("#actiu_no_corrent").val().split(".").join("").split(",").join("."));
			total_actiu = total_actiu.toFixed(2);
		

			if (actiu_corrent == 0 && actiu_no_corrent == 0 && passiu_corrent == 0 && passiu_no_corrent == 0 && patrimoni_net == 0 
		&& xifra_negocis == 0 && altres_ingressos == 0 && despeses_personal == 0  && despeses_financeres == 0  && amortitzacio_immobilitzat == 0 
		&& resultat_abans_impostos == 0  && deutors_com == 0  && deutes_llarg == 0  && deutes_llarg_emp == 0  && deutes_curt == 0 
		&& deutes_curt_emp == 0 && resultat_exercici == 0 ) {
			alert("Introduïu les dades relatives a l'exercici 2021");
			  document.getElementById("actiu_corrent").focus();
			  document.getElementById("actiu_corrent").style.border = "1px solid #ff0000";
			  document.getElementById("actiu_no_corrent").style.border = "1px solid #ff0000";
			  document.getElementById("passiu_corrent").style.border = "1px solid #ff0000";
			  document.getElementById("passiu_no_corrent").style.border = "1px solid #ff0000";
			  document.getElementById("patrimoni_net").style.border = "1px solid #ff0000";
			  document.getElementById("xifra_negocis").style.border = "1px solid #ff0000";
			  document.getElementById("altres_ingressos").style.border = "1px solid #ff0000";
			  document.getElementById("despeses_personal").style.border = "1px solid #ff0000";
			  document.getElementById("despeses_financeres").style.border = "1px solid #ff0000";
			  document.getElementById("amortitzacio_immobilitzat").style.border = "1px solid #ff0000";
			  document.getElementById("resultat_abans_impostos").style.border = "1px solid #ff0000";
			  document.getElementById("deutors_com").style.border = "1px solid #ff0000";
			  document.getElementById("deutes_llarg").style.border = "1px solid #ff0000";
			  document.getElementById("deutes_llarg_emp").style.border = "1px solid #ff0000";
			  document.getElementById("deutes_curt").style.border = "1px solid #ff0000";
			  document.getElementById("deutes_curt_emp").style.border = "1px solid #ff0000";
			  document.getElementById("resultat_exercici").style.border = "1px solid #ff0000";
			  return false;
			}

		
		/***variables de plantilla ***/
		titol_plantilla = document.getElementById("titol_plantilla").value;
		usu_joomla = document.getElementById("usu_joomla").value;
		
		<?php
			for($i=1;$i<$compt_anys; $i++){

				echo '
				var num_ocupats_'.$i.'= (document.getElementById("num_ocupats_'.$i.'").value).split(".").join("").split(",").join(".");
				var actiu_corrent_'.$i.' = (document.getElementById("actiu_corrent_'.$i.'").value).split(".").join("").split(",").join(".");
				var actiu_no_corrent_'.$i.' = (document.getElementById("actiu_no_corrent_'.$i.'").value).split(".").join("").split(",").join(".");
				var passiu_no_corrent_'.$i.' = (document.getElementById("passiu_no_corrent_'.$i.'").value).split(".").join("").split(",").join(".");
				var passiu_corrent_'.$i.' = (document.getElementById("passiu_corrent_'.$i.'").value).split(".").join("").split(",").join(".");
				var patrimoni_net_'.$i.' = (document.getElementById("patrimoni_net_'.$i.'").value).split(".").join("").split(",").join(".");
				var xifra_negocis_'.$i.' = (document.getElementById("xifra_negocis_'.$i.'").value).split(".").join("").split(",").join(".");
				var altres_ingressos_'.$i.' = (document.getElementById("altres_ingressos_'.$i.'").value).split(".").join("").split(",").join(".");
				var despeses_personal_'.$i.' = (document.getElementById("despeses_personal_'.$i.'").value).split(".").join("").split(",").join(".");
				var despeses_financeres_'.$i.' = (document.getElementById("despeses_financeres_'.$i.'").value).split(".").join("").split(",").join(".");
				var amortitzacio_immobilitzat_'.$i.' = (document.getElementById("amortitzacio_immobilitzat_'.$i.'").value).split(".").join("").split(",").join(".");
				var resultat_abans_impostos_'.$i.' = (document.getElementById("resultat_abans_impostos_'.$i.'").value).split(".").join("").split(",").join(".");
				var deutors_com_'.$i.' = (document.getElementById("deutors_com_'.$i.'").value).split(".").join("").split(",").join(".");
				var deutes_llarg_'.$i.' = (document.getElementById("deutes_llarg_'.$i.'").value).split(".").join("").split(",").join(".");
				var deutes_llarg_emp_'.$i.' = (document.getElementById("deutes_llarg_emp_'.$i.'").value).split(".").join("").split(",").join(".");
				var deutes_curt_'.$i.' = (document.getElementById("deutes_curt_'.$i.'").value).split(".").join("").split(",").join(".");
				var deutes_curt_emp_'.$i.' = (document.getElementById("deutes_curt_emp_'.$i.'").value).split(".").join("").split(",").join(".");
				var resultat_exercici_'.$i.' = (document.getElementById("resultat_exercici_'.$i.'").value).split(".").join("").split(",").join(".");
				var total_passiu_'.$i.';
					total_passiu_'.$i.' = parseFloat($("#passiu_corrent_'.$i.'").val().split(".").join("").split(",").join("."))+parseFloat($("#passiu_no_corrent_'.$i.'").val().split(".").join("").split(",").join("."))+parseFloat($("#patrimoni_net_'.$i.'").val().split(".").join("").split(",").join("."));
					total_passiu_'.$i.' = total_passiu_'.$i.'.toFixed(2);
				var total_actiu_'.$i.';
					total_actiu_'.$i.' = parseFloat($("#actiu_corrent_'.$i.'").val().split(".").join("").split(",").join("."))+parseFloat($("#actiu_no_corrent_'.$i.'").val().split(".").join("").split(",").join("."));
					total_actiu_'.$i.' = total_actiu_'.$i.'.toFixed(2);';
			}
		?>
		//alert($("#actiu_corrent_1").val());

			if( sector == null || sector.length == 0 ) {
			  alert("El camp 'Codi CNAE' és obligatori");
			  document.getElementById("sector").focus();
			  document.getElementById("sector").style.border = "1px solid #ff0000";
			   return false;
			} else if( num_ocupats == null || num_ocupats.length == 0 || /^\s+$/.test(num_ocupats) ) {
			  alert("El camp 'Treballadors en plantilla' és obligatori");
			  document.getElementById("num_ocupats").focus();
			  document.getElementById("num_ocupats").style.border = "1px solid #ff0000";
			   return false;
			} else if( isNaN(num_ocupats) ) {
			  alert("El camp 'Treballadors en plantilla' ha de ser numèric");
			  document.getElementById("num_ocupats").focus();
			  document.getElementById("num_ocupats").style.border = "1px solid #ff0000";
			   return false;
			} else if( illa == null || illa.length == 0 ) {
			  alert("El camp 'Seu social' és obligatori");
			  document.getElementById("illa").focus();
			  document.getElementById("illa").style.border = "1px solid #ff0000";
			   return false;
			} else if( formatdades == null || formatdades.length == 0 ) {
			  alert("El camp 'Unitat de mesura' és obligatori");
			  document.getElementById("format-dades").focus();
			  document.getElementById("format-dades").style.border = "1px solid #ff0000";
			   return false;  
			} else if( (actiu_no_corrent == null || actiu_no_corrent.length == 0 || /^\s+$/.test(actiu_no_corrent))) {
			  alert("El camp 'Activo no corriente' és obligatori");
			  document.getElementById("actiu_no_corrent").focus();
			  document.getElementById("actiu_no_corrent").style.border = "1px solid #ff0000";
			   return false;
			} else if( isNaN(actiu_no_corrent) ) {
			  alert("El camp 'Actiu no corrent' ha de ser numèric");
			  document.getElementById("actiu_no_corrent").focus();
			  document.getElementById("actiu_no_corrent").style.border = "1px solid #ff0000";
			   return false;
			} else if( actiu_no_corrent < 0 ) {
			  alert("El camp 'Actiu no corrent' ha de ser positiu");
			  document.getElementById("actiu_no_corrent").focus();
			  document.getElementById("actiu_no_corrent").style.border = "1px solid #ff0000";
			   return false;
			} else if( (actiu_corrent == null || actiu_corrent.length == 0 || /^\s+$/.test(actiu_corrent))) {
			  alert("El camp 'Actiu corrent' és obligatori");
			  document.getElementById("actiu_corrent").focus();
			  document.getElementById("actiu_corrent").style.border = "1px solid #ff0000";
			   return false;
			} else if( isNaN(actiu_corrent) ) {
			  alert("El camp 'Actiu corrent' ha de ser numèric");
			  document.getElementById("actiu_corrent").focus();
			  document.getElementById("actiu_corrent").style.border = "1px solid #ff0000";
			   return false;
			} else if( actiu_corrent < 0 ) {
			  alert("El camp 'Actiu corrent' ha de ser positiu");
			  document.getElementById("actiu_corrent").focus();
			  document.getElementById("actiu_corrent").style.border = "1px solid #ff0000";
			   return false; 
			} else if( passiu_corrent == null || passiu_corrent.length == 0 || /^\s+$/.test(passiu_corrent) ) {
			  alert("El camp 'Passiu corrent' és obligatori");
			  document.getElementById("passiu_corrent").focus();
			  document.getElementById("passiu_corrent").style.border = "1px solid #ff0000";
			   return false;
			} else if( deutors_com == null || deutors_com.length == 0 || /^\s+$/.test(deutors_com) ) {
			  alert("El camp 'Deutors i altres comptes a cobrar' és obligatori");
			  document.getElementById("deutors_com").focus();
			  document.getElementById("deutors_com").style.border = "1px solid #ff0000";
			   return false;
			} else if( isNaN(deutors_com) ) {
			  alert("El camp 'Deutors i altres comptes a cobrar' ha de ser numèric");
			  document.getElementById("deutors_com").focus();
			  document.getElementById("deutors_com").style.border = "1px solid #ff0000";
			   return false;
			} else if( deutors_com < 0 ) {
			  alert("El camp 'Deutors i altres comptes a cobrar' ha de ser positiu");
			  document.getElementById("deutors_com").focus();
			  document.getElementById("deutors_com").style.border = "1px solid #ff0000";
			   return false;
			} else if( patrimoni_net == null || patrimoni_net.length == 0 || /^\s+$/.test(patrimoni_net) ) {
			  alert("El camp 'Patrimoni net' és obligatori");
			  document.getElementById("patrimoni_net").focus();
			  document.getElementById("patrimoni_net").style.border = "1px solid #ff0000";
			   return false;
			} else if( isNaN(patrimoni_net) ) {
			  alert("El camp 'Patrimoni net' ha de ser numèric");
			  document.getElementById("patrimoni_net").focus();
			  document.getElementById("patrimoni_net").style.border = "1px solid #ff0000";
			   return false;
			} else if( passiu_no_corrent == null || passiu_no_corrent.length == 0 || /^\s+$/.test(passiu_no_corrent) ) {
			  alert("El camp 'Passiu no corrent' és obligatori");
			  document.getElementById("passiu_no_corrent").focus();
			  document.getElementById("passiu_no_corrent").style.border = "1px solid #ff0000";
			   return false;
			} else if( isNaN(passiu_no_corrent) ) {
			  alert("El camp 'Passiu no corrent' ha de ser numèric");
			  document.getElementById("passiu_no_corrent").focus();
			  document.getElementById("passiu_no_corrent").style.border = "1px solid #ff0000";
			   return false;
			} else if( passiu_no_corrent < 0 ) {
			  alert("El camp 'Passiu no corrent' ha de ser positiu");
			  document.getElementById("passiu_no_corrent").focus();
			  document.getElementById("passiu_no_corrent").style.border = "1px solid #ff0000";
			   return false;
			} else if( deutes_llarg == null || deutes_llarg.length == 0 || /^\s+$/.test(deutes_llarg) ) {
			  alert("El camp 'Deutes a llarg termini' és obligatori");
			  document.getElementById("deutes_llarg").focus();
			  document.getElementById("deutes_llarg").style.border = "1px solid #ff0000";
			   return false;
			} else if( isNaN(deutes_llarg) ) {
			  alert("El camp 'Deutes a llarg termini' ha de ser numèric");
			  document.getElementById("deutes_llarg").focus();
			  document.getElementById("deutes_llarg").style.border = "1px solid #ff0000";
			   return false;
			} else if( deutes_llarg < 0 ) {
			  alert("El camp 'Deutes a llarg termini' ha de ser positiu");
			  document.getElementById("deutes_llarg").focus();
			  document.getElementById("deutes_llarg").style.border = "1px solid #ff0000";
			   return false;
			} else if( deutes_llarg_emp == null || deutes_llarg_emp.length == 0 || /^\s+$/.test(deutes_llarg_emp) ) {
			  alert("El camp 'Deudas a largo plazo con empresas del grupo y asociadas' és obligatori");
			  document.getElementById("deutes_llarg_emp").focus();
			  document.getElementById("deutes_llarg_emp").style.border = "1px solid #ff0000";
			   return false;
			} else if( isNaN(deutes_llarg_emp) ) {
			  alert("El camp 'Deutes a ll/t amb empreses del grup' ha de ser numèric");
			  document.getElementById("deutes_llarg_emp").focus();
			  document.getElementById("deutes_llarg_emp").style.border = "1px solid #ff0000";
			   return false;
			} else if( deutes_llarg_emp < 0 ) {
			  alert("El camp 'Deutes a ll/t amb empreses del grup' ha de ser positiu");
			  document.getElementById("deutes_llarg_emp").focus();
			  document.getElementById("deutes_llarg_emp").style.border = "1px solid #ff0000";
			   return false;
			} else if( isNaN(passiu_corrent) ) {
			  alert("El camp 'Passiu corrent' ha de ser numèric");
			  document.getElementById("passiu_corrent").focus();
			  document.getElementById("passiu_corrent").style.border = "1px solid #ff0000";
			   return false;
			} else if( passiu_corrent < 0 ) {
			  alert("El camp 'Passiu corrent' ha de ser positiu");
			  document.getElementById("passiu_corrent").focus();
			  document.getElementById("passiu_corrent").style.border = "1px solid #ff0000";
			   return false;
			} else if( deutes_curt == null || deutes_curt.length == 0 || /^\s+$/.test(deutes_curt) ) {
			  alert("El camp 'Deutes a curt termini' és obligatori");
			  document.getElementById("deutes_curt").focus();
			  document.getElementById("deutes_curt").style.border = "1px solid #ff0000";
			   return false;
			} else if( isNaN(deutes_curt) ) {
			  alert("El camp 'Deutes a curt termini' ha de ser numèric");
			  document.getElementById("deutes_curt").focus();
			  document.getElementById("deutes_curt").style.border = "1px solid #ff0000";
			   return false;
			} else if( deutes_curt < 0 ) {
			  alert("El camp 'Deutes a curt termini' ha de ser positiu");
			  document.getElementById("deutes_curt").focus();
			  document.getElementById("deutes_curt").style.border = "1px solid #ff0000";
			   return false;
			} else if( deutes_curt_emp == null || deutes_curt_emp.length == 0 || /^\s+$/.test(deutes_curt_emp) ) {
			  alert("El camp 'Deutes a c/t amb empreses del grup' és obligatori");
			  document.getElementById("deutes_curt_emp").focus();
			  document.getElementById("deutes_curt_emp").style.border = "1px solid #ff0000";
			   return false;
			} else if( isNaN(deutes_curt_emp) ) {
			  alert("El camp 'Deutes a c/t amb empreses del grup' ha de ser numèric");
			  document.getElementById("deutes_curt_emp").focus();
			  document.getElementById("deutes_curt_emp").style.border = "1px solid #ff0000";
			   return false;
			} else if( deutes_curt_emp < 0 ) {
			  alert("El camp 'Deutes a c/t amb empreses del grup' ha de ser positiu");
			  document.getElementById("deutes_curt_emp").focus();
			  document.getElementById("deutes_curt_emp").style.border = "1px solid #ff0000";
			   return false;
			} else if( (xifra_negocis == null || xifra_negocis.length == 0 || /^\s+$/.test(xifra_negocis))) {
			  alert("El camp 'Import net de la xifra de negocis' és obligatori");
			  document.getElementById("xifra_negocis").focus();
			  document.getElementById("xifra_negocis").style.border = "1px solid #ff0000";
			   return false;
			} else if( isNaN(xifra_negocis) ) {
			  alert("El camp 'Import net de la xifra de negocis' ha de ser numèric");
			  document.getElementById("xifra_negocis").focus();
			  document.getElementById("xifra_negocis").style.border = "1px solid #ff0000";
			   return false;
			} else if((xifra_negocis)<0) {
			  alert("El camp 'Import net de la xifra de negocis' ha de ser positiu");
			  document.getElementById("xifra_negocis").focus();
			  document.getElementById("xifra_negocis").style.border = "1px solid #ff0000";
			   return false;
			} else if (altres_ingressos == null || altres_ingressos.length == 0 || /^\s+$/.test(altres_ingressos)) {
			  alert("El camp 'Altres ingressos d'explotació' és obligatori");
			  document.getElementById("altres_ingressos").focus();
			  document.getElementById("altres_ingressos").style.border = "1px solid #ff0000";
			   return false;
			} else if( isNaN(altres_ingressos) ) {
			  alert("El camp 'Altres ingressos d'explotació' ha de ser numèric");
			  document.getElementById("altres_ingressos").focus();
			  document.getElementById("altres_ingressos").style.border = "1px solid #ff0000";
			   return false;
			} else if((altres_ingressos)<0) {
			  alert("El camp 'Altres ingressos d'explotació' ha de ser positiu");
			  document.getElementById("altres_ingressos").focus();
			  document.getElementById("altres_ingressos").style.border = "1px solid #ff0000";
			   return false;
			} else if (despeses_personal == null || despeses_personal.length == 0 || /^\s+$/.test(despeses_personal)) {
			  alert("El camp 'Despeses de personal' és obligatori");
			  document.getElementById("despeses_personal").focus();
			  document.getElementById("despeses_personal").style.border = "1px solid #ff0000";
			   return false;
			} else if( isNaN(despeses_personal) ) {
			  alert("El camp 'Despeses de personal' ha de ser numèric");
			  document.getElementById("despeses_personal").focus();
			  document.getElementById("despeses_personal").style.border = "1px solid #ff0000";
			   return false;
			} else if((despeses_personal)>0) {
			  alert("El camp 'Despeses de personal' ha de ser negatiu");
			  document.getElementById("despeses_personal").focus();
			  document.getElementById("despeses_personal").style.border = "1px solid #ff0000";
			   return false;   
			} else if( (amortitzacio_immobilitzat == null || amortitzacio_immobilitzat.length == 0 || /^\s+$/.test(amortitzacio_immobilitzat))) {
			  alert("El camp 'Amortització de l'immobilitzat' és obligatori");
			  document.getElementById("amortitzacio_immobilitzat").focus();
			  document.getElementById("amortitzacio_immobilitzat").style.border = "1px solid #ff0000";
			   return false;
			} else if( isNaN(amortitzacio_immobilitzat) ) {
			  alert("El camp 'Amortització de l'immobilitzat' ha de ser numèric");
			  document.getElementById("amortitzacio_immobilitzat").focus();
			  document.getElementById("amortitzacio_immobilitzat").style.border = "1px solid #ff0000";
			   return false;
			} else if((amortitzacio_immobilitzat)>0) {
			  alert("El camp 'Amortització de l'immobilitzat' ha de ser negatiu");
			  document.getElementById("amortitzacio_immobilitzat").focus();
			  document.getElementById("amortitzacio_immobilitzat").style.border = "1px solid #ff0000";
			   return false;
			} else if (despeses_financeres == null || despeses_financeres.length == 0 || /^\s+$/.test(despeses_financeres)) {
			  alert("El camp 'Despeses financeres' és obligatori");
			  document.getElementById("despeses_financeres").focus();
			  document.getElementById("despeses_financeres").style.border = "1px solid #ff0000";
			   return false;
			} else if( isNaN(despeses_financeres) ) {
			  alert("El camp 'Despeses financeres' ha de ser numèric");
			  document.getElementById("despeses_financeres").focus();
			  document.getElementById("despeses_financeres").style.border = "1px solid #ff0000";
			   return false;
			} else if((despeses_financeres)>0) {
			  alert("El camp 'Despeses financeres' ha de ser negatiu");
			  document.getElementById("despeses_financeres").focus();
			  document.getElementById("despeses_financeres").style.border = "1px solid #ff0000";
			   return false;
			} else if( (resultat_abans_impostos == null || resultat_abans_impostos.length == 0 || /^\s+$/.test(resultat_abans_impostos))) {
			  alert("El camp 'Resultat abans d'impostos' és obligatori");
			  document.getElementById("resultat_abans_impostos").focus();
			  document.getElementById("resultat_abans_impostos").style.border = "1px solid #ff0000";
			   return false;
			} else if( isNaN(resultat_abans_impostos) ) {
			  alert("El camp 'Resultat abans d'impostos' ha de ser numèric");
			  document.getElementById("resultat_abans_impostos").focus();
			  document.getElementById("resultat_abans_impostos").style.border = "1px solid #ff0000";
			   return false;
			} else if( (resultat_exercici == null || resultat_exercici.length == 0 || /^\s+$/.test(resultat_exercici))) {
			  alert("El camp 'Resultat de l'exercici' és obligatori");
			  document.getElementById("resultat_exercici").focus();
			  document.getElementById("resultat_exercici").style.border = "1px solid #ff0000";
			   return false;
			} else if( isNaN(resultat_exercici) ) {
			  alert("El camp 'Resultat de l'exercici' ha de ser numèric");
			  document.getElementById("resultat_exercici").focus();
			  document.getElementById("resultat_exercici").style.border = "1px solid #ff0000";
			   return false;
			} else if (total_actiu!=total_passiu){
				alert("La suma dels camps 'Actiu no corrent' i 'Actiu corrent' no és igual a la suma dels camps 'Patrimoni net', 'Passiu no corrent' i 'Passiu corrent'");
				document.getElementById("actiu_no_corrent").focus();
				document.getElementById("actiu_no_corrent").style.border = "1px solid #ff0000";
				document.getElementById("actiu_corrent").style.border = "1px solid #ff0000";
				document.getElementById("patrimoni_net").style.border = "1px solid #ff0000";
				document.getElementById("passiu_no_corrent").style.border = "1px solid #ff0000";
				document.getElementById("passiu_corrent").style.border = "1px solid #ff0000";
				return false;
			}
			<?php
				for($i=1;$i<$compt_anys; $i++){
			?>
				else if(actiu_corrent_<?php echo $i; ?>.length > 0 && (actiu_no_corrent_<?php echo $i; ?>.lenght ==0 || passiu_corrent_<?php echo $i; ?>.length == 0 || passiu_no_corrent_<?php echo $i; ?>.length == 0 || patrimoni_net_<?php echo $i; ?>.lenght == 0 || xifra_negocis_<?php echo $i; ?>.lenght == 0 || altres_ingressos_<?php echo $i; ?>.lenght == 0 || despeses_personal_<?php echo $i; ?>.length == 0 || despeses_financeres_<?php echo $i; ?>.length == 0  ||  amortitzacio_immobilitzat_<?php echo $i; ?>.length == 0 || resultat_abans_impostos_<?php echo $i; ?>.length == 0 || deutors_com_<?php echo $i; ?>.length == 0 || deutes_llarg_<?php echo $i; ?>.length == 0 || deutes_llarg_emp_<?php echo $i; ?>.length == 0 || deutes_curt_<?php echo $i; ?>.length == 0 || deutes_curt_emp_<?php echo $i; ?>.length == 0 || resultat_exercici_<?php echo $i; ?>.length == 0)) {
				   alert("Falten camps per omplir de l'any <?php echo ($any-$i); ?>.");
					if (actiu_no_corrent_<?php echo $i; ?>.length == 0){ 
						document.getElementById("actiu_no_corrent_<?php echo $i; ?>").focus();
						document.getElementById("actiu_no_corrent_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("deutors_com_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("patrimoni_net_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("passiu_no_corrent_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("deutes_llarg_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("deutes_llarg_emp_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("passiu_corrent_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("deutes_curt_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("deutes_curt_emp_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("xifra_negocis_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("altres_ingressos_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("despeses_personal_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("amortitzacio_immobilitzat_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("despeses_financeres_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("resultat_abans_impostos_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("resultat_exercici_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					}
					else if (deutors_com_<?php echo $i; ?>.length == 0){ 
						document.getElementById("deutors_com_<?php echo $i; ?>").focus();
						document.getElementById("deutors_com_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("patrimoni_net_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("passiu_no_corrent_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("deutes_llarg_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("deutes_llarg_emp_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("passiu_corrent_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("deutes_curt_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("deutes_curt_emp_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("xifra_negocis_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("altres_ingressos_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("despeses_personal_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("amortitzacio_immobilitzat_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("despeses_financeres_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("resultat_abans_impostos_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("resultat_exercici_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					}
					else if (patrimoni_net_<?php echo $i; ?>.length == 0){ 
						document.getElementById("patrimoni_net_<?php echo $i; ?>").focus();
						document.getElementById("patrimoni_net_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("passiu_no_corrent_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("deutes_llarg_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("deutes_llarg_emp_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("passiu_corrent_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("deutes_curt_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("deutes_curt_emp_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("xifra_negocis_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("altres_ingressos_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("despeses_personal_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("amortitzacio_immobilitzat_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("despeses_financeres_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("resultat_abans_impostos_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("resultat_exercici_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					}
					else if (passiu_no_corrent_<?php echo $i; ?>.length == 0){ 
						document.getElementById("passiu_no_corrent_<?php echo $i; ?>").focus();
						document.getElementById("passiu_no_corrent_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("deutes_llarg_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("deutes_llarg_emp_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("passiu_corrent_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("deutes_curt_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("deutes_curt_emp_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("xifra_negocis_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("altres_ingressos_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("despeses_personal_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("amortitzacio_immobilitzat_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("despeses_financeres_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("resultat_abans_impostos_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("resultat_exercici_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					}
					else if (deutes_llarg_<?php echo $i; ?>.length == 0){ 
						document.getElementById("deutes_llarg_<?php echo $i; ?>").focus();
						document.getElementById("deutes_llarg_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("deutes_llarg_emp_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("passiu_corrent_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("deutes_curt_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("deutes_curt_emp_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("xifra_negocis_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("altres_ingressos_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("despeses_personal_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("amortitzacio_immobilitzat_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("despeses_financeres_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("resultat_abans_impostos_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("resultat_exercici_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					}
					else if (deutes_llarg_emp_<?php echo $i; ?>.length == 0){ 
						document.getElementById("deutes_llarg_emp_<?php echo $i; ?>").focus();
						document.getElementById("deutes_llarg_emp_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("passiu_corrent_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("deutes_curt_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("deutes_curt_emp_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("xifra_negocis_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("altres_ingressos_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("despeses_personal_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("amortitzacio_immobilitzat_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("despeses_financeres_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("resultat_abans_impostos_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("resultat_exercici_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					}
					else if (passiu_corrent_<?php echo $i; ?>.length == 0){ 
						document.getElementById("passiu_corrent_<?php echo $i; ?>").focus();
						document.getElementById("passiu_corrent_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("deutes_curt_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("deutes_curt_emp_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("xifra_negocis_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("altres_ingressos_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("despeses_personal_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("amortitzacio_immobilitzat_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("despeses_financeres_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("resultat_abans_impostos_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("resultat_exercici_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					}
					else if (deutes_curt_<?php echo $i; ?>.length == 0){ 
						document.getElementById("deutes_curt_<?php echo $i; ?>").focus();
						document.getElementById("deutes_curt_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("deutes_curt_emp_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("xifra_negocis_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("altres_ingressos_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("despeses_personal_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("amortitzacio_immobilitzat_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("despeses_financeres_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("resultat_abans_impostos_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("resultat_exercici_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					}
					else if (deutes_curt_emp_<?php echo $i; ?>.length == 0){ 
						document.getElementById("deutes_curt_emp_<?php echo $i; ?>").focus();
						document.getElementById("deutes_curt_emp_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("xifra_negocis_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("altres_ingressos_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("despeses_personal_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("amortitzacio_immobilitzat_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("despeses_financeres_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("resultat_abans_impostos_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("resultat_exercici_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					}
					else if (xifra_negocis_<?php echo $i; ?>.length == 0){ 
						document.getElementById("xifra_negocis_<?php echo $i; ?>").focus();
						document.getElementById("xifra_negocis_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("altres_ingressos_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("despeses_personal_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("amortitzacio_immobilitzat_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("despeses_financeres_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("resultat_abans_impostos_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("resultat_exercici_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					}
					else if (altres_ingressos_<?php echo $i; ?>.length == 0){ 
						document.getElementById("altres_ingressos_<?php echo $i; ?>").focus();
						document.getElementById("altres_ingressos_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("despeses_personal_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("amortitzacio_immobilitzat_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("despeses_financeres_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("resultat_abans_impostos_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("resultat_exercici_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					}
					else if (despeses_personal_<?php echo $i; ?>.length == 0){ 
						document.getElementById("despeses_personal_<?php echo $i; ?>").focus();
						document.getElementById("despeses_personal_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("amortitzacio_immobilitzat_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("despeses_financeres_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("resultat_abans_impostos_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("resultat_exercici_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					}
					else if (amortitzacio_immobilitzat_<?php echo $i; ?>.length == 0){ 
						document.getElementById("amortitzacio_immobilitzat_<?php echo $i; ?>").focus();
						document.getElementById("amortitzacio_immobilitzat_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("despeses_financeres_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("resultat_abans_impostos_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("resultat_exercici_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					}
					else if (despeses_financeres_<?php echo $i; ?>.length == 0){ 
						document.getElementById("despeses_financeres_<?php echo $i; ?>").focus();
						document.getElementById("despeses_financeres_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("resultat_abans_impostos_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("resultat_exercici_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					}
					else if (resultat_abans_impostos_<?php echo $i; ?>.length == 0){ 
						document.getElementById("resultat_abans_impostos_<?php echo $i; ?>").focus();
						document.getElementById("resultat_abans_impostos_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("resultat_exercici_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					}
					else if (resultat_exercici_<?php echo $i; ?>.length == 0){ 
						document.getElementById("resultat_exercici_<?php echo $i; ?>").focus();
						document.getElementById("resultat_exercici_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					}
				   return false;

				}else if(isNaN(actiu_no_corrent_<?php echo $i; ?>) && actiu_no_corrent_<?php echo $i; ?>!="") {
					  alert("El camp 'Actiu no corrent' ha de ser numèric");
					  document.getElementById("actiu_no_corrent_<?php echo $i; ?>").focus();
					  document.getElementById("actiu_no_corrent_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					   return false;
				} else if( actiu_no_corrent_<?php echo $i; ?> < 0 ) {
					  alert("El camp 'Actiu no corrent' ha de ser positiu");
					  document.getElementById("actiu_no_corrent_<?php echo $i; ?>").focus();
					  document.getElementById("actiu_no_corrent_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					   return false;
				}else if( isNaN(actiu_corrent_<?php echo $i; ?>) && actiu_corrent_<?php echo $i; ?>!="" ) {
					  alert("El camp 'Actiu corrent' ha de ser numèric");
					  document.getElementById("actiu_corrent_<?php echo $i; ?>").focus();
					  document.getElementById("actiu_corrent_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					   return false;
				} else if( actiu_corrent_<?php echo $i; ?> < 0 ) {
					  alert("El camp 'Actiu corrent' ha de ser positiu");
					  document.getElementById("actiu_corrent_<?php echo $i; ?>").focus();
					  document.getElementById("actiu_corrent_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					   return false;
				}else if(isNaN(deutors_com_<?php echo $i; ?>) && deutors_com_<?php echo $i; ?>!="") {
					  alert("El camp 'Deutors i altres comptes a cobrar' ha de ser numèric");
					  document.getElementById("deutors_com_<?php echo $i; ?>").focus();
					  document.getElementById("deutors_com_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					   return false;
				} else if (deutors_com_<?php echo $i; ?> < 0 ) {
					  alert("El camp 'Deutors i altres comptes a cobrar' ha de ser positiu");
					  document.getElementById("deutors_com_<?php echo $i; ?>").focus();
					  document.getElementById("deutors_com_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					   return false;
				} else if( isNaN(patrimoni_net_<?php echo $i; ?>) && patrimoni_net_<?php echo $i; ?>!=""  ) {
					  alert("El camp 'Patrimoni net' ha de ser numèric");
					  document.getElementById("patrimoni_net_<?php echo $i; ?>").focus();
					  document.getElementById("patrimoni_net_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					   return false;
				} /*else if( patrimoni_net_<?php echo $i; ?> < 0 ) {
					  alert("El camp 'Patrimoni net' ha de ser positiu");
					  document.getElementById("patrimoni_net_<?php echo $i; ?>").focus();
					  document.getElementById("patrimoni_net_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					   return false;
				}*/ else if( isNaN(passiu_no_corrent_<?php echo $i; ?>) && passiu_no_corrent_<?php echo $i; ?>!=""  ) {
					  alert("El camp 'Passiu no corrent' ha de ser numèric");
					  document.getElementById("passiu_no_corrent_<?php echo $i; ?>").focus();
					  document.getElementById("passiu_no_corrent_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					   return false;
				} else if( passiu_no_corrent_<?php echo $i; ?> < 0 ) {
					  alert("El camp 'Passiu no corrent' ha de ser positiu");
					  document.getElementById("passiu_no_corrent_<?php echo $i; ?>").focus();
					  document.getElementById("passiu_no_corrent_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					   return false;
				} else if( isNaN(deutes_llarg_<?php echo $i; ?>) && deutes_llarg_<?php echo $i; ?>!=""  ) {
					  alert("El camp 'Deutes a llarg termini' ha de ser numèric");
					  document.getElementById("deutes_llarg_<?php echo $i; ?>").focus();
					  document.getElementById("deutes_llarg_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					   return false;
				} else if( deutes_llarg_<?php echo $i; ?> < 0 ) {
					  alert("El camp 'Deutes a llarg termini' ha de ser positiu");
					  document.getElementById("deutes_llarg_<?php echo $i; ?>").focus();
					  document.getElementById("deutes_llarg_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					   return false;
				} else if( isNaN(deutes_llarg_emp_<?php echo $i; ?>) && deutes_llarg_emp_<?php echo $i; ?>!=""  ) {
					  alert("El camp 'Deutes a ll/t amb empreses del grup' ha de ser numèric");
					  document.getElementById("deutes_llarg_emp_<?php echo $i; ?>").focus();
					  document.getElementById("deutes_llarg_emp_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					   return false;
				} else if( deutes_llarg_emp_<?php echo $i; ?> < 0 ) {
					  alert("El camp 'Deutes a ll/t amb empreses del grup' ha de ser positiu");
					  document.getElementById("deutes_llarg_emp_<?php echo $i; ?>").focus();
					  document.getElementById("deutes_llarg_emp_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					   return false;
				} else if( isNaN(passiu_corrent_<?php echo $i; ?>) && passiu_corrent_<?php echo $i; ?>!="" ) {
					  alert("El camp 'Passiu corrent' ha de ser numèric");
					  document.getElementById("passiu_corrent_<?php echo $i; ?>").focus();
					  document.getElementById("passiu_corrent_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					   return false;
				} else if( passiu_corrent_<?php echo $i; ?> < 0 ) {
					  alert("El camp 'Passiu corrent' ha de ser positiu");
					  document.getElementById("passiu_corrent_<?php echo $i; ?>").focus();
					  document.getElementById("passiu_corrent_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					   return false;
				} else if( isNaN(deutes_curt_<?php echo $i; ?>) && deutes_curt_<?php echo $i; ?>!=""  ) {
					  alert("El camp 'Deutes a curt termini' ha de ser numèric");
					  document.getElementById("deutes_curt_<?php echo $i; ?>").focus();
					  document.getElementById("deutes_curt_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					   return false;
				} else if( deutes_curt_<?php echo $i; ?> < 0 ) {
					  alert("El camp 'Deutes a curt termini' ha de ser positiu");
					  document.getElementById("deutes_curt_<?php echo $i; ?>").focus();
					  document.getElementById("deutes_curt_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					   return false;
				} else if( isNaN(deutes_curt_emp_<?php echo $i; ?>) && deutes_curt_emp_<?php echo $i; ?>!=""  ) {
					  alert("El camp 'Deutes a c/t amb empreses del grup' ha de ser numèric");
					  document.getElementById("deutes_curt_emp_<?php echo $i; ?>").focus();
					  document.getElementById("deutes_curt_emp_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					   return false;
				} else if( deutes_curt_emp_<?php echo $i; ?> < 0 ) {
					  alert("El camp 'Deutes a c/t amb empreses del grup' ha de ser positiu");
					  document.getElementById("deutes_curt_emp_<?php echo $i; ?>").focus();
					  document.getElementById("deutes_curt_emp_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					   return false;
				} else if( isNaN(xifra_negocis_<?php echo $i; ?>) && xifra_negocis_<?php echo $i; ?>!=""  ) {
					  alert("El camp 'Import net de la xifra de negocis' ha de ser numèric");
					  document.getElementById("xifra_negocis_<?php echo $i; ?>").focus();
					  document.getElementById("xifra_negocis_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					   return false;
				} else if( xifra_negocis_<?php echo $i; ?> < 0 ) {
					  alert("El camp 'Import net de la xifra de negocis' ha de ser positiu");
					  document.getElementById("xifra_negocis_<?php echo $i; ?>").focus();
					  document.getElementById("xifra_negocis_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					   return false;
				} else if( isNaN(altres_ingressos_<?php echo $i; ?>) && altres_ingressos_<?php echo $i; ?>!=""  ) {
					  alert("El camp 'Altres ingressos d'explotació' ha de ser numèric");
					  document.getElementById("altres_ingressos_<?php echo $i; ?>").focus();
					  document.getElementById("altres_ingressos_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					   return false;
				} else if( altres_ingressos_<?php echo $i; ?> < 0 ) {
					  alert("El camp 'Altres ingressos d'explotació' ha de ser positiu");
					  document.getElementById("xifra_negocis_<?php echo $i; ?>").focus();
					  document.getElementById("xifra_negocis_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					   return false;
				} else if( isNaN(despeses_personal_<?php echo $i; ?>) && despeses_personal_<?php echo $i; ?>!=""  ) {
					  alert("El camp 'Despeses de personal' ha de ser numèric");
					  document.getElementById("despeses_personal_<?php echo $i; ?>").focus();
					  document.getElementById("despeses_personal_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					   return false;
				} else if((despeses_personal_<?php echo $i; ?>)>0) {
					  alert("El camp 'Despeses de personal' ha de ser negatiu");
					  document.getElementById("despeses_personal_<?php echo $i; ?>").focus();
					  document.getElementById("despeses_personal_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					   return false;   
				} else if( isNaN(amortitzacio_immobilitzat_<?php echo $i; ?>) && amortitzacio_immobilitzat_<?php echo $i; ?>!=""  ) {
					  alert("El camp 'Amortització de l'immobilitzat' ha de ser numèric");
					  document.getElementById("amortitzacio_immobilitzat_<?php echo $i; ?>").focus();
					  document.getElementById("amortitzacio_immobilitzat_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					   return false;
				} else if((amortitzacio_immobilitzat_<?php echo $i; ?>)>0) {
					  alert("El camp 'Amortització de l'immobilitzat' ha de ser negatiu");
					  document.getElementById("amortitzacio_immobilitzat_<?php echo $i; ?>").focus();
					  document.getElementById("amortitzacio_immobilitzat_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					   return false;
				} else if( isNaN(despeses_financeres_<?php echo $i; ?>) && despeses_financeres_<?php echo $i; ?>!=""  ) {
					  alert("El camp 'Despeses financeres' ha de ser numèric");
					  document.getElementById("despeses_financeres_<?php echo $i; ?>").focus();
					  document.getElementById("despeses_financeres_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					   return false;
				} else if((despeses_financeres_<?php echo $i; ?>)>0) {
					  alert("El camp 'Despeses financeres' ha de ser negatiu");
					  document.getElementById("despeses_financeres_<?php echo $i; ?>").focus();
					  document.getElementById("despeses_financeres_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					   return false;
				} else if( isNaN(resultat_abans_impostos_<?php echo $i; ?>) && resultat_abans_impostos_<?php echo $i; ?>!=""  ) {
					  alert("El camp 'Resultat abans d'impostos' ha de ser numèric");
					  document.getElementById("resultat_abans_impostos_<?php echo $i; ?>").focus();
					  document.getElementById("resultat_abans_impostos_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					   return false;
				} else if( isNaN(resultat_exercici_<?php echo $i; ?>) && resultat_exercici_<?php echo $i; ?>!=""  ) {
					  alert("El camp 'Resultat abans d'impostos' ha de ser numèric");
					  document.getElementById("resultat_exercici_<?php echo $i; ?>").focus();
					  document.getElementById("resultat_exercici_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					   return false;
				} else if (actiu_no_corrent_<?php echo $i; ?>.length!=0 && actiu_corrent_<?php echo $i; ?>.length!=0 && passiu_corrent_<?php echo $i; ?>.length!=0 && passiu_no_corrent_<?php echo $i; ?>.length!=0 && patrimoni_net_<?php echo $i; ?>.length!=0 && (total_actiu_<?php echo $i; ?>)!=(total_passiu_<?php echo $i; ?>)){
					alert("La suma dels camps 'Actiu no corrent' i 'Actiu corrent' no és igual a la suma dels camps 'Patrimoni net', 'Passiu no corrent' i 'Passiu corrent'");
					document.getElementById("actiu_no_corrent_<?php echo $i; ?>").focus();
					document.getElementById("actiu_no_corrent_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					document.getElementById("actiu_corrent_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					document.getElementById("patrimoni_net_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					document.getElementById("passiu_no_corrent_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					document.getElementById("passiu_corrent_<?php echo $i; ?>").style.border = "1px solid #ff0000";
				return false;
				}
			<?php } ?>
			var variables_post = "calc=4&sector="+sector+"&illa="+illa+"&formatdades="+formatdades+"&num_ocupats="+num_ocupats+"&num_ocupats_1="+num_ocupats_1+"&num_ocupats_2="+num_ocupats_2+"&num_ocupats_3="+num_ocupats_3+"&num_ocupats_4="+num_ocupats_4+"&&actiu_corrent="+actiu_corrent+"&actiu_corrent_1="+actiu_corrent_1+"&actiu_corrent_2="+actiu_corrent_2+"&actiu_corrent_3="+actiu_corrent_3+"&actiu_corrent_4="+actiu_corrent_4+"&&actiu_no_corrent="+actiu_no_corrent+"&actiu_no_corrent_1="+actiu_no_corrent_1+"&actiu_no_corrent_2="+actiu_no_corrent_2+"&actiu_no_corrent_3="+actiu_no_corrent_3+"&actiu_no_corrent_4="+actiu_no_corrent_4+"&passiu_corrent="+passiu_corrent+"&passiu_corrent_1="+passiu_corrent_1+"&passiu_corrent_2="+passiu_corrent_2+"&passiu_corrent_3="+passiu_corrent_3+"&passiu_corrent_4="+passiu_corrent_4+"&passiu_no_corrent="+passiu_no_corrent+"&passiu_no_corrent_1="+passiu_no_corrent_1+"&passiu_no_corrent_2="+passiu_no_corrent_2+"&passiu_no_corrent_3="+passiu_no_corrent_3+"&passiu_no_corrent_4="+passiu_no_corrent_4+"&patrimoni_net="+patrimoni_net+"&patrimoni_net_1="+patrimoni_net_1+"&patrimoni_net_2="+patrimoni_net_2+"&patrimoni_net_3="+patrimoni_net_3+"&patrimoni_net_4="+patrimoni_net_4+"&xifra_negocis="+xifra_negocis+"&xifra_negocis_1="+xifra_negocis_1+"&xifra_negocis_2="+xifra_negocis_2+"&xifra_negocis_3="+xifra_negocis_3+"&xifra_negocis_4="+xifra_negocis_4+"&altres_ingressos="+altres_ingressos+"&altres_ingressos_1="+altres_ingressos_1+"&altres_ingressos_2="+altres_ingressos_2+"&altres_ingressos_3="+altres_ingressos_3+"&altres_ingressos_4="+altres_ingressos_4+"&despeses_personal="+despeses_personal+"&despeses_personal_1="+despeses_personal_1+"&despeses_personal_2="+despeses_personal_2+"&despeses_personal_3="+despeses_personal_3+"&despeses_personal_4="+despeses_personal_4+"&despeses_financeres="+despeses_financeres+"&despeses_financeres_1="+despeses_financeres_1+"&despeses_financeres_2="+despeses_financeres_2+"&despeses_financeres_3="+despeses_financeres_3+"&despeses_financeres_4="+despeses_financeres_4+"&amortitzacio_immobilitzat="+amortitzacio_immobilitzat+"&amortitzacio_immobilitzat_1="+amortitzacio_immobilitzat_1+"&amortitzacio_immobilitzat_2="+amortitzacio_immobilitzat_2+"&amortitzacio_immobilitzat_3="+amortitzacio_immobilitzat_3+"&amortitzacio_immobilitzat_4="+amortitzacio_immobilitzat_4+"&resultat_abans_impostos="+resultat_abans_impostos+"&resultat_abans_impostos_1="+resultat_abans_impostos_1+"&resultat_abans_impostos_2="+resultat_abans_impostos_2+"&resultat_abans_impostos_3="+resultat_abans_impostos_3+"&resultat_abans_impostos_4="+resultat_abans_impostos_4+"&deutors_com="+deutors_com+"&deutors_com_1="+deutors_com_1+"&deutors_com_2="+deutors_com_2+"&deutors_com_3="+deutors_com_3+"&deutors_com_4="+deutors_com_4+"&deutes_llarg="+deutes_llarg+"&deutes_llarg_1="+deutes_llarg_1+"&deutes_llarg_2="+deutes_llarg_2+"&deutes_llarg_3="+deutes_llarg_3+"&deutes_llarg_4="+deutes_llarg_4+"&deutes_llarg_emp="+deutes_llarg_emp+"&deutes_llarg_emp_1="+deutes_llarg_emp_1+"&deutes_llarg_emp_2="+deutes_llarg_emp_2+"&deutes_llarg_emp_3="+deutes_llarg_emp_3+"&deutes_llarg_emp_4="+deutes_llarg_emp_4+"&deutes_curt="+deutes_curt+"&deutes_curt_1="+deutes_curt_1+"&deutes_curt_2="+deutes_curt_2+"&deutes_curt_3="+deutes_curt_3+"&deutes_curt_4="+deutes_curt_4+"&deutes_curt_emp="+deutes_curt_emp+"&deutes_curt_emp_1="+deutes_curt_emp_1+"&deutes_curt_emp_2="+deutes_curt_emp_2+"&deutes_curt_emp_3="+deutes_curt_emp_3+"&deutes_curt_emp_4="+deutes_curt_emp_4+"&resultat_exercici="+resultat_exercici+"&resultat_exercici_1="+resultat_exercici_1+"&resultat_exercici_2="+resultat_exercici_2+"&resultat_exercici_3="+resultat_exercici_3+"&resultat_exercici_4="+resultat_exercici_4+"&titol_plantilla="+titol_plantilla+"&usu_joomla="+usu_joomla+"";
			ajax_calc(variables_post, calculadora);
	}


//$("#actiu_corrent").val() != ''$("#actiu_no_corrent").val().replace(',','.')passiu_corrent_no_corrent_patrimoni = parseFloat($("#passiu_corrent").val().replace(',','.'))+parseFloat($("#passiu_no_corrent").val().replace(',','.'))+parseFloat($("#patrimoni_net").val().replace(',','.'));
</script>
	
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/5.0.0/normalize.min.css">
    <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" />
    <link rel='stylesheet prefetch' href='//cdnjs.cloudflare.com/ajax/libs/font-awesome/4.6.3/css/font-awesome.min.css'>
    <script src="//ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="//code.jquery.com/ui/1.11.0/jquery-ui.js"></script>
	<script src="//code.jquery.com/jquery-migrate-3.0.0.min.js"></script>
    <link rel="stylesheet" href="//ajax.googleapis.com/ajax/libs/jqueryui/1.8.16/themes/base/jquery-ui.css">
	
    


<style type="text/css">

body {
 /* color: #999;
  font-family:"Raleway";
  padding-top:20px;*/
  font-family: Inter,Arial,sans-serif;
}
a{
	color:#ffa101;
}
a:hover{
	color:#ffa101;
}
section {
  display: flex;
  width:100%;
  /*font-family:"Raleway";*/
}
section > div {
  flex: 1;
  padding: 10px;
}
input[type="radio"] {
  display: none;
  &:not(:disabled) ~ label {
    cursor: pointer;
  }
  &:disabled ~ label {
    color: hsla(150, 5%, 75%, 1);
    border-color: hsla(150, 5%, 75%, 1);
    box-shadow: none;

  }
}
label {
  display: block;
  background: white;
  border: 1px solid #ffa101;
  border-radius: 2px;
  padding: 30px;
  padding-bottom:5px;
  text-align: center;
  /*box-shadow: 0px 3px 10px -2px rgba(161, 170, 166, 0.5);*/
  position: relative;
}

input[type="radio"]:checked + label {
  background: #ffa101;
  color: white;
  border: 1px dashed #ffffff;
}

input[type="radio"]:checked + label::after {
  color: #444444;
  font-family: Inter,Arial,sans-serif;
  border: 1px dashed #ffa101;
  content: "\f00c";
  font-size: 24px;
  position: absolute;
  top: -25px;
  left: 50%;
  transform: translateX(-50%);
  height: 50px;
  width: 50px;
  line-height: 50px;
  text-align: center;
  border-radius: 50%;
  background: white;
  /*box-shadow: 0px 2px 5px -2px rgba(0, 0, 0, 0.25);*/
}

@media only screen and (max-width: 700px) {
  section {
    flex-direction: column;
  }
}

label {
	cursor:pointer;
}
	span  {
		font-size: 15px;
	}
p{
	font-size:15px;
}
.hidden1, .hidden2, .hidden3 {
   z-index: 2;
	position: absolute;
	left: -0;
	background: #fff;
	color: #000;
	/*padding: 20px;
	margin: 10px;*/
    margin-top: 10px;
	margin-top: -10px;
	width: 1140px;
	/*border: 1px dashed #ffa101;*/

}
fieldset p.llegenda {
    font-size: 10px;
    float: left;
    width: 310px;
    text-align: left;
    margin-left: 10px;
	font-weight:normal;
}
fieldset div label{
	border:0px;
	padding:5px;
}
fieldset div label h1{
	border:0px;
	text-align:left;
	font-size: 20px;
}
fieldset{
	border:0px;
}
fieldset legend{
	text-align:left;
}
.forms-inline select, .forms-inline-list select {
    display: inline-block;
    background: #ffffff;
    height: 30px;
    font-size: 15px;
   /* font-family: "Raleway";*/
    border: 1px solid #444;
	color:#999;
}
fieldset p.llegenda {
    font-size: 10px;
    float: left;
    width: 310px;
    text-align: left;
    margin-left: 10px;
    color: #ffa101;
}
fieldset p.llegenda2 {
    font-size: 10px;
    float: right;
    width: 225px;;
    text-align: left;
    color: #ffa101;
}

.forms fieldset {
    width: 1140px;
	padding-left: 0px;
}

.ui-widget-content {
    z-index: 1000;
    position: relative;
    left: 270px;
    top: 140px;
}
.btn:hover {
	color:#fff;
}


/* [Object] Modal
 * =============================== */
.modal {
  opacity: 0;
  visibility: hidden;
  position: fixed;
  top: 0;
  right: 0;
  bottom: 0;
  left: 0;
  text-align: left;
  background: rgba(0,0,0, .9);
  transition: opacity .25s ease;
}

.modal__bg {
  position: absolute;
  top: 0;
  right: 0;
  bottom: 0;
  left: 0;
  cursor: pointer;
}

.modal-state {
  display: none;
}

.modal-state:checked + .modal {
  opacity: 1;
  visibility: visible;
}

.modal-state:checked + .modal .modal__inner {
  top: 0;
}

.modal__inner {
  transition: top .25s ease;
  position: absolute;
  top: -20%;
  right: 0;
  bottom: 0;
  left: 0;
  width: 90%;
  margin: auto;
  overflow: auto;
  background: #fff;
  border-radius: 5px;
  padding: 1em 2em;
  height: 100%;
}

.modal__close {
  position: absolute;
  right: 1em;
  top: 1em;
  width: 1.1em;
  height: 1.1em;
  cursor: pointer;
}

.modal__close:after,
.modal__close:before {
  content: '';
  position: absolute;
  width: 2px;
  height: 1.5em;
  background: #ccc;
  display: block;
  transform: rotate(45deg);
  left: 50%;
  margin: -3px 0 0 -1px;
  top: 0;
}

.modal__close:hover:after,
.modal__close:hover:before {
  background: #aaa;
}

.modal__close:before {
  transform: rotate(-45deg);
}

@media screen and (max-width: 768px) {
	
  .modal__inner {
    width: 90%;
    height: 90%;
    box-sizing: border-box;
  }
}

::-webkit-input-placeholder { /* Chrome/Opera/Safari */
  color: #444;
  font-size:15px;
}
::-moz-placeholder { /* Firefox 19+ */
  color: #444;
  font-size:15px;
}
:-ms-input-placeholder { /* IE 10+ */
  color: #444;
  font-size:15px;
}
:-moz-placeholder { /* Firefox 18- */
  color: #444;
  font-size:15px;
}
	
	.titular{
		/*background-color: #ffa101; */
		border:none;
		border-top: 1px solid #444;
		border-bottom: 1px solid #444; 
		padding:10px; 
		color:#ffa101; 
		text-align: left;
		margin-bottom: 0px;
		width: 1140px;
		font-weight:bold;
	}
	
	.ui-autocomplete {
		margin-top: 230px !important;
	 margin-left:45px !important;
     top: auto !important;
}
	
	
	
	/***modal dialog**/			
			.close {
				background: #fff;
				color: #EA5B0C;
				line-height: 25px;
				border:2px solid #EA5B0C;
				position: absolute;
				right: 10px;
				text-align: center;
				top: 8px;
				width: 27px; height:27px;
				text-decoration: none;
				font-weight: bold;
				border-radius: 50px;
				font-size:12px;

			}
			.close:hover {
				background: #ccc;
				text-decoration:none;
				color:#EA5B0C;
			}
			
			.close2 {
				background: #fff;
				color: #444;
				line-height: 25px;
				border:1px dashed #ccc;
				position: absolute;
				right: -10px;
				text-align: center;
				top: -8px;
				width: 24px;
				text-decoration: none;
				font-weight: bold;
				-webkit-border-radius: 12px;
				-moz-border-radius: 12px;
				border-radius: 12px;
				font-size:12px;

			}
			.close2:hover {
				background: #EA5B0C;
				text-decoration:none;
			}



.modalDialog2 {
	position: absolute;
	/*overflow:scroll;*/
	font-family:Inter,Arial,sans-serif;
	font-size: 15px;
	top: 0px;
	right: 0;
	bottom: 0;
	width:100%;
	/*border: 1px solid #444;*/
	height:2300px;
	background: rgba(255, 255, 255, 1);
	z-index: 99999;
	opacity:0;
	-webkit-transition: opacity 400ms ease-in;
	-moz-transition: opacity 400ms ease-in;
	transition: opacity 400ms ease-in;
	pointer-events: none;
}
.modalDialog2:target {
	opacity:1;
	pointer-events: auto;
}
.modalDialog2 > div {
	width: 250px;
	position: relative;
	margin: 10% auto;
	padding: 0px 0px 13px 0px;
	border-radius: 0px;
	background: #fff;
	border:1px solid #444;
	background: -moz-linear-gradient(#fff, #fff);
	background: -webkit-linear-gradient(#fff, #fff);
	background: -o-linear-gradient(#fff, #fff);
}

.close2 {
	background: #fff;
	color: #444;
	line-height: 25px;
	border:1px dashed #ccc;
	position: absolute;
	right: -10px;
	text-align: center;
	top: -8px;
	width: 24px;
	text-decoration: none;
	font-weight: bold;
	-webkit-border-radius: 12px;
	-moz-border-radius: 12px;
	border-radius: 12px;
	font-size:12px;

}
.close2:hover {
	background: #ffa101;
	text-decoration:none;
}
	
	.boto_taronja{
		display: block;
		border-radius: 100%;
		border: 1px solid #FFA101;
		-webkit-1ox-sizing: border-box;
		-moz-box-sizing: border-box;
		box-sizing: border-box;
		background-color:#ffa101;
		float: left;
		margin-right: 50px;
	}
	.boto_taronja:hover{
		background-color: #444;
		border: 1px solid #444;
	}

.icona1{
	position:relative; 
	background-image: url("img/icona_irating1.png");
	background-repeat: no-repeat;
    background-position-x: center;
    background-position-y: center;

}
.icona2{
	position:relative; 
	background-image: url("img/icona_irating2.png");
	background-repeat: no-repeat;
    background-position-x: center;
    background-position-y: center;

}
.icona3{
	position:relative; 
	background-image: url("img/icona_irating3.png");
	background-repeat: no-repeat;
    background-position-x: center;
    background-position-y: center;

}


</style>
</head>
<body style="padding:0 !important;">

<div style="width:1140px"><section>
<div id="boto_1" style="display: none">
  <input type="radio" id="control_01" name="select" value="1" checked>
  <label for="control_01">
    <h2 id="calc_1">Posicionador de rentabilidad</h2>
    <p>Lorem ipsum dolor sit amet...</p>
  </label>
</div>
<!--<div id="boto_2">
  <input type="radio" id="control_02" name="select" value="2">
  <label for="control_02">
    <h2 id="calc_2">Calculadora de productividad</h2>
    <p>Lorem ipsum dolor sit amet...</p>
  </label>
</div>
<div id="boto_3">
  <input type="radio" id="control_03" name="select" value="3">
  <label for="control_03">
    <h2  id="calc_3">Marcador de equilibrio financiero</h2>
    <p>Lorem ipsum dolor sit amet...</p>
  </label>
</div>-->

  </section>
  </div>
  <center><p><section id="contingut_1" class="hidden1" style="padding-top: 0px; padding-bottom:10px;padding-left:0px; padding-right:0px;">
  <div style=" width:1140px; text-align:center; padding:0px;">
        
        <section>
            
			<form method="post" name="form_impulsa" class="forms forms-inline-list" style="margin-top:0px" ><!-- action="resultats.php" onSubmit="return validacio_formulari();"-->
	   		 <input type="hidden" name="calculadora1" id="calculadora1" value="0">
             <input type="hidden" name="calculadora2" id="calculadora2" value="0">
             <input type="hidden" name="calculadora3" id="calculadora3" value="0">
              <fieldset>
			  <div class="titular" style="border-bottom:none;">Material necessari <span style="float:right; font-size:18px;">Temps estimat</span></div>
			  <div style=" border:0px dotted #ccc; padding:5px; padding-bottom: 25px; border-top: none; border-bottom:1px solid #444;"> 
			  <span style="float:left";>&nbsp;Balanç i compte de pèrdues i guanys (caselles del models oficials pime, abreujat o normal)</span>
			  <span style="float:right;">10 minuts&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
				</div>
				<br/><br/><br/>
			  
                <div class="titular">Dades bàsiques</div>
                <div style=" border:0px dotted #ccc; padding:5px; padding-bottom: 25px; border-top: none; margin-left:3%; margin-top:10px;"> 
					
					
                  <label><span class="width-20">Codi CNAE</span>
                  <input name="sector" id="sector" class="width-40" type="text" placeholder="Introdueixi paraula clau o codi" tabindex="1" style="font-size: 15px;" value="<?php echo $cnae; ?>" >
                  <p class="llegenda">Casella 02001</p></label>
			   	  <label><span class="width-20">Seu social</span>
                          <select name="illa" id="illa" class="width-40" tabindex="2"  style="color:#444; font-family: Inter,Arial,sans-serif;">
						    <option value="" <?php if($illa=="") echo "selected"; ?> style="color:#999;">Triar una opció</option> 
                            <option value="2" <?php if($illa==2) echo "selected"; ?> style="color:#444;">Mallorca</option> 
							<option value="3" <?php if($illa==3) echo "selected"; ?> style="color:#444;">Menorca</option> 
							<option value="4" <?php if($illa==4) echo "selected"; ?> style="color:#444;">Eivissa</option> 
							<option value="5" <?php if($illa==5) echo "selected"; ?> style="color:#444;">Formentera</option> 
                          </select>
                  </label> 
               
                  <label><span class="width-20">Unitat de mesura</span>
                          <select name="format-dades" id="format-dades" class="width-40" tabindex="3" style="color:#444; font-family: Inter,Arial,sans-serif;">
						    <option value="" <?php if($mesura=="") echo "selected"; ?> style="color:#999;">Triar una opció</option> 
						    <option value="1" <?php if($mesura==1) echo "selected"; ?> style="color:#444;">En euros</option> 
                            <option value="2" <?php if($mesura==2) echo "selected"; ?> style="color:#444;">En milers d'euros</option> 
							<option value="3" <?php if($mesura==3) echo "selected"; ?> style="color:#444;">En milions d'euros</option> 
                          </select>
                  <p class="llegenda">Segons les caselles 09001, 09002 o 09003<br>[No introduir punts de milers]</p></label><br/><br/>
					<label style="padding-top: 0px; padding-bottom: 0px;">
                    <p class="llegenda2" style="float:right; color:#ccc; height:10px; width:810px; padding-top:8px; margin-bottom:15px;">
                    <span style="margin-right:65px; color:#ffa101; padding-top:0px;"><?php echo $any; ?><sup>(1)</sup></span>
					<?php 
					for($i=1;$i<4;$i++){
						echo '<span style="margin-right:74px; color:#444; padding-top:0px;">'.($any-$i).'</span>';
					}
					?>
                    <span style="margin-right:32px;color:#444; padding-top:0px;"><?php echo $any-4; ?></span>
                    </span>
                    <span style="color:#ffa101; font-size: 11px;"></span>
                    </p></label>
					<label id="camp_num_ocupats"><span class="width-20">Treballadors en plantilla</span><input type="text" name="num_ocupats" id="num_ocupats" class="width-40" onkeypress="return permite(event, 'num')" style="width:120px; margin-right:5px;" tabindex="4" value="<?php echo $treballadors_1; ?>"/>
                    <?php
						for($i=1;$i<$compt_anys; $i++){
							echo '<input type="text" name="num_ocupats_'.$i.'" id="num_ocupats_'.$i.'" class="width-40" onkeypress="return permite(event, \'num\')" style="width:120px; margin-right:5px" tabindex="'.(18*$i+4).'" value="'.${"treballadors_".($i+1)}.'"/>';
						}
					?>
                           <p class="llegenda2">Suma de las caselles 04001 y 04002</p> 
                    </label>
                </div> 
         
				  
              </fieldset>

              <fieldset>
                  <div class="titular">Dades financeres</div>
                  <div style=" border:0px dotted #ccc; padding:5px; padding-bottom: 20px; border-top: none; margin-left:3%;">
                      

                    <label style="padding-top: 0px; padding-bottom: 0px;"><h1 style="font-size:17px; color:#ffa101;">Del balanç</h1> 
                    <p class="llegenda2" style="float:right; color:#ccc; height:10px; width:810px; padding-top:8px; margin-bottom:15px;">
                    <span style="margin-right:65px; color:#ffa101; padding-top:0px;"><?php echo $any; ?><sup>(1)</sup></span>
					<?php 
					for($i=1;$i<4;$i++){
						echo '<span style="margin-right:74px; color:#444; padding-top:0px;">'.($any-$i).'</span>';
					}
					?>
                    <span style="margin-right:32px;color:#444; padding-top:0px;"><?php echo $any-4; ?></span>
                    </span>
                    <span style="color:#ffa101; font-size: 11px; padding-top:0px;">Casella</span>
                    </p></label>                       
                    <label id="camp_actiu_no_corrent"><span class="width-20">Actiu no corrent</span><input type="text" name="actiu_no_corrent" id="actiu_no_corrent" class="width-40" onkeypress="return permite(event, 'num')" style="width:120px; margin-right:5px;" tabindex="5" value="<?php echo $actiu_no_corrent_1; ?>"/>
                    <?php
						for($i=1;$i<$compt_anys; $i++){
							echo '<input type="text" name="actiu_no_corrent_'.$i.'" id="actiu_no_corrent_'.$i.'" class="width-40" onkeypress="return permite(event, \'num\')" style="width:120px; margin-right:5px" tabindex="'.(18*$i+5).'" value="'.${"actiu_no_corrent_".($i+1)}.'"/>';
						}
					?>
                           <p class="llegenda2">11000</p> 
                    </label>                
                    <label id="camp_actiu_corrent"><span class="width-20">Actiu corrent</span><input type="text" name="actiu_corrent" id="actiu_corrent" class="width-40" onkeypress="return permite(event, 'num')" style="width:120px; margin-right:5px;" tabindex="6" value="<?php echo $actiu_corrent_1; ?>"/>
                    <?php
						for($i=1;$i<$compt_anys; $i++){
							echo '<input type="text" name="actiu_corrent_'.$i.'" id="actiu_corrent_'.$i.'" class="width-40" onkeypress="return permite(event, \'num\')" style="width:120px; margin-right:5px" tabindex="'.(18*$i+6).'" value="'.${"actiu_corrent_".($i+1)}.'"/>';
						}
					?>
                           <p class="llegenda2">12000</p> 
                    </label>
					
                    <label id="camp_deutors_com"><span class="width-20">Deutors i altres comptes a cobrar</span><input type="text" name="deutors_com" id="deutors_com" class="width-40" onkeypress="return permite(event, 'num')" style="width:120px; margin-right:5px;" tabindex="7" value="<?php echo $deutors_com_1; ?>"/>
                    <?php
						for($i=1;$i<$compt_anys; $i++){
							echo '<input type="text" name="deutors_com_'.$i.'" id="deutors_com_'.$i.'" class="width-40" onkeypress="return permite(event, \'num\')" style="width:120px; margin-right:5px" tabindex="'.(18*$i+7).'" value="'.${"deutors_com_".($i+1)}.'"/>';
						}
					?>
                           <p class="llegenda2">12300</p>
                    </label>
                    
                    <label id="camp_patrimoni_net"><span class="width-20">Patrimoni net</span><input type="text" name="patrimoni_net" id="patrimoni_net" class="width-40" onkeypress="return permite(event, 'num')" style="width:120px; margin-right:5px;" tabindex="8" value="<?php echo $patrimoni_net_1; ?>"/>
                    <?php
						for($i=1;$i<$compt_anys; $i++){
							echo '<input type="text" name="patrimoni_net_'.$i.'" id="patrimoni_net_'.$i.'" class="width-40" onkeypress="return permite(event, \'num\')" style="width:120px; margin-right:5px" tabindex="'.(18*$i+8).'" value="'.${"patrimoni_net_".($i+1)}.'"/>';
						}
					?>
                            <p class="llegenda2">20000</p>
                    </label>
                    <label id="camp_passiu_no_corrent"><span class="width-20">Passiu no corrent</span><input type="text" name="passiu_no_corrent" id="passiu_no_corrent" class="width-40" onkeypress="return permite(event, 'num')" style="width:120px; margin-right:5px;" tabindex="9" value="<?php echo $passiu_no_corrent_1; ?>"/>
                    <?php
						for($i=1;$i<$compt_anys; $i++){
							echo '<input type="text" name="passiu_no_corrent_'.$i.'" id="passiu_no_corrent_'.$i.'" class="width-40" onkeypress="return permite(event, \'num\')" style="width:120px; margin-right:5px" tabindex="'.(18*$i+9).'" value="'.${"passiu_no_corrent_".($i+1)}.'"/>';
						}
					?>
                           <p class="llegenda2">31000</p> 
                    </label>
				
                    <label id="camp_deutes_llarg"><span class="width-20">Deutes a llarg termini</span><input type="text" name="deutes_llarg" id="deutes_llarg" class="width-40" onkeypress="return permite(event, 'num')" style="width:120px; margin-right:5px;" tabindex="10" value="<?php echo $deutes_llarg_1; ?>"/>
                    <?php
						for($i=1;$i<$compt_anys; $i++){
							echo '<input type="text" name="deutes_llarg_'.$i.'" id="deutes_llarg_'.$i.'" class="width-40" onkeypress="return permite(event, \'num\')" style="width:120px; margin-right:5px" tabindex="'.(18*$i+10).'" value="'.${"deutes_llarg_".($i+1)}.'"/>';
						}
					?>
                           <p class="llegenda2">31200</p> 
                    </label>
				
                    <label id="camp_deutes_llarg_emp"><span class="width-20" style="letter-spacing: -0.2">Deutes a ll/t amb empreses del grup</span><input type="text" name="deutes_llarg_emp" id="deutes_llarg_emp" class="width-40" onkeypress="return permite(event, 'num')" style="width:120px; margin-right:5px;" tabindex="11" value="<?php echo $deutes_llarg_emp_1; ?>"/>
                    <?php
						for($i=1;$i<$compt_anys; $i++){
							echo '<input type="text" name="deutes_llarg_emp_'.$i.'" id="deutes_llarg_emp_'.$i.'" class="width-40" onkeypress="return permite(event, \'num\')" style="width:120px; margin-right:5px" tabindex="'.(18*$i+11).'" value="'.${"deutes_llarg_emp_".($i+1)}.'"/>';
						}
					?>
                           <p class="llegenda2">31300</p> 
                    </label>
				
                    <label id="camp_passiu_corrent"><span class="width-20">Passiu corrent</span><input type="text" name="passiu_corrent" id="passiu_corrent" class="width-40" onkeypress="return permite(event, 'num')" style="width:120px; margin-right:5px;" tabindex="12" value="<?php echo $passiu_corrent_1; ?>"/>
                    <?php
						for($i=1;$i<$compt_anys; $i++){
							echo '<input type="text" name="passiu_corrent_'.$i.'" id="passiu_corrent_'.$i.'" class="width-40" onkeypress="return permite(event, \'num\')" style="width:120px; margin-right:5px" tabindex="'.(18*$i+12).'" value="'.${"passiu_corrent_".($i+1)}.'"/>';
						}
					?>
                           <p class="llegenda2">32000</p>  
                    </label>
				
                    <label id="camp_deutes_curt"><span class="width-20">Deutes a curt termini</span><input type="text" name="deutes_curt" id="deutes_curt" class="width-40" onkeypress="return permite(event, 'num')" style="width:120px; margin-right:5px;" tabindex="13" value="<?php echo $deutes_curt_1; ?>"/>
                    <?php
						for($i=1;$i<$compt_anys; $i++){
							echo '<input type="text" name="deutes_curt_'.$i.'" id="deutes_curt_'.$i.'" class="width-40" onkeypress="return permite(event, \'num\')" style="width:120px; margin-right:5px" tabindex="'.(18*$i+13).'" value="'.${"deutes_curt_".($i+1)}.'"/>';
						}
					?>
                           <p class="llegenda2">32300</p> 
                    </label>
				
                    <label id="camp_deutes_curt_emp"><span class="width-20">Deutes a c/t amb empreses del grup</span><input type="text" name="deutes_curt_emp" id="deutes_curt_emp" class="width-40" onkeypress="return permite(event, 'num')" style="width:120px; margin-right:5px;" tabindex="14" value="<?php echo $deutes_curt_emp_1; ?>"/>
                    <?php
						for($i=1;$i<$compt_anys; $i++){
							echo '<input type="text" name="deutes_curt_emp_'.$i.'" id="deutes_curt_emp_'.$i.'" class="width-40" onkeypress="return permite(event, \'num\')" style="width:120px; margin-right:5px" tabindex="'.(18*$i+14).'" value="'.${"deutes_curt_emp_".($i+1)}.'"/>';
						}
					?>
                           <p class="llegenda2">32400</p> 
                    </label>
                    
					<br><br><hr id="camp_hr">
					<label id="camp_perdues_guanys" style="padding-top: 0px; padding-bottom: 0px;"><h1 style="font-size:17px; color:#ffa101;">Del compte de pèrdues i guanys</h1></label>
					
	 				<label id="camp_xifra_negocis"><span class="width-20">Import net de la xifra de negocis</span><input type="text" name="xifra_negocis" id="xifra_negocis" class="width-40" onkeypress="return permite(event, 'num')" style="width:120px; margin-right:5px;" tabindex="15" value="<?php echo $xifra_negocis_1; ?>"/>
                    <?php
						for($i=1;$i<$compt_anys; $i++){
							echo '<input type="text" name="xifra_negocis_'.$i.'" id="xifra_negocis_'.$i.'" class="width-40" onkeypress="return permite(event, \'num\')" style="width:120px; margin-right:5px"tabindex="'.(18*$i+15).'" value="'.${"xifra_negocis_".($i+1)}.'"/>';
						}
					?>
                           <p class="llegenda2">40100</p> 
                    </label>
                    <label id="camp_altres_ingressos"><span class="width-20">Altres ingressos d'explotació</span><input type="text" name="altres_ingressos" id="altres_ingressos" class="width-40" onkeypress="return permite(event, 'num')" style="width:120px; margin-right:5px;" tabindex="16" value="<?php echo $altres_ingresos_1; ?>"/>
                    <?php
						for($i=1;$i<$compt_anys; $i++){
							echo '<input type="text" name="altres_ingressos_'.$i.'" id="altres_ingressos_'.$i.'" class="width-40" onkeypress="return permite(event, \'num\')" style="width:120px; margin-right:5px" tabindex="'.(18*$i+16).'" value="'.${"altres_ingresos_".($i+1)}.'"/>';
						}
					?>
                           <p class="llegenda2">40500</p> 
                    </label>
                    <label id="camp_despeses_personal"><span class="width-20">Despeses de personal</span><input type="text" name="despeses_personal" id="despeses_personal" class="width-40" onkeypress="return permite(event, 'num')" style="width:120px; margin-right:5px;" tabindex="17" value="<?php echo $despeses_personal_1; ?>"/>
                    <?php
						for($i=1;$i<$compt_anys; $i++){
							echo '<input type="text" name="despeses_personal_'.$i.'" id="despeses_personal_'.$i.'" class="width-40" onkeypress="return permite(event, \'num\')" style="width:120px; margin-right:5px" tabindex="'.(18*$i+17).'" value="'.${"despeses_personal_".($i+1)}.'"/>';
						}
					?>
                           <p class="llegenda2" style="margin-bottom:0px;">40600 <br>[Xifres amb signe negatiu]</p> 
                    </label>
                    <label id="camp_amortitzacio_immobilitzat"><span class="width-20">Amortització de l'immobilitzat</span><input type="text" name="amortitzacio_immobilitzat" id="amortitzacio_immobilitzat" class="width-40" onkeypress="return permite(event, 'num')" style="width:120px; margin-right:5px;" tabindex="18" value="<?php echo $amort_immo_1; ?>"/>
                    <?php
						for($i=1;$i<$compt_anys; $i++){
							echo '<input type="text" name="amortitzacio_immobilitzat_'.$i.'" id="amortitzacio_immobilitzat_'.$i.'" class="width-40" onkeypress="return permite(event, \'num\')" style="width:120px; margin-right:5px" tabindex="'.(18*$i+18).'" value="'.${"amort_immo_".($i+1)}.'"/>';
						}
					?>
                         <p class="llegenda2" style="margin-bottom:0px;">40800 <br>[Xifres amb signe negatiu]</p> 
                    </label>
                    <label id="camp_despeses_financeres"><span class="width-20">Despeses financeres</span><input type="text" name="despeses_financeres" id="despeses_financeres" class="width-40" onkeypress="return permite(event, 'num')" style="width:120px; margin-right:5px;" tabindex="19" value="<?php echo $despeses_financeres_1; ?>"/>
                    <?php
						for($i=1;$i<$compt_anys; $i++){
							echo '<input type="text" name="despeses_financeres_'.$i.'" id="despeses_financeres_'.$i.'" class="width-40" onkeypress="return permite(event, \'num\')" style="width:120px; margin-right:5px" tabindex="'.(18*$i+19).'" value="'.${"despeses_financeres_".($i+1)}.'"/>';
						}
					?>
                           <p class="llegenda2" style="margin-bottom:0px;">41500 <br>[Xifres amb signe negatiu]</p> 
                    </label>
                    <label id="camp_resultat_abans_impostos"><span class="width-20">Resultat abans d'impostos</span><input type="text" name="resultat_abans_impostos" id="resultat_abans_impostos" class="width-40" onkeypress="return permite(event, 'num')" style="width:120px; margin-right:5px;" tabindex="20" value="<?php echo $resultat_1; ?>"/>
                    <?php
						for($i=1;$i<$compt_anys; $i++){
							echo '<input type="text" name="resultat_abans_impostos_'.$i.'" id="resultat_abans_impostos_'.$i.'" class="width-40" onkeypress="return permite(event, \'num\')" style="width:120px; margin-right:5px" tabindex="'.(18*$i+20).'" value="'.${"resultat_".($i+1)}.'"/>';
						}
					?>
                           <p class="llegenda2">49300</p> 
                    </label>
                    <label id="camp_resultat_exercici"><span class="width-20">Resultat de l'exercici</span><input type="text" name="resultat_exercici" id="resultat_exercici" class="width-40" onkeypress="return permite(event, 'num')" style="width:120px; margin-right:5px;" tabindex="21" value="<?php echo $resultat_exercici_1; ?>"/>
                    <?php
						for($i=1;$i<$compt_anys; $i++){
							echo '<input type="text" name="resultat_exericici_'.$i.'" id="resultat_exercici_'.$i.'" class="width-40" onkeypress="return permite(event, \'num\')" style="width:120px; margin-right:5px" tabindex="'.(18*$i+21).' "value="'.${"resultat_exercici_".($i+1)}.'"/>';
						}
					?>
                           <p class="llegenda2">49500</p> 
                           <span class="title-petit" style="font-size:11px; padding-left:265px"><sup>(1)</sup> Si no es desitja visualitzar l'evolució temporal dels resultats, pot omplir-se únicament aquesta columna.</span>
                    </label>
				
					
					<!--<span class="title-petit" style="color:#cccccc; font-weight:normal;float: left;padding: 10px;margin-left: -10px; margin-top:20px;">
                      (*)  No utilizar '.' para separador de miles.
                       
                    </span>-->
					
                  </div>
	  <br/>
	       	  
			  <fieldset>
                <div class="titular">Guardar totes les dades [opcional]</div>
				<div style=" border:0px dotted #ccc; padding:5px; padding-bottom: 20px; border-top: none; margin-left:3%; margin-top:10px;">
				<span class="width-20">&nbsp;</span>
			      	<span class="width-50" style="color:#ffa101; font-size: 10px; float: left !important; text-align:left; line-height:1.2em">Es pot posar un títol a aquest formulari si es desitja recuperar com a plantilla per a propers autodiagnòstics. i|rating permet guardar fins a 5 plantilles diferents per usuari a cada microaplicació.</span> <br/><br/>
					<label>
						<span class="width-20">Títol de la plantilla</span>
                  		<input name="titol_plantilla" id="titol_plantilla" class="width-40" type="text" placeholder="" tabindex="1" style="font-size: 15px; <?php if (count($array_plantilles)>=5) echo "background-color:#eee;"; ?>" value="" <?php if (count($array_plantilles)>=5) echo "disabled"; ?> > 
						<input type="hidden" name="usu_joomla" id="usu_joomla" value="<?php echo $usu_joomla; ?>" />
						<input type="button" value="Gestionar plantillas" class="btn width-10" style="margin-left: -100px; <?php if (count($array_plantilles)==0) echo "display:none;" ?>" onclick="$('#modal_sense')[0].click();" />
						<?php if (count($array_plantilles)>=5) { ?> 
						<span class="title-petit" style="font-size:11px; padding-left:265px; color:#f00;">* Límit de plantilles assolit. Cal eliminar-ne alguna abans de generar-ne una de nova.</span>
						<?php } ?>
					</label>
				</div>
	  		  </fieldset>
					 <hr id="camp_hr" style="margin-top: 50px; margin-bottom: 10px;">
				 	<span class="width-20" style="margin-left: 300px;font-size: 14px;">Accedeix als resultats:</span><br/>
	  				<center>
						<table style="text-align: center; color:#ffa101; width: 50%; margin-left: 60px;">
							<tr>
								<td style="text-align: center; width: 33%;">
									<a href="#" id="boto_calc1" class="boto_taronja icona1" style="width: 45px; height: 45px; margin-left: 35%;" onclick="validacio_formulari(1);"></a>
								</td>
								<td style="text-align: center; width: 33%;">
									<a href="#" id="boto_calc2" class="boto_taronja icona2" style="width: 45px; height: 45px; margin-left: 35%;" onclick="validacio_formulari(2);"></a>
								</td>
								<td style="text-align: center; width: 33%;">
									<a href="#" id="boto_calc3" class="boto_taronja icona3" style="width: 45px; height: 45px; margin-left: 35%;" onclick="validacio_formulari(3);"></a>
								</td>
							</tr>
							<tr>
								<td>POSICIONADOR<br/>DE RENDIBILITAT</td>
								<td>CALCULADORA<br/>DE PRODUCTIVITAT</td>
								<td>MARCADOR<br/>D'EQUILIBRI FINANCER</td>
							</tr>
						</table>
					</center>
                  
              </fieldset>
          </form>



        </section>
	

    </div>
 
    </section></p></center>
   

		
	<a href="#openModal_sense" id="modal_sense" style="display:none;">sense</a> 
	<div id="openModal_sense" class="modalDialog2">
		<div style="width:405px">
				<a href="#close" title="Close" class="close">X</a>
			<center>
				<p style="color:#444; padding:5px; margin-bottom:10px; text-align: center; font-weight:bold;">
					 <br/>Recuperar formulari
				</p>
			</center>
			<div style="padding:10px; padding-top: 0px; font-style: italic; font-size: 12px;">A continuació es mostren els formularis guardats. Es poden recuperar (o eliminar, si no es necessiten) o accedir a un nou formulari en blanc. 
			</div>
			<?php for($i=0; $i<count($array_plantilles); $i++){ ?>
					<p style="padding-left: 30px;" class="event_desc">
						<span style="padding-right: 10px;"><span style="color: #ffa101;">•      </span><?php echo $array_plantilles[$i]["titol_plantilla"]; ?>    </span>
						<span style="float: right; margin-right: 15px;"><input type="button" class="btn" value="Recuperar" style="text-transform: capitalize" onclick="recupera_form(<?php echo $array_plantilles[$i]["id"]; ?>)"/>
						<img class="btn2" src="img/delete_icon.png" style="padding: 3.4px;" onclick="ajax_elimina_plantilla(<?php echo $array_plantilles[$i]["id"]; ?>,'_total')" /></span>
			</p>
			<?php } ?>
			<hr/>
			
					<p style="padding-left: 30px;" class="event_desc">
						<span style="padding-right: 10px;"><span style="color: #ffa101;">•      </span>Formulari en blanc</span>
						<span style="float: right; margin-right: 50.5px;"><input type="button" class="btn" value="Iniciar" style="text-transform: capitalize; width: 107.43px;" onClick="document.location.href='formulari_conjunt_ca_2023.php?usjml=<?php echo $usu_joomla; ?>&conjunt=1&form=blanc';" /></span>
					</p>
		</div>
	</div> 
</body>
<script type="text/javascript">

$(document).ready(function(){
	var hidden2 = $('.hidden2');
	var hidden1 = $('.hidden1');
	var hidden3 = $('.hidden3');
	var calculadora1,calculadora2,calculadora3;
	calculadora2 = 1;
	/*$('#camp_actiu_corrent').hide();
	$('#camp_actiu_no_corrent').hide();
	$('#camp_patrimoni_net').hide();
		$('#camp_xifra_negocis').hide();
		$('#camp_altres_ingressos').hide();*/
	/*$('#camp_despeses_personal').hide();
	$('#camp_amortitzacio_immobilitzat').hide();
	$('#camp_resultat_abans_impostos').css('top','-15px');*/
	
	//hidden1.animate({"left":"0px"}, "slow").addClass('visible');
	$('#calc_1').css('color','white');
	$('#calculadora1').val('0');
	$('#calculadora2').val('1');
	$('#calculadora3').val('0');
	
	/*$('#control_01').click(function(){
		$('#calculadora1').val('1');
		$('#calculadora2').val('0');
		$('#calculadora3').val('0');
		$('#calc_1').css('color','white');
		$('#calc_2').css('color','#ffa101');
		$('#calc_3').css('color','#ffa101');
		
		hidden1.animate({"left":"-2000px"}, "fast").removeClass('visible');
		hidden1.animate({"left":"0px"}, "slow").addClass('visible');
		hidden3.animate({"left":"-2000px"}, "fast").removeClass('visible');
		$('label').show();
		$('label').css('top','0px');
		$('#camp_hr').show();

		$('#camp_actiu_corrent').hide();
		$('#camp_actiu_no_corrent').hide();
		$('#camp_despeses_personal').hide();
		$('#camp_amortitzacio_immobilitzat').hide();
		$('#camp_resultat_abans_impostos').css('top','-15px');
    });
	$('#control_02').click(function(){
		$('#calculadora1').val('0');
		$('#calculadora2').val('1');
		$('#calculadora3').val('0');
		$('label').css('top','0px');
		$('#calc_2').css('color','white');
		$('#calc_1').css('color','#ffa101');
		$('#calc_3').css('color','#ffa101');
		$('#camp_despeses_financeres').css('top','-15px');
		$('#camp_amortitzacio_immobilitzat').css('top','-30px');
		$('#camp_resultat_abans_impostos').css('top','-45px');

		hidden1.animate({"left":"-2000px"}, "fast").removeClass('visible');
		hidden1.animate({"left":"0px"}, "slow").addClass('visible');
		hidden3.animate({"left":"-2000px"}, "fast").removeClass('visible');
		$('label').show();
		$('#camp_hr').show();
		$('#camp_actiu_corrent').hide();
		$('#camp_actiu_no_corrent').hide();
		$('#camp_xifra_negocis').hide();
		$('#camp_altres_ingressos').hide();
    });
	$('#control_03').click(function(){
		$('#calculadora1').val('0');
		$('#calculadora2').val('0');
		$('#calculadora3').val('1');
		$('#calc_3').css('color','white');
		$('#calc_2').css('color','#ffa101');
		$('#calc_1').css('color','#ffa101');
		$('label').css('top','0px');
		hidden1.animate({"left":"-2000px"}, "fast").removeClass('visible');
		hidden1.animate({"left":"0px"}, "slow").addClass('visible');
		hidden3.animate({"left":"-2000px"}, "fast").removeClass('visible');
		$('label').show();
	
		$('#camp_total_actiu').hide();
		$('#camp_despeses_personal').hide();
		$('#camp_despeses_financeres').hide();
		$('#camp_amortitzacio_immobilitzat').hide();
		$('#camp_resultat_abans_impostos').hide();
		$('#camp_perdues_guanys').hide();
		$('#camp_hr').hide();
		
    });*/
});


$(function() {
        
        var cnae = [
		<?php
		for($i=0;$i<count($array_dades);$i++){
			
			if($i<(count($array_dades)-1)){
				echo '{
					"id": "'.str_pad($array_dades[$i]['CODI'], 4,0, STR_PAD_LEFT).'",
					"value": "'.str_pad($array_dades[$i]['CODI'], 4,0, STR_PAD_LEFT).' - '.html_entity_decode($array_dades[$i]['NOM_CNAE_CAT']).'",
					"label": "'.str_pad($array_dades[$i]['CODI'], 4,0, STR_PAD_LEFT).' - '.html_entity_decode($array_dades[$i]['NOM_CNAE_CAT']).'"
				},';
			}else{
				echo '{
					"id": "'.str_pad($array_dades[$i]['CODI'], 4,0, STR_PAD_LEFT).'",
					"value": "'.str_pad($array_dades[$i]['CODI'], 4,0, STR_PAD_LEFT).' - '.html_entity_decode($array_dades[$i]['NOM_CNAE_CAT']).'",
					"label": "'.str_pad($array_dades[$i]['CODI'], 4,0, STR_PAD_LEFT).' - '.html_entity_decode($array_dades[$i]['NOM_CNAE_CAT']).'"
				}';
			}
		}
	  ?>
    
];
    var tags = [<?php
		for($i=0;$i<count($array_dades);$i++){
			
			if($i<(count($array_dades)-1)){
				echo '"'.str_pad($array_dades[$i]['CODI'], 4,0, STR_PAD_LEFT).' - '.html_entity_decode($array_dades[$i]['NOM_CNAE_CAT']).'",';
			}else{
				echo '"'.str_pad($array_dades[$i]['CODI'], 4,0, STR_PAD_LEFT).' - '.html_entity_decode($array_dades[$i]['NOM_CNAE_CAT']).'"';
			}
		}
	  ?>];
	  
	function isANumber(str){
	  return !/\D/.test(str);
	}
    $("#sector").autocomplete({
        //source: cnae,
		
		source: function( request, response ) {
          
		  if(isANumber(request.term)){
			  var matcher = new RegExp( "^" + $.ui.autocomplete.escapeRegex( request.term ), "i" );
			  var resultat = response( $.grep( cnae, function(item){
				  return matcher.test(item.id);
			  }) );
		  }else{
			  var matcher = new RegExp($.ui.autocomplete.escapeRegex( request.term ), "i" );
			  var resultat = response( $.grep( tags, function(item){
				  return matcher.test(item);
			  }) );
		  }
		 
		 return resultat;
          
      },
        minLength: 1,
        select: function(event, ui) {
            // feed hidden id field
            $("#sector_id").val(ui.item.id);
            // update number of returned rows
            $('#results_count').html('');
        },
        open: function(event, ui) {
            // update number of returned rows
            var len = $('.ui-autocomplete > li').length;
            //$('#results_count').html('(#' + len + ')');
        },
        close: function(event, ui) {
            // update number of returned rows
            $('#results_count').html('');
        },
        // mustMatch implementation
        change: function (event, ui) {
            if (ui.item === null) {
                $(this).val('');
                $('#sector_id').val('');
            }
			
        }
    });

    // mustMatch (no value) implementation
    $("#sector").focusout(function() {
        if ($("#sector").val() === '') {
            $('#sector_id').val('');
        }
    });
});
$("#num_ocupats").focusout(function() {
	if($("#num_ocupats").val().length > 0){
		var num = parseFloat($("#num_ocupats").val().replace(',','.'));
		var new_num = $("#num_ocupats").val(punts_milers(num.toFixed(0).toString().replace('.',',')));
	}
});

$("#actiu_no_corrent").focusout(function() {
	if($("#actiu_no_corrent").val().length > 0){
		var num = parseFloat($("#actiu_no_corrent").val().replace(',','.'));
		var new_num = $("#actiu_no_corrent").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
	}
});
$("#actiu_corrent").focusout(function() {
	if($("#actiu_corrent").val().length > 0){
		var num = parseFloat($("#actiu_corrent").val().replace(',','.'));
		var new_num = $("#actiu_corrent").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
	}
});
$("#passiu_corrent").focusout(function() {
	if($("#passiu_corrent").val().length > 0){
		var num = parseFloat($("#passiu_corrent").val().replace(',','.'));
		var new_num = $("#passiu_corrent").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
	}
});
$("#passiu_no_corrent").focusout(function() {
	if($("#passiu_no_corrent").val().length > 0){
		var num = parseFloat($("#passiu_no_corrent").val().replace(',','.'));
		var new_num = $("#passiu_no_corrent").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
	}
});
$("#patrimoni_net").focusout(function() {
	if($("#patrimoni_net").val().length > 0){
		var num = parseFloat($("#patrimoni_net").val().replace(',','.'));
		var new_num = $("#patrimoni_net").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
	}
});
$("#xifra_negocis").focusout(function() {
	if($("#xifra_negocis").val().length > 0){
		var num = parseFloat($("#xifra_negocis").val().replace(',','.'));
		var new_num = $("#xifra_negocis").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
	}
});
$("#altres_ingressos").focusout(function() {
	if($("#altres_ingressos").val().length > 0){
		var num = parseFloat($("#altres_ingressos").val().replace(',','.'));
		var new_num = $("#altres_ingressos").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
	}
});
$("#despeses_personal").focusout(function() {
	if($("#despeses_personal").val().length > 0){
		var num = parseFloat($("#despeses_personal").val().replace(',','.'));
		var new_num = $("#despeses_personal").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
	}
});
$("#despeses_financeres").focusout(function() {
	if($("#despeses_financeres").val().length > 0){
		var num = parseFloat($("#despeses_financeres").val().replace(',','.'));
		var new_num = $("#despeses_financeres").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
	}
});
$("#amortitzacio_immobilitzat").focusout(function() {
	if($("#amortitzacio_immobilitzat").val().length > 0){
		var num = parseFloat($("#amortitzacio_immobilitzat").val().replace(',','.'));
		var new_num = $("#amortitzacio_immobilitzat").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
	}
});
$("#resultat_abans_impostos").focusout(function() {
	if($("#resultat_abans_impostos").val().length > 0){
		var num = parseFloat($("#resultat_abans_impostos").val().replace(',','.'));
		var new_num = $("#resultat_abans_impostos").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
	}
});
$("#resultat_exercici").focusout(function() {
	if($("#resultat_exercici").val().length > 0){
		var num = parseFloat($("#resultat_exercici").val().replace(',','.'));
		var new_num = $("#resultat_exercici").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
	}
});
$("#deutors_com").focusout(function() {
	if($("#deutors_com").val().length > 0){
		var num = parseFloat($("#deutors_com").val().replace(',','.'));
		var new_num = $("#deutors_com").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
	}
});
$("#deutes_llarg").focusout(function() {
	if($("#deutes_llarg").val().length > 0){
		var num = parseFloat($("#deutes_llarg").val().replace(',','.'));
		var new_num = $("#deutes_llarg").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
	}
});
$("#deutes_llarg_emp").focusout(function() {
	if($("#deutes_llarg_emp").val().length > 0){
		var num = parseFloat($("#deutes_llarg_emp").val().replace(',','.'));
		var new_num = $("#deutes_llarg_emp").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
	}
});
$("#deutes_curt").focusout(function() {
	if($("#deutes_curt").val().length > 0){
		var num = parseFloat($("#deutes_curt").val().replace(',','.'));
		var new_num = $("#deutes_curt").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
	}
});
$("#deutes_curt_emp").focusout(function() {
	if($("#deutes_curt_emp").val().length > 0){
		var num = parseFloat($("#deutes_curt_emp").val().replace(',','.'));
		var new_num = $("#deutes_curt_emp").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
	}
});
$("#num_ocupats").focusin(function() {
	if($("#num_ocupats").val().length > 0){
		$("#num_ocupats").val(parseFloat($("#num_ocupats").val().split('.').join('').replace(',','.')));
	}
});
$("#actiu_no_corrent").focusin(function() {
	if($("#actiu_no_corrent").val().length > 0){
		$("#actiu_no_corrent").val(parseFloat($("#actiu_no_corrent").val().split('.').join('').replace(',','.')));
	}
});
$("#actiu_corrent").focusin(function() {
	if($("#actiu_corrent").val().length > 0){
		$("#actiu_corrent").val(parseFloat($("#actiu_corrent").val().split('.').join('').replace(',','.')));
	}
});
$("#passiu_corrent").focusin(function() {
	if($("#passiu_corrent").val().length > 0){
		$("#passiu_corrent").val(parseFloat($("#passiu_corrent").val().split('.').join('').replace(',','.')));
	}
});
$("#passiu_no_corrent").focusin(function() {
	if($("#passiu_no_corrent").val().length > 0){
		$("#passiu_no_corrent").val(parseFloat($("#passiu_no_corrent").val().split('.').join('').replace(',','.')));
	}
});
$("#patrimoni_net").focusin(function() {
	if($("#patrimoni_net").val().length > 0){
		$("#patrimoni_net").val(parseFloat($("#patrimoni_net").val().split('.').join('').replace(',','.')));
	}
});
$("#xifra_negocis").focusin(function() {
	if($("#xifra_negocis").val().length > 0){
		$("#xifra_negocis").val(parseFloat($("#xifra_negocis").val().split('.').join('').replace(',','.')));
	}
});
$("#altres_ingressos").focusin(function() {
	if($("#altres_ingressos").val().length > 0){
		$("#altres_ingressos").val(parseFloat($("#altres_ingressos").val().split('.').join('').replace(',','.')));
	}
});
$("#despeses_personal").focusin(function() {
	if($("#despeses_personal").val().length > 0){
		$("#despeses_personal").val(parseFloat($("#despeses_personal").val().split('.').join('').replace(',','.')));
	}
});
$("#despeses_financeres").focusin(function() {
	if($("#despeses_financeres").val().length > 0){
		$("#despeses_financeres").val(parseFloat($("#despeses_financeres").val().split('.').join('').replace(',','.')));
	}
});
$("#amortitzacio_immobilitzat").focusin(function() {
	if($("#amortitzacio_immobilitzat").val().length > 0){
		$("#amortitzacio_immobilitzat").val(parseFloat($("#amortitzacio_immobilitzat").val().split('.').join('').replace(',','.')));
	}
});
$("#resultat_abans_impostos").focusin(function() {
	if($("#resultat_abans_impostos").val().length > 0){
		$("#resultat_abans_impostos").val(parseFloat($("#resultat_abans_impostos").val().split('.').join('').replace(',','.')));
	}
});
$("#resultat_exercici").focusin(function() {
	if($("#resultat_exercici").val().length > 0){
		$("#resultat_exercici").val(parseFloat($("#resultat_exercici").val().split('.').join('').replace(',','.')));
	}
});
$("#deutors_com").focusin(function() {
	if($("#deutors_com").val().length > 0){
		$("#deutors_com").val(parseFloat($("#deutors_com").val().split('.').join('').replace(',','.')));
	}
});
$("#deutes_llarg").focusin(function() {
	if($("#deutes_llarg").val().length > 0){
		$("#deutes_llarg").val(parseFloat($("#deutes_llarg").val().split('.').join('').replace(',','.')));
	}
});
$("#deutes_llarg_emp").focusin(function() {
	if($("#deutes_llarg_emp").val().length > 0){
		$("#deutes_llarg_emp").val(parseFloat($("#deutes_llarg_emp").val().split('.').join('').replace(',','.')));
	}
});
$("#deutes_curt").focusin(function() {
	if($("#deutes_curt").val().length > 0){
		$("#deutes_curt").val(parseFloat($("#deutes_curt").val().split('.').join('').replace(',','.')));
	}
});
$("#deutes_curt_emp").focusin(function() {
	if($("#deutes_curt_emp").val().length > 0){
		$("#deutes_curt_emp").val(parseFloat($("#deutes_curt_emp").val().split('.').join('').replace(',','.')));
	}
});
<?php
	for($i=1;$i<$compt_anys; $i++){
	echo '$("#num_ocupats_'.$i.'").focusout(function() {
	if($("#num_ocupats_'.$i.'").val().length > 0){
		var num = parseFloat($("#num_ocupats_'.$i.'").val().replace(",","."));
		var new_num = $("#num_ocupats_'.$i.'").val(punts_milers(num.toFixed(0).toString().replace(".",",")));
	}
});
$("#actiu_no_corrent_'.$i.'").focusout(function() {
	if($("#actiu_no_corrent_'.$i.'").val().length > 0){
		var num = parseFloat($("#actiu_no_corrent_'.$i.'").val().replace(",","."));
		var new_num = $("#actiu_no_corrent_'.$i.'").val(punts_milers(num.toFixed(2).toString().replace(".",",")));
	}
});
$("#actiu_corrent_'.$i.'").focusout(function() {
	if($("#actiu_corrent_'.$i.'").val().length > 0){
		var num = parseFloat($("#actiu_corrent_'.$i.'").val().replace(",","."));
		var new_num = $("#actiu_corrent_'.$i.'").val(punts_milers(num.toFixed(2).toString().replace(".",",")));
	}
});
$("#total-actiu_'.$i.'").focusout(function() {
	if($("#total-actiu_'.$i.'").val().length > 0){
		var num = parseFloat($("#total-actiu_'.$i.'").val().replace(",","."));
		var new_num = $("#total-actiu_'.$i.'").val(punts_milers(num.toFixed(2).toString().replace(".",",")));
	}
});
$("#passiu_corrent_'.$i.'").focusout(function() {
	if($("#passiu_corrent_'.$i.'").val().length > 0){
		var num = parseFloat($("#passiu_corrent_'.$i.'").val().replace(",","."));
		var new_num = $("#passiu_corrent_'.$i.'").val(punts_milers(num.toFixed(2).toString().replace(".",",")));
	}
});
$("#passiu_no_corrent_'.$i.'").focusout(function() {
	if($("#passiu_no_corrent_'.$i.'").val().length > 0){
		var num = parseFloat($("#passiu_no_corrent_'.$i.'").val().replace(",","."));
		var new_num = $("#passiu_no_corrent_'.$i.'").val(punts_milers(num.toFixed(2).toString().replace(".",",")));
	}
});
$("#patrimoni_net_'.$i.'").focusout(function() {
	if($("#patrimoni_net_'.$i.'").val().length > 0){
		var num = parseFloat($("#patrimoni_net_'.$i.'").val().replace(",","."));
		var new_num = $("#patrimoni_net_'.$i.'").val(punts_milers(num.toFixed(2).toString().replace(".",",")));
	}
});
$("#xifra_negocis_'.$i.'").focusout(function() {
	if($("#xifra_negocis_'.$i.'").val().length > 0){
		var num = parseFloat($("#xifra_negocis_'.$i.'").val().replace(",","."));
		var new_num = $("#xifra_negocis_'.$i.'").val(punts_milers(num.toFixed(2).toString().replace(".",",")));
	}
});
$("#altres_ingressos_'.$i.'").focusout(function() {
	if($("#altres_ingressos_'.$i.'").val().length > 0){
		var num = parseFloat($("#altres_ingressos_'.$i.'").val().replace(",","."));
		var new_num = $("#altres_ingressos_'.$i.'").val(punts_milers(num.toFixed(2).toString().replace(".",",")));
	}
});
$("#despeses_personal_'.$i.'").focusout(function() {
	if($("#despeses_personal_'.$i.'").val().length > 0){
		var num = parseFloat($("#despeses_personal_'.$i.'").val().replace(",","."));
		var new_num = $("#despeses_personal_'.$i.'").val(punts_milers(num.toFixed(2).toString().replace(".",",")));
	}
});
$("#despeses_financeres_'.$i.'").focusout(function() {
	if($("#despeses_financeres_'.$i.'").val().length > 0){
		var num = parseFloat($("#despeses_financeres_'.$i.'").val().replace(",","."));
		var new_num = $("#despeses_financeres_'.$i.'").val(punts_milers(num.toFixed(2).toString().replace(".",",")));
	}
});
$("#amortitzacio_immobilitzat_'.$i.'").focusout(function() {
	if($("#amortitzacio_immobilitzat_'.$i.'").val().length > 0){
		var num = parseFloat($("#amortitzacio_immobilitzat_'.$i.'").val().replace(",","."));
		var new_num = $("#amortitzacio_immobilitzat_'.$i.'").val(punts_milers(num.toFixed(2).toString().replace(".",",")));
	}
});
$("#resultat_abans_impostos_'.$i.'").focusout(function() {
	if($("#resultat_abans_impostos_'.$i.'").val().length > 0){
		var num = parseFloat($("#resultat_abans_impostos_'.$i.'").val().replace(",","."));
		var new_num = $("#resultat_abans_impostos_'.$i.'").val(punts_milers(num.toFixed(2).toString().replace(".",",")));
	}
});
$("#resultat_exercici_'.$i.'").focusout(function() {
	if($("#resultat_exercici_'.$i.'").val().length > 0){
		var num = parseFloat($("#resultat_exercici_'.$i.'").val().replace(",","."));
		var new_num = $("#resultat_exercici_'.$i.'").val(punts_milers(num.toFixed(2).toString().replace(".",",")));
	}
});
$("#deutors_com_'.$i.'").focusout(function() {
	if($("#deutors_com_'.$i.'").val().length > 0){
		var num = parseFloat($("#deutors_com_'.$i.'").val().replace(",","."));
		var new_num = $("#deutors_com_'.$i.'").val(punts_milers(num.toFixed(2).toString().replace(".",",")));
	}
});
$("#deutes_llarg_'.$i.'").focusout(function() {
	if($("#deutes_llarg_'.$i.'").val().length > 0){
		var num = parseFloat($("#deutes_llarg_'.$i.'").val().replace(",","."));
		var new_num = $("#deutes_llarg_'.$i.'").val(punts_milers(num.toFixed(2).toString().replace(".",",")));
	}
});
$("#deutes_llarg_emp_'.$i.'").focusout(function() {
	if($("#deutes_llarg_emp_'.$i.'").val().length > 0){
		var num = parseFloat($("#deutes_llarg_emp_'.$i.'").val().replace(",","."));
		var new_num = $("#deutes_llarg_emp_'.$i.'").val(punts_milers(num.toFixed(2).toString().replace(".",",")));
	}
});
$("#deutes_curt_'.$i.'").focusout(function() {
	if($("#deutes_curt_'.$i.'").val().length > 0){
		var num = parseFloat($("#deutes_curt_'.$i.'").val().replace(",","."));
		var new_num = $("#deutes_curt_'.$i.'").val(punts_milers(num.toFixed(2).toString().replace(".",",")));
	}
});
$("#deutes_curt_emp_'.$i.'").focusout(function() {
	if($("#deutes_curt_emp_'.$i.'").val().length > 0){
		var num = parseFloat($("#deutes_curt_emp_'.$i.'").val().replace(",","."));
		var new_num = $("#deutes_curt_emp_'.$i.'").val(punts_milers(num.toFixed(2).toString().replace(".",",")));
	}
});';

echo '$("#num_ocupats_'.$i.'").focusin(function() {
	if($("#num_ocupats_'.$i.'").val().length > 0){
		$("#num_ocupats_'.$i.'").val(parseFloat($("#num_ocupats_'.$i.'").val().split(".").join("").split(".").join("").split(",").join(".")));
	}
});
$("#actiu_no_corrent_'.$i.'").focusin(function() {
	if($("#actiu_no_corrent_'.$i.'").val().length > 0){
		$("#actiu_no_corrent_'.$i.'").val(parseFloat($("#actiu_no_corrent_'.$i.'").val().split(".").join("").split(".").join("").split(",").join(".")));
	}
});
$("#actiu_corrent_'.$i.'").focusin(function() {
	if($("#actiu_corrent_'.$i.'").val().length > 0){
		$("#actiu_corrent_'.$i.'").val(parseFloat($("#actiu_corrent_'.$i.'").val().split(".").join("").split(".").join("").split(",").join(".")));
	}
});
$("#passiu_corrent_'.$i.'").focusin(function() {
	if($("#passiu_corrent_'.$i.'").val().length > 0){
		$("#passiu_corrent_'.$i.'").val(parseFloat($("#passiu_corrent_'.$i.'").val().split(".").join("").split(".").join("").split(",").join(".")));
	}
});
$("#passiu_no_corrent_'.$i.'").focusin(function() {
	if($("#passiu_no_corrent_'.$i.'").val().length > 0){
		$("#passiu_no_corrent_'.$i.'").val(parseFloat($("#passiu_no_corrent_'.$i.'").val().split(".").join("").split(".").join("").split(",").join(".")));
	}
});
$("#patrimoni_net_'.$i.'").focusin(function() {
	if($("#patrimoni_net_'.$i.'").val().length > 0){
		$("#patrimoni_net_'.$i.'").val(parseFloat($("#patrimoni_net_'.$i.'").val().split(".").join("").split(".").join("").split(",").join(".")));
	}
});
$("#xifra_negocis_'.$i.'").focusin(function() {
	if($("#xifra_negocis_'.$i.'").val().length > 0){
		$("#xifra_negocis_'.$i.'").val(parseFloat($("#xifra_negocis_'.$i.'").val().split(".").join("").split(".").join("").split(",").join(".")));
	}
});
$("#altres_ingressos_'.$i.'").focusin(function() {
	if($("#altres_ingressos_'.$i.'").val().length > 0){
		$("#altres_ingressos_'.$i.'").val(parseFloat($("#altres_ingressos_'.$i.'").val().split(".").join("").split(".").join("").split(",").join(".")));
	}
});
$("#despeses_personal_'.$i.'").focusin(function() {
	if($("#despeses_personal_'.$i.'").val().length > 0){
		$("#despeses_personal_'.$i.'").val(parseFloat($("#despeses_personal_'.$i.'").val().split(".").join("").split(".").join("").split(",").join(".")));
	}
});
$("#despeses_financeres_'.$i.'").focusin(function() {
	if($("#despeses_financeres_'.$i.'").val().length > 0){
		$("#despeses_financeres_'.$i.'").val(parseFloat($("#despeses_financeres_'.$i.'").val().split(".").join("").split(".").join("").split(",").join(".")));
	}
});
$("#amortitzacio_immobilitzat_'.$i.'").focusin(function() {
	if($("#amortitzacio_immobilitzat_'.$i.'").val().length > 0){
		$("#amortitzacio_immobilitzat_'.$i.'").val(parseFloat($("#amortitzacio_immobilitzat_'.$i.'").val().split(".").join("").split(".").join("").split(",").join(".")));
	}
});
$("#resultat_abans_impostos_'.$i.'").focusin(function() {
	if($("#resultat_abans_impostos_'.$i.'").val().length > 0){
		$("#resultat_abans_impostos_'.$i.'").val(parseFloat($("#resultat_abans_impostos_'.$i.'").val().split(".").join("").split(".").join("").split(",").join(".")));
	}
});
$("#resultat_exercici_'.$i.'").focusin(function() {
	if($("#resultat_exercici_'.$i.'").val().length > 0){
		$("#resultat_exercici_'.$i.'").val(parseFloat($("#resultat_exercici_'.$i.'").val().split(".").join("").split(".").join("").split(",").join(".")));
	}
});
$("#deutors_com_'.$i.'").focusin(function() {
	if($("#deutors_com_'.$i.'").val().length > 0){
		$("#deutors_com_'.$i.'").val(parseFloat($("#deutors_com_'.$i.'").val().split(".").join("").split(".").join("").split(",").join(".")));
	}
});
$("#deutes_llarg_'.$i.'").focusin(function() {
	if($("#deutes_llarg_'.$i.'").val().length > 0){
		$("#deutes_llarg_'.$i.'").val(parseFloat($("#deutes_llarg_'.$i.'").val().split(".").join("").split(".").join("").split(",").join(".")));
	}
});
$("#deutes_llarg_emp_'.$i.'").focusin(function() {
	if($("#deutes_llarg_emp_'.$i.'").val().length > 0){
		$("#deutes_llarg_emp_'.$i.'").val(parseFloat($("#deutes_llarg_emp_'.$i.'").val().split(".").join("").split(".").join("").split(",").join(".")));
	}
});
$("#deutes_curt_'.$i.'").focusin(function() {
	if($("#deutes_curt_'.$i.'").val().length > 0){
		$("#deutes_curt_'.$i.'").val(parseFloat($("#deutes_curt_'.$i.'").val().split(".").join("").split(".").join("").split(",").join(".")))
	}
});
$("#deutes_curt_emp_'.$i.'").focusin(function() {
	if($("#deutes_curt_emp_'.$i.'").val().length > 0){
		$("#deutes_curt_emp_'.$i.'").val(parseFloat($("#deutes_curt_emp_'.$i.'").val().split(".").join("").split(".").join("").split(",").join(".")));
	}
});';
	}
?>


<?php if (empty($_GET['r']) && (empty($_GET['id_form']) || $_GET['id_form']=="") && empty($_GET['form'])  && count($array_plantilles)>0) {  ?>
	$(document).ready( 
		function () { 
			$('#modal_sense')[0].click(); 
		}
	);
<?php } ?>
</script>  
</body>
</html>