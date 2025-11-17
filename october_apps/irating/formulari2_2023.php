<?php
include_once('../../config_impulsa/config_recursos.php');

$mysqli->query("SET NAMES utf8"); 
$sql = $mysqli->query("SELECT * FROM taula_cnae_2023 ORDER BY CODI,NOM_CNAE_CAST");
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
$actiu_total_1 = ""; $actiu_total_2 = ""; $actiu_total_3 = ""; $actiu_total_4 = ""; $actiu_total_5 = "";
$passiu_corrent_1 = ""; $passiu_corrent_2 = ""; $passiu_corrent_3 = ""; $passiu_corrent_4 = ""; $passiu_corrent_5 = ""; 
$passiu_no_corrent_1 = ""; $passiu_no_corrent_2 = ""; $passiu_no_corrent_3 = ""; $passiu_no_corrent_4 = ""; $passiu_no_corrent_5 = ""; 
$despeses_personal_1 = ""; $despeses_personal_2 = ""; $despeses_personal_3 = ""; $despeses_personal_4 = ""; $despeses_personal_5 = ""; 
$despeses_financeres_1 = ""; $despeses_financeres_2 = ""; $despeses_financeres_3 = ""; $despeses_financeres_4 = ""; $despeses_financeres_5 = ""; 
$amort_immo_1 = ""; $amort_immo_2 = ""; $amort_immo_3 = ""; $amort_immo_4 = ""; $amort_immo_5 = ""; 
$resultat_1 = ""; $resultat_2 = ""; $resultat_3 = ""; $resultat_4 = ""; $resultat_5 = ""; 
if ((!empty($_GET['r']) && $_GET['r']==1) || !empty($_GET["id_form"])) {
	$sql_form = $mysqli->query("SELECT * FROM irating_calc2_form WHERE usu_joomla = " . $usu_joomla . " ORDER BY id DESC limit 1");
	 
	if (!empty($_GET["id_form"]))
		$sql_form = $mysqli->query("SELECT * FROM irating_calc2_form WHERE id = " . $_GET["id_form"] . " ORDER BY id DESC limit 1");
	
	$row = mysqli_fetch_assoc($sql_form);
	
	$cnae = $row["cnae"]; $illa = $row["illa"]; $mesura = $row["ud_mesura"];
	
	$treballadors_1 = number_format($row["treballadors_1"],0,",","."); $treballadors_2 = number_format($row["treballadors_2"],0,",","."); $treballadors_3 = number_format($row["treballadors_3"],0,",","."); $treballadors_4 = number_format($row["treballadors_4"],0,",","."); $treballadors_5 = number_format($row["treballadors_5"],0,",","."); 

	$actiu_total_1 = number_format($row["actiu_total_1"],2,',','.'); $actiu_total_2 = number_format($row["actiu_total_2"],2,',','.'); $actiu_total_3 = number_format($row["actiu_total_3"],2,',','.');	$actiu_total_4 = number_format($row["actiu_total_4"],2,',','.'); $actiu_total_5 = number_format($row["actiu_total_5"],2,',','.');
	
	$passiu_corrent_1 = number_format($row["passiu_corr_1"],2,',','.'); $passiu_corrent_2 = number_format($row["passiu_corr_2"],2,',','.'); $passiu_corrent_3 = number_format($row["passiu_corr_3"],2,',','.'); $passiu_corrent_4 = number_format($row["passiu_corr_4"],2,',','.');	$passiu_corrent_5 = number_format($row["passiu_corr_5"],2,',','.');
	
	$passiu_no_corrent_1 = number_format($row["passiu_no_corr_1"],2,',','.'); $passiu_no_corrent_2 = number_format($row["passiu_no_corr_2"],2,',','.');	$passiu_no_corrent_3 = number_format($row["passiu_no_corr_3"],2,',','.'); $passiu_no_corrent_4 = number_format($row["passiu_no_corr_4"],2,',','.');	$passiu_no_corrent_5 = number_format($row["passiu_no_corr_5"],2,',','.');
	
	$despeses_personal_1 = number_format($row["despeses_personal_1"],2,',','.'); $despeses_personal_2 = number_format($row["despeses_personal_2"],2,',','.'); $despeses_personal_3 = number_format($row["despeses_personal_3"],2,',','.'); $despeses_personal_4 = number_format($row["despeses_personal_4"],2,',','.'); $despeses_personal_5 = number_format($row["despeses_personal_5"],2,',','.');
	
	$despeses_financeres_1 = number_format($row["despeses_finan_1"],2,',','.'); $despeses_financeres_2 = number_format($row["despeses_finan_2"],2,',','.'); $despeses_financeres_3 = number_format($row["despeses_finan_3"],2,',','.'); $despeses_financeres_4 = number_format($row["despeses_finan_4"],2,',','.');	$despeses_financeres_5 = number_format($row["despeses_finan_5"],2,',','.');
	
	$amort_immo_1 = number_format($row["amort_immo_1"],2,',','.'); $amort_immo_2 = number_format($row["amort_immo_2"],2,',','.'); $amort_immo_3 = number_format($row["amort_immo_3"],2,',','.'); $amort_immo_4 = number_format($row["amort_immo_4"],2,',','.');	$amort_immo_5 = number_format($row["amort_immo_5"],2,',','.');
	
	$resultat_1 = number_format($row["res_abans_imp_1"],2,',','.'); $resultat_2 = number_format($row["res_abans_imp_2"],2,',','.'); $resultat_3 = number_format($row["res_abans_imp_3"],2,',','.'); $resultat_4 = number_format($row["res_abans_imp_4"],2,',','.'); $resultat_5 = number_format($row["res_abans_imp_5"],2,',','.');
}

/*** miram les plantilles que te generades l'usuari***/
/***	- Si ens arriba un id_form per paràmetre no votam el modal, i comprovam si n'hi ha menos de 5 per guardar-la 
		- Si ja en té 5, habilitam un botó per poder eliminar-ne alguna ('Gestionar plantilles')
		-Si no ens arriba id_form per paràmetre i l'usuari te plantilles creades votam el modal per elegir opció
***/

$query_plantilles = mysqli_query($mysqli, "select id, titol_plantilla from irating_calc2_form where usu_joomla = ".$usu_joomla." AND exercici=2023 AND titol_plantilla<>''");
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
    <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" />
	
	
<script type="text/javascript">
	/**funcions de recuperar plantilla i eliminar plantilla ***/
	function recupera_form(id_form) {
		//window.parent.location.href='//www.impulsabalears.org/index.php/recursos/i-aplicaciones/i-rating/posicionador-de-rentabilidad?id_form='+id_form;

		document.location.href="formulari2_2023.php?r=0&id_form="+id_form+"&usjml=<?php echo $usu_joomla; ?>";
	}
	
	function ajax_elimina_plantilla (id_form, calc) {
		$.ajax({
			type: "POST",
			url: "ajax_elimina_plantilla.php",
			data: "id_form="+id_form+"&calc="+calc,
			success: function(result) {
				if (result=="ok")
				//alert(result);
			    document.location="formulari2_2023.php?id_form="+id_form+"&usjml=<?php echo $usu_joomla; ?>";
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
	
	
	function ajax_calc (postdata) {

		$.ajax({
			type: "POST",
			url: "ajax_calculadores_2023.php",
			data: postdata,
			success: function(result) {
			   	document.location="resultats2_2023.php?id_form="+result+"&visible=r&conjunt=0&usjml=<?php echo $usu_joomla; ?>";
				//parent.document.location.href='//impulsabalears.org/index.php/recursos/i-aplicaciones/i-rating/calculadora-de-productividad/resultados/index.php?visible=r'
			}
		});
	}
	function validacio_formulari() {
		/*if(document.getElementById("condicions").checked) {
			acceptar_condicions = 0;
		}else{
			acceptar_condicions = 1;      
		}*/

		sector = document.getElementById("sector").value;
		illa = document.getElementById("illa").value;
		formatdades = document.getElementById("format-dades").value;
		num_ocupats = (document.getElementById("num_ocupats").value).split(".").join("").split(",").join(".");
		total_actiu = (document.getElementById("total-actiu").value).split(".").join("").split(",").join(".");
		passiu_no_corrent = (document.getElementById("passiu_no_corrent").value).split(".").join("").split(",").join(".");
		passiu_corrent = (document.getElementById("passiu_corrent").value).split(".").join("").split(",").join(".");
		despeses_personal = (document.getElementById("despeses_personal").value).split(".").join("").split(",").join(".");
		despeses_financeres = (document.getElementById("despeses_financeres").value).split(".").join("").split(",").join(".");
		amortitzacio_immobilitzat = (document.getElementById("amortitzacio_immobilitzat").value).split(".").join("").split(",").join(".");
		resultat_abans_impostos = (document.getElementById("resultat_abans_impostos").value).split(".").join("").split(",").join(".");
		
		if (total_actiu == 0 && passiu_no_corrent == 0 && passiu_corrent == 0 && despeses_personal == 0 && despeses_financeres == 0 
		&& amortitzacio_immobilitzat == 0 && resultat_abans_impostos == 0 ) {
				alert("Introduzca los datos relativos al ejercicio 2021");
			  document.getElementById("total-actiu").focus();
			  document.getElementById("total-actiu").style.border = "1px solid #ff0000";
			  document.getElementById("passiu_corrent").style.border = "1px solid #ff0000";
			  document.getElementById("passiu_no_corrent").style.border = "1px solid #ff0000";;
			  document.getElementById("despeses_personal").style.border = "1px solid #ff0000";
			  document.getElementById("despeses_financeres").style.border = "1px solid #ff0000";
			  document.getElementById("amortitzacio_immobilitzat").style.border = "1px solid #ff0000";
			  document.getElementById("resultat_abans_impostos").style.border = "1px solid #ff0000";
			  return false;
			}
		
		/***variables de plantilla ***/
		titol_plantilla = document.getElementById("titol_plantilla").value;
		usu_joomla = document.getElementById("usu_joomla").value;
		
		
		<?php
			for($i=1;$i<$compt_anys; $i++){

				echo '
				num_ocupats_'.$i.'= (document.getElementById("num_ocupats_'.$i.'").value).split(".").join("").split(",").join(".");
				total_actiu_'.$i.' = (document.getElementById("total-actiu_'.$i.'").value).split(".").join("").split(",").join(".");
				passiu_no_corrent_'.$i.' = (document.getElementById("passiu_no_corrent_'.$i.'").value).split(".").join("").split(",").join(".");
				passiu_corrent_'.$i.' = (document.getElementById("passiu_corrent_'.$i.'").value).split(".").join("").split(",").join(".");
				despeses_personal_'.$i.' = (document.getElementById("despeses_personal_'.$i.'").value).split(".").join("").split(",").join(".");
				despeses_financeres_'.$i.' = (document.getElementById("despeses_financeres_'.$i.'").value).split(".").join("").split(",").join(".");
				amortitzacio_immobilitzat_'.$i.' = (document.getElementById("amortitzacio_immobilitzat_'.$i.'").value).split(".").join("").split(",").join(".");
				resultat_abans_impostos_'.$i.' = (document.getElementById("resultat_abans_impostos_'.$i.'").value).split(".").join("").split(",").join(".");';
			}
		?>


		document.getElementById("sector").style.border = "1px solid #444";
		document.getElementById("num_ocupats").style.border = "1px solid #444";
		document.getElementById("illa").style.border = "1px solid #444";
		document.getElementById("format-dades").style.border = "1px solid #444";

		document.getElementById("total-actiu").style.border = "1px solid #ffa101";

		document.getElementById("passiu_no_corrent").style.border = "1px solid #ffa101";
		document.getElementById("passiu_corrent").style.border = "1px solid #ffa101";

		document.getElementById("despeses_personal").style.border = "1px solid #ffa101";
		document.getElementById("despeses_financeres").style.border = "1px solid #ffa101";
		document.getElementById("amortitzacio_immobilitzat").style.border = "1px solid #ffa101";
		document.getElementById("resultat_abans_impostos").style.border = "1px solid #ffa101";

		<?php
		for($i=1;$i<$compt_anys; $i++){		
			echo '	
			document.getElementById("total-actiu_'.$i.'").style.border = "1px solid #444";

			document.getElementById("passiu_no_corrent_'.$i.'").style.border = "1px solid #444";
			document.getElementById("passiu_corrent_'.$i.'").style.border = "1px solid #444";

			document.getElementById("despeses_personal_'.$i.'").style.border = "1px solid #444";
			document.getElementById("despeses_financeres_'.$i.'").style.border = "1px solid #444";
			document.getElementById("amortitzacio_immobilitzat_'.$i.'").style.border = "1px solid #444";
			document.getElementById("resultat_abans_impostos_'.$i.'").style.border = "1px solid #444";';		
		}
		?>
		//alert($("#actiu_corrent_1").val());

			if( sector == null || sector.length == 0 ) {
			  alert("El campo 'Código CNAE' es obligatorio");
			  document.getElementById("sector").focus();
			  document.getElementById("sector").style.border = "1px solid #ff0000";
			   return false;
			} else if( num_ocupats == null || num_ocupats.length == 0 || /^\s+$/.test(num_ocupats) ) {
			  alert("El campo 'Trabajadores en plantilla' es obligatorio");
			  document.getElementById("num_ocupats").focus();
			  document.getElementById("num_ocupats").style.border = "1px solid #ff0000";
			   return false;
			} else if( isNaN(num_ocupats) ) {
			  alert("El campo 'Trabajadores en plantilla' tiene que ser numérico");
			  document.getElementById("num_ocupats").focus();
			  document.getElementById("num_ocupats").style.border = "1px solid #ff0000";
			   return false;
			} else if( illa == null || illa.length == 0 ) {
			  alert("El campo 'Sede social' es obligatorio");
			  document.getElementById("illa").focus();
			  document.getElementById("illa").style.border = "1px solid #ff0000";
			   return false;
			} else if( formatdades == null || formatdades.length == 0 ) {
			  alert("El campo 'Unidad de medida' es obligatorio");
			  document.getElementById("format-dades").focus();
			  document.getElementById("format-dades").style.border = "1px solid #ff0000";
			   return false;    
			} else if( (total_actiu == null || total_actiu.length == 0 || /^\s+$/.test(total_actiu))) {
			  alert("El campo 'Activo total' es obligatorio");
			  document.getElementById("total-actiu").focus();
			  document.getElementById("total-actiu").style.border = "1px solid #ff0000";
			   return false;
			} else if( isNaN(total_actiu) ) {
			  alert("El campo 'Total activo' tiene que ser numérico");
			  document.getElementById("total-actiu").focus();
			  document.getElementById("total-actiu").style.border = "1px solid #ff0000";
			   return false;
			} else if( total_actiu < 0 ) {
			  alert("El campo 'Total activo' tiene que ser positivo");
			  document.getElementById("total-actiu").focus();
			  document.getElementById("total-actiu").style.border = "1px solid #ff0000";
			   return false;
			} else if( passiu_corrent == null || passiu_corrent.length == 0 || /^\s+$/.test(passiu_corrent) ) {
			  alert("El campo 'Pasivo corriente' es obligatorio");
			  document.getElementById("passiu_corrent").focus();
			  document.getElementById("passiu_corrent").style.border = "1px solid #ff0000";
			   return false;
			} else if( isNaN(passiu_corrent) ) {
			  alert("El campo 'Pasivo corriente' tiene que ser numérico");
			  document.getElementById("passiu_corrent").focus();
			  document.getElementById("passiu_corrent").style.border = "1px solid #ff0000";
			   return false;
			} else if( passiu_corrent < 0 ) {
			  alert("El campo 'Pasivo corriente' tiene que ser positivo");
			  document.getElementById("passiu_corrent").focus();
			  document.getElementById("passiu_corrent").style.border = "1px solid #ff0000";
			   return false;
			} else if( passiu_no_corrent == null || passiu_no_corrent.length == 0 || /^\s+$/.test(passiu_no_corrent) ) {
			  alert("El campo 'Pasivo no corriente' es obligatorio");
			  document.getElementById("passiu_no_corrent").focus();
			  document.getElementById("passiu_no_corrent").style.border = "1px solid #ff0000";
			   return false;
			} else if( isNaN(passiu_no_corrent) ) {
			  alert("El campo 'Pasivo no corriente' tiene que ser numérico");
			  document.getElementById("passiu_no_corrent").focus();
			  document.getElementById("passiu_no_corrent").style.border = "1px solid #ff0000";
			   return false;
			} else if( passiu_no_corrent < 0 ) {
			  alert("El campo 'Pasivo no corriente' tiene que ser positivo");
			  document.getElementById("passiu_no_corrent").focus();
			  document.getElementById("passiu_no_corrent").style.border = "1px solid #ff0000";
			   return false;
			}  else if( (despeses_personal == null || despeses_personal.length == 0 || /^\s+$/.test(despeses_personal))) {
			  alert("El campo 'Gastos de personal' es obligatorio");
			  document.getElementById("despeses_personal").focus();
			  document.getElementById("despeses_personal").style.border = "1px solid #ff0000";
			   return false;
			} else if( isNaN(despeses_personal) ) {
			  alert("El campo 'Gastos de personal' tiene que ser numérico");
			  document.getElementById("despeses_personal").focus();
			  document.getElementById("despeses_personal").style.border = "1px solid #ff0000";
			   return false;
			} else if((despeses_personal)>0) {
			  alert("El campo 'Gastos de personal' tiene que ser negativo");
			  document.getElementById("despeses_personal").focus();
			  document.getElementById("despeses_personal").style.border = "1px solid #ff0000";
			   return false;   
			} else if( (despeses_financeres == null || despeses_financeres.length == 0 || /^\s+$/.test(despeses_financeres))) {
			  alert("El campo 'Gastos financieros' es obligatorio");
			  document.getElementById("despeses_financeres").focus();
			  document.getElementById("despeses_financeres").style.border = "1px solid #ff0000";
			   return false;
			} else if( isNaN(despeses_financeres) ) {
			  alert("El campo 'Gastos financieros' tiene que ser numérico");
			  document.getElementById("despeses_financeres").focus();
			  document.getElementById("despeses_financeres").style.border = "1px solid #ff0000";
			   return false;
			} else if((despeses_financeres)>0) {
			  alert("El campo 'Gastos financieros' tiene que ser negativo");
			  document.getElementById("despeses_financeres").focus();
			  document.getElementById("despeses_financeres").style.border = "1px solid #ff0000";
			   return false;
			} else if( (amortitzacio_immobilitzat == null || amortitzacio_immobilitzat.length == 0 || /^\s+$/.test(amortitzacio_immobilitzat))) {
			  alert("El campo 'Amortización del inmovilizado' es obligatorio");
			  document.getElementById("amortitzacio_immobilitzat").focus();
			  document.getElementById("amortitzacio_immobilitzat").style.border = "1px solid #ff0000";
			   return false;
			} else if( isNaN(amortitzacio_immobilitzat) ) {
			  alert("El campo 'Amortización del inmovilizado' tiene que ser numérico");
			  document.getElementById("amortitzacio_immobilitzat").focus();
			  document.getElementById("amortitzacio_immobilitzat").style.border = "1px solid #ff0000";
			   return false;
			} else if((amortitzacio_immobilitzat)>0) {
			  alert("El campo 'Amortización del inmovilizado' tiene que ser negativo");
			  document.getElementById("amortitzacio_immobilitzat").focus();
			  document.getElementById("amortitzacio_immobilitzat").style.border = "1px solid #ff0000";
			   return false;
			} else if( (resultat_abans_impostos == null || resultat_abans_impostos.length == 0 || /^\s+$/.test(resultat_abans_impostos))) {
			  alert("El campo 'Resultado antes de impuestos' es obligatorio");
			  document.getElementById("resultat_abans_impostos").focus();
			  document.getElementById("resultat_abans_impostos").style.border = "1px solid #ff0000";
			   return false;
			} else if( isNaN(resultat_abans_impostos) ) {
			  alert("El campo 'Resultado antes de impuestos' tiene que ser numérico");
			  document.getElementById("resultat_abans_impostos").focus();
			  document.getElementById("resultat_abans_impostos").style.border = "1px solid #ff0000";
			   return false;
			}
			<?php
				for($i=1;$i<$compt_anys; $i++){
			?>
				else if(total_actiu_<?php echo $i; ?>.length > 0 && (passiu_corrent_<?php echo $i; ?>.length == 0 || passiu_no_corrent_<?php echo $i; ?>.length == 0 || despeses_personal_<?php echo $i; ?>.length == 0 ||   despeses_financeres_<?php echo $i; ?>.length == 0  ||  amortitzacio_immobilitzat_<?php echo $i; ?>.length == 0 || resultat_abans_impostos_<?php echo $i; ?>.length == 0)) {
				   alert("Faltan campos por rellenar del año <?php echo ($any-$i); ?>.");
					if (passiu_corrent_<?php echo $i; ?>.length == 0){ 
						document.getElementById("passiu_corrent_<?php echo $i; ?>").focus();
						document.getElementById("passiu_corrent_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("passiu_no_corrent_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("despeses_personal_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("despeses_financeres_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("amortitzacio_immobilitzat_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("resultat_abans_impostos_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					}
					else if (passiu_no_corrent_<?php echo $i; ?>.length == 0){ 
						document.getElementById("passiu_no_corrent_<?php echo $i; ?>").focus();
						document.getElementById("passiu_no_corrent_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("despeses_personal_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("despeses_financeres_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("amortitzacio_immobilitzat_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("resultat_abans_impostos_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					}
					else if (despeses_personal_<?php echo $i; ?>.length == 0){ 
						document.getElementById("despeses_personal_1").focus();
						document.getElementById("despeses_personal_1").style.border = "1px solid #ff0000";
						document.getElementById("despeses_financeres_1").style.border = "1px solid #ff0000";
						document.getElementById("amortitzacio_immobilitzat_1").style.border = "1px solid #ff0000";
						document.getElementById("resultat_abans_impostos_1").style.border = "1px solid #ff0000";
					}
					else if (despeses_financeres_<?php echo $i; ?>.length == 0){ 
						document.getElementById("despeses_financeres_<?php echo $i; ?>").focus();
						document.getElementById("despeses_financeres_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("amortitzacio_immobilitzat_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("resultat_abans_impostos_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					}
					else if (amortitzacio_immobilitzat_<?php echo $i; ?>.length == 0){ 
						document.getElementById("amortitzacio_immobilitzat_<?php echo $i; ?>").focus();
						document.getElementById("amortitzacio_immobilitzat_<?php echo $i; ?>").style.border = "1px solid #ff0000";
						document.getElementById("resultat_abans_impostos_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					}
					else if (resultat_abans_impostos_<?php echo $i; ?>.length == 0){ 
						document.getElementById("resultat_abans_impostos_<?php echo $i; ?>").focus();
						document.getElementById("resultat_abans_impostos_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					}
				   return false;

				}else if( isNaN(total_actiu_<?php echo $i; ?>) ) {
					  alert("El campo 'Total activo' tiene que ser numérico");
					  document.getElementById("total-actiu_<?php echo $i; ?>").focus();
					  document.getElementById("total-actiu_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					   return false;
				} else if( total_actiu_<?php echo $i; ?> < 0 ) {
					  alert("El campo 'Total activo' tiene que ser positivo");
					  document.getElementById("total-actiu_<?php echo $i; ?>").focus();
					  document.getElementById("total-actiu_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					   return false;
				} else if( isNaN(passiu_corrent_<?php echo $i; ?>) ) {
					  alert("El campo 'Pasivo corriente' tiene que ser numérico");
					  document.getElementById("passiu_corrent_<?php echo $i; ?>").focus();
					  document.getElementById("passiu_corrent_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					   return false;
				} else if( passiu_corrent_<?php echo $i; ?> < 0 ) {
					  alert("El campo 'Pasivo corriente' tiene que ser positivo");
					  document.getElementById("passiu_corrent_<?php echo $i; ?>").focus();
					  document.getElementById("passiu_corrent_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					   return false;
				} else if( isNaN(passiu_no_corrent_<?php echo $i; ?>) ) {
					  alert("El campo 'Pasivo no corriente' tiene que ser numérico");
					  document.getElementById("passiu_no_corrent_<?php echo $i; ?>").focus();
					  document.getElementById("passiu_no_corrent_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					   return false;
				} else if( passiu_no_corrent_<?php echo $i; ?> < 0 ) {
					  alert("El campo 'Pasivo no corriente' tiene que ser positivo");
					  document.getElementById("passiu_no_corrent_<?php echo $i; ?>").focus();
					  document.getElementById("passiu_no_corrent_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					   return false;
				} else if( isNaN(despeses_personal_<?php echo $i; ?>) ) {
					  alert("El campo 'Gastos de personal' tiene que ser numérico");
					  document.getElementById("despeses_personal_<?php echo $i; ?>").focus();
					  document.getElementById("despeses_personal_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					   return false;
				} else if((despeses_personal_<?php echo $i; ?>)>0) {
					  alert("El campo 'Gastos de personal' tiene que ser negativo");
					  document.getElementById("despeses_personal_<?php echo $i; ?>").focus();
					  document.getElementById("despeses_personal_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					   return false;   
				} else if( isNaN(despeses_financeres_<?php echo $i; ?>) ) {
					  alert("El campo 'Gastos financieros' tiene que ser numérico");
					  document.getElementById("despeses_financeres_<?php echo $i; ?>").focus();
					  document.getElementById("despeses_financeres_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					   return false;
				} else if((despeses_financeres_<?php echo $i; ?>)>0) {
					  alert("El campo 'Gastos financieros' tiene que ser negativo");
					  document.getElementById("despeses_financeres_<?php echo $i; ?>").focus();
					  document.getElementById("despeses_financeres_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					   return false;
				} else if( isNaN(amortitzacio_immobilitzat_<?php echo $i; ?>) ) {
					  alert("El campo 'Amortización del inmovilizado' tiene que ser numérico");
					  document.getElementById("amortitzacio_immobilitzat_<?php echo $i; ?>").focus();
					  document.getElementById("amortitzacio_immobilitzat_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					   return false;
				} else if((amortitzacio_immobilitzat_<?php echo $i; ?>)>0) {
					  alert("El campo 'Amortización del inmovilizado' tiene que ser negativo");
					  document.getElementById("amortitzacio_immobilitzat_<?php echo $i; ?>").focus();
					  document.getElementById("amortitzacio_immobilitzat_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					   return false;
				} else if( isNaN(resultat_abans_impostos_<?php echo $i; ?>) ) {
					  alert("El campo 'Resultado antes de impuestos' tiene que ser numérico");
					  document.getElementById("resultat_abans_impostos_<?php echo $i; ?>").focus();
					  document.getElementById("resultat_abans_impostos_<?php echo $i; ?>").style.border = "1px solid #ff0000";
					   return false;
				} 
			<?php } ?>
			var variables_post = "calc=2&sector="+sector+"&illa="+illa+"&formatdades="+formatdades+"&num_ocupats="+num_ocupats+"&num_ocupats_1="+num_ocupats_1+"&num_ocupats_2="+num_ocupats_2+"&num_ocupats_3="+num_ocupats_3+"&num_ocupats_4="+num_ocupats_4+"&&total_actiu="+total_actiu+"&total_actiu_1="+total_actiu_1+"&total_actiu_2="+total_actiu_2+"&total_actiu_3="+total_actiu_3+"&total_actiu_4="+total_actiu_4+"&passiu_corrent="+passiu_corrent+"&passiu_corrent_1="+passiu_corrent_1+"&passiu_corrent_2="+passiu_corrent_2+"&passiu_corrent_3="+passiu_corrent_3+"&passiu_corrent_4="+passiu_corrent_4+"&passiu_no_corrent="+passiu_no_corrent+"&passiu_no_corrent_1="+passiu_no_corrent_1+"&passiu_no_corrent_2="+passiu_no_corrent_2+"&passiu_no_corrent_3="+passiu_no_corrent_3+"&passiu_no_corrent_4="+passiu_no_corrent_4+"&despeses_personal="+despeses_personal+"&despeses_personal_1="+despeses_personal_1+"&despeses_personal_2="+despeses_personal_2+"&despeses_personal_3="+despeses_personal_3+"&despeses_personal_4="+despeses_personal_4+"&despeses_financeres="+despeses_financeres+"&despeses_financeres_1="+despeses_financeres_1+"&despeses_financeres_2="+despeses_financeres_2+"&despeses_financeres_3="+despeses_financeres_3+"&despeses_financeres_4="+despeses_financeres_4+"&amortitzacio_immobilitzat="+amortitzacio_immobilitzat+"&amortitzacio_immobilitzat_1="+amortitzacio_immobilitzat_1+"&amortitzacio_immobilitzat_2="+amortitzacio_immobilitzat_2+"&amortitzacio_immobilitzat_3="+amortitzacio_immobilitzat_3+"&amortitzacio_immobilitzat_4="+amortitzacio_immobilitzat_4+"&resultat_abans_impostos="+resultat_abans_impostos+"&resultat_abans_impostos_1="+resultat_abans_impostos_1+"&resultat_abans_impostos_2="+resultat_abans_impostos_2+"&resultat_abans_impostos_3="+resultat_abans_impostos_3+"&resultat_abans_impostos_4="+resultat_abans_impostos_4+"&titol_plantilla="+titol_plantilla+"&usu_joomla="+usu_joomla+"";
			ajax_calc(variables_post);
	}


//$("#actiu_corrent").val() != ''$("#actiu_no_corrent").val().replace(',','.')passiu_corrent_no_corrent_patrimoni = parseFloat($("#passiu_corrent").val().replace(',','.'))+parseFloat($("#passiu_no_corrent").val().replace(',','.'))+parseFloat($("#patrimoni_net").val().replace(',','.'));
</script>
	
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/5.0.0/normalize.min.css">
    <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" />
    <link rel='stylesheet prefetch' href='//cdnjs.cloudflare.com/ajax/libs/font-awesome/4.6.3/css/font-awesome.min.css'>
    <script src="//ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="//code.jquery.com/ui/1.11.0/jquery-ui.js"></script>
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
  border: 1px solid #444;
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
			  <div class="titular" style="border-bottom:none;">Material necesario <span style="float:right; font-size:18px;">Tiempo estimado</span></div>
			  <div style=" border:0px dotted #ccc; padding:5px; padding-bottom: 25px; border-top: none; border-bottom:1px solid #444;"> 
			  <span style="float:left";>&nbsp;Balance y cuenta de pérdidas y ganancias (casillas modelos oficiales pyme, abreviado y normal)</span>
			  <span style="float:right;">6 minutos&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
				</div>
				<br/><br/><br/>
			  
                <div class="titular">Datos básicos</div>
                <div style=" border:0px dotted #ccc; padding:5px; padding-bottom: 25px; border-top: none;margin-left:3%; "> 
					
					
                  <label><span class="width-20">Código CNAE</span>
                  <input name="sector" id="sector" class="width-40" type="text" placeholder="Introduzca palabra clave o código" tabindex="1" style="font-size: 15px;" value="<?php echo $cnae; ?>" >
                  <p class="llegenda">Casilla 02001</p></label>
			   	  <label><span class="width-20">Sede social</span>
                          <select name="illa" id="illa" class="width-40" tabindex="3"  style="color:#444; font-family: Inter,Arial,sans-serif;>
						    <option value="" <?php if($illa=="") echo "selected"; ?> style="color:#999;">Elegir una opción</option> 
                            <option value="2" <?php if($illa==2) echo "selected"; ?> style="color:#444;">Mallorca</option> 
							<option value="3" <?php if($illa==3) echo "selected"; ?> style="color:#444;">Menorca</option> 
							<option value="4" <?php if($illa==4) echo "selected"; ?> style="color:#444;">Eivissa</option> 
							<option value="5" <?php if($illa==5) echo "selected"; ?> style="color:#444;">Formentera</option> 
                          </select>
                  </label> 
               
                  <label><span class="width-20">Unidad de medida</span>
                          <select name="format-dades" id="format-dades" class="width-40" tabindex="4" style="color:#444; font-family: Inter,Arial,sans-serif;">
						    <option value="" <?php if($mesura=="") echo "selected"; ?> style="color:#999;">Elegir una opción</option> 
						    <option value="1" <?php if($mesura==1) echo "selected"; ?> style="color:#444;">En euros</option> 
                            <option value="2" <?php if($mesura==2) echo "selected"; ?> style="color:#444;">En miles de euros</option> 
							<option value="3" <?php if($mesura==3) echo "selected"; ?> style="color:#444;">En millones de euros</option> 
                          </select>
                  <p class="llegenda">Según las casillas 09001, 09002 ó 09003<br>[No introducir puntos de miles]</p></label><br/><br/>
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
					<label id="camp_num_ocupats"><span class="width-20">Trabajadores en plantilla</span><input type="text" name="num_ocupats" id="num_ocupats" class="width-40" onkeypress="return permite(event, 'num')" style="width:120px; margin-right:5px; " tabindex="5" value="<?php echo $treballadors_1; ?>"/>
                    <?php
						for($i=1;$i<$compt_anys; $i++){
							echo '<input type="text" name="num_ocupats_'.$i.'" id="num_ocupats_'.$i.'" class="width-40" onkeypress="return permite(event, \'num\')" style="width:120px; margin-right:5px" tabindex="'.(12+$i).'" value="'.${"treballadors_".($i+1)}.'"/>';
						}
					?>
                           <p class="llegenda2">Suma de las casillas 04001 y 04002</p> 
                    </label>
                </div> 
         
				  
              </fieldset>

              <fieldset>
                  <div class="titular">Datos financieros</div>
                  <div style=" border:0px dotted #ccc; padding:5px; padding-bottom: 20px; border-top: none;margin-left:3%; ">
                      

                    <label style="padding-top: 0px; padding-bottom: 0px;margin-top:10px;"><h1 style="font-size:17px; color:#ffa101;">Del balance</h1> 
                    <p class="llegenda2" style="float:right; color:#ccc; height:10px; width:810px; padding-top:8px; margin-bottom:15px;">
                    <span style="margin-right:65px; color:#ffa101; padding-top:0px;"><?php echo $any; ?><sup>(1)</sup></span>
					<?php 
					for($i=1;$i<4;$i++){
						echo '<span style="margin-right:74px; color:#444; padding-top:0px;">'.($any-$i).'</span>';
					}
					?>
                    <span style="margin-right:32px;color:#444; padding-top:0px;"><?php echo $any-4; ?></span>
                    </span>
                    <span style="color:#ffa101; font-size: 11px; padding-top:0px;">Casilla</span>
                    </p></label>                    
                    <label id="camp_total_actiu"><span class="width-20">Activo total</span><input type="text" name="total-actiu" id="total-actiu" class="width-40" onkeypress="return permite(event, 'num')" style="width:120px; margin-right:5px; " tabindex="5" value="<?php echo $actiu_total_1; ?>"/>
                    <?php
						for($i=1;$i<$compt_anys; $i++){
							echo '<input type="text" name="total-actiu_'.$i.'" id="total-actiu_'.$i.'" class="width-40" onkeypress="return permite(event, \'num\')" style="width:120px; margin-right:5px" tabindex="'.(12+$i).'" value="'.${"actiu_total_".($i+1)}.'"/>';
						}
					?>
                           <p class="llegenda2">10000</p> 
                    </label>
                    <label id="camp_passiu_no_corrent"><span class="width-20">Pasivo no corriente</span><input type="text" name="passiu_no_corrent" id="passiu_no_corrent" class="width-40" onkeypress="return permite(event, 'num')" style="width:120px; margin-right:5px; " tabindex="6" value="<?php echo $passiu_no_corrent_1; ?>"/>
                    <?php
						for($i=1;$i<$compt_anys; $i++){
							echo '<input type="text" name="passiu_no_corrent_'.$i.'" id="passiu_no_corrent_'.$i.'" class="width-40" onkeypress="return permite(event, \'num\')" style="width:120px; margin-right:5px" tabindex="'.(12+$i).'" value="'.${"passiu_no_corrent_".($i+1)}.'"/>';
						}
					?>
                           <p class="llegenda2">31000</p> 
                    </label>
                    <label id="camp_passiu_corrent"><span class="width-20">Pasivo corriente</span><input type="text" name="passiu_corrent" id="passiu_corrent" class="width-40" onkeypress="return permite(event, 'num')" style="width:120px; margin-right:5px; " tabindex="7" value="<?php echo $passiu_corrent_1; ?>"/>
                    <?php
						for($i=1;$i<$compt_anys; $i++){
							echo '<input type="text" name="passiu_corrent_'.$i.'" id="passiu_corrent_'.$i.'" class="width-40" onkeypress="return permite(event, \'num\')" style="width:120px; margin-right:5px" tabindex="'.(12+$i).'" value="'.${"passiu_corrent_".($i+1)}.'"/>';
						}
					?>
                           <p class="llegenda2">32000</p> 
                    </label>
                    
					<br><br><hr id="camp_hr" style="margin-left:-30px;">
					<label id="camp_perdues_guanys" style="padding-top: 0px; padding-bottom: 0px;"><h1 style="font-size:17px; color:#ffa101;">De la cuenta de pérdidas y ganancias</h1></label>
					
                    <label id="camp_despeses_personal"><span class="width-20">Gastos de personal</span><input type="text" name="despeses_personal" id="despeses_personal" class="width-40" onkeypress="return permite(event, 'num')" style="width:120px; margin-right:5px; " tabindex="11" value="<?php echo $despeses_personal_1; ?>"/>
                    <?php
						for($i=1;$i<$compt_anys; $i++){
							echo '<input type="text" name="despeses_personal_'.$i.'" id="despeses_personal_'.$i.'" class="width-40" onkeypress="return permite(event, \'num\')" style="width:120px; margin-right:5px" tabindex="'.(12+$i).'" value="'.${"despeses_personal_".($i+1)}.'"/>';
						}
					?>
                           <p class="llegenda2" style="margin-bottom:0px;">40600 <br>[Cifras con signo negativo]</p> 
                    </label>
                    <label id="camp_amortitzacio_immobilitzat"><span class="width-20">Amortización del inmovilizado</span><input type="text" name="amortitzacio_immobilitzat" id="amortitzacio_immobilitzat" class="width-40" onkeypress="return permite(event, 'num')" style="width:120px; margin-right:5px; " tabindex="11" value="<?php echo $amort_immo_1; ?>"/>
                    <?php
						for($i=1;$i<$compt_anys; $i++){
							echo '<input type="text" name="amortitzacio_immobilitzat_'.$i.'" id="amortitzacio_immobilitzat_'.$i.'" class="width-40" onkeypress="return permite(event, \'num\')" style="width:120px; margin-right:5px" tabindex="'.(12+$i).'" value="'.${"amort_immo_".($i+1)}.'"/>';
						}
					?>
                         <p class="llegenda2" style="margin-bottom:0px;">40800 <br>(Cifras con signo negativo)</p> 
                    </label>
                    <label id="camp_despeses_financeres"><span class="width-20">Gastos financieros</span><input type="text" name="despeses_financeres" id="despeses_financeres" class="width-40" onkeypress="return permite(event, 'num')" style="width:120px; margin-right:5px; " tabindex="12" value="<?php echo $despeses_financeres_1; ?>"/>
                    <?php
						for($i=1;$i<$compt_anys; $i++){
							echo '<input type="text" name="despeses_financeres_'.$i.'" id="despeses_financeres_'.$i.'" class="width-40" onkeypress="return permite(event, \'num\')" style="width:120px; margin-right:5px" tabindex="'.(12+$i).'" value="'.${"despeses_financeres_".($i+1)}.'"/>';
						}
					?>
                           <p class="llegenda2" style="margin-bottom:0px;">41500 <br>[Cifras con signo negativo]</p> 
                    </label>
                    <label id="camp_resultat_abans_impostos"><span class="width-20">Resultado antes de impuestos</span><input type="text" name="resultat_abans_impostos" id="resultat_abans_impostos" class="width-40" onkeypress="return permite(event, 'num')" style="width:120px; margin-right:5px; " tabindex="12" value="<?php echo $resultat_1; ?>"/>
                    <?php
						for($i=1;$i<$compt_anys; $i++){
							echo '<input type="text" name="resultat_abans_impostos_'.$i.'" id="resultat_abans_impostos_'.$i.'" class="width-40" onkeypress="return permite(event, \'num\')" style="width:120px; margin-right:5px" tabindex="'.(12+$i).'" value="'.${"resultat_".($i+1)}.'"/>';
						}
					?>
                           <p class="llegenda2">49300</p> 
						<span class="title-petit" style="font-size:11px; padding-left:265px"><sup>(1)</sup> Si no se desea visualizar la evolución temporal de los resultados, puede rellenarse únicamente esta columna.</span>
                    </label>
				
					
					<!--<span class="title-petit" style="color:#cccccc; font-weight:normal;float: left;padding: 10px;margin-left: -10px; margin-top:20px;">
                      (*)  No utilizar '.' para separador de miles.
                       
                    </span>-->
					
                  </div>
                  
              </fieldset>
	  
	       	  
			  <fieldset>
                <div class="titular">Guardar todos los datos [opcional]</div>
                <div style=" border:0px dotted #ccc; padding:5px; padding-bottom: 20px; border-top: none; margin-left:3%; margin-top:10px;">
				<span class="width-20">&nbsp;</span>
			      	<span class="width-50" style="color:#ffa101; font-size: 10px; float: left !important; text-align:left; line-height:1.2em">Se puede poner un título a este formulario si se desa recuperar como plantilla para próximos autodiagnósticos. i|rating permite guardar hasta 5 plantillas distintas por usuario en cada microaplicación.</span> <br/><br/>
					<label>
						<span class="width-20">Título de la plantilla</span>
                  		<input name="titol_plantilla" id="titol_plantilla" class="width-40" type="text" placeholder="" tabindex="1" style="font-size: 15px; <?php if (count($array_plantilles)>=5) echo "background-color:#eee;"; ?>" value="" <?php if (count($array_plantilles)>=5) echo "disabled"; ?> > 
						<input type="hidden" name="usu_joomla" id="usu_joomla" value="<?php echo $usu_joomla; ?>" />
						<input type="button" value="Gestionar plantillas" class="btn width-10" style="margin-left: -100px; <?php if (count($array_plantilles)==0) echo "display:none;" ?>" onclick="$('#modal_sense')[0].click();" />
						<?php if (count($array_plantilles)>=5) { ?> 
						<span class="title-petit" style="font-size:11px; padding-left:265px; color:#f00;">* Límite de plantillas alcanzado. Es necesario eliminar alguna antes de generar una nueva.</span>
						<?php } ?>
					</label>
				</div>
	  		  </fieldset>
			  
              <p class="text-right" style="margin-right: 15px;">
                  <input type="button" class="btn width-10" value="Enviar" onclick="validacio_formulari();"/>
              </p>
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
					 <br/>Recuperar formulario
				</p>
			</center>
			<div style="padding:10px; padding-top: 0px; font-style: italic; font-size: 12px;">A continuación se muestran los formularios guardados. Se pueden recuperar (o eliminar, si no se necesitan) o acceder a un nuevo formulario en blanco.
			</div>
			<?php for($i=0; $i<count($array_plantilles); $i++){ ?>
					<p style="padding-left: 30px;" class="event_desc">
						<span style="padding-right: 10px;"><span style="color: #ffa101;">•      </span><?php echo $array_plantilles[$i]["titol_plantilla"]; ?>    </span>
						<span style="float: right; margin-right: 15px;"><input type="button" class="btn" value="Recuperar" style="text-transform: capitalize" onclick="recupera_form(<?php echo $array_plantilles[$i]["id"]; ?>)"/>
						<img class="btn2" src="img/delete_icon.png" style="padding: 3.4px;" onclick="ajax_elimina_plantilla(<?php echo $array_plantilles[$i]["id"]; ?>,2)" /></span>
					</p>
			<?php } ?>
			<hr/>
			
					<p style="padding-left: 30px;" class="event_desc">
						<span style="padding-right: 10px;"><span style="color: #ffa101;">•      </span>Formulario en blanco</span>
						<span style="float: right; margin-right: 50.5px;"><input type="button" class="btn" value="Iniciar" style="text-transform: capitalize; width: 107.43px;" onClick="document.location.href='formulari2_2023.php?usjml=<?php echo $usu_joomla; ?>&conjunt=0&form=blanc';" /></span>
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
	$('#camp_actiu_corrent').hide();
	$('#camp_actiu_no_corrent').hide();
	$('#camp_patrimoni_net').hide();
		$('#camp_xifra_negocis').hide();
		$('#camp_altres_ingressos').hide();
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
					"value": "'.str_pad($array_dades[$i]['CODI'], 4,0, STR_PAD_LEFT).' - '.html_entity_decode($array_dades[$i]['NOM_CNAE_CAST']).'",
					"label": "'.str_pad($array_dades[$i]['CODI'], 4,0, STR_PAD_LEFT).' - '.html_entity_decode($array_dades[$i]['NOM_CNAE_CAST']).'"
				},';
			}else{
				echo '{
					"id": "'.str_pad($array_dades[$i]['CODI'], 4,0, STR_PAD_LEFT).'",
					"value": "'.str_pad($array_dades[$i]['CODI'], 4,0, STR_PAD_LEFT).' - '.html_entity_decode($array_dades[$i]['NOM_CNAE_CAST']).'",
					"label": "'.str_pad($array_dades[$i]['CODI'], 4,0, STR_PAD_LEFT).' - '.html_entity_decode($array_dades[$i]['NOM_CNAE_CAST']).'"
				}';
			}
		}
	  ?>
    
];
    var tags = [<?php
		for($i=0;$i<count($array_dades);$i++){
			
			if($i<(count($array_dades)-1)){
				echo '"'.str_pad($array_dades[$i]['CODI'], 4,0, STR_PAD_LEFT).' - '.html_entity_decode($array_dades[$i]['NOM_CNAE_CAST']).'",';
			}else{
				echo '"'.str_pad($array_dades[$i]['CODI'], 4,0, STR_PAD_LEFT).' - '.html_entity_decode($array_dades[$i]['NOM_CNAE_CAST']).'"';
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
$("#total-actiu").focusout(function() {
	if($("#total-actiu").val().length > 0){
		var num = parseFloat($("#total-actiu").val().replace(',','.'));
		var new_num = $("#total-actiu").val(punts_milers(punts_milers(num.toFixed(2).toString().replace('.',','))));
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
$("#total-actiu").focusin(function() {
	if($("#total-actiu").val().length > 0){
		$("#total-actiu").val(parseFloat($("#total-actiu").val().split('.').join('').replace(',','.')));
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
$("#total-actiu_'.$i.'").focusin(function() {
	if($("#total-actiu_'.$i.'").val().length > 0){
		$("#total-actiu_'.$i.'").val(parseFloat($("#total-actiu_'.$i.'").val().split(".").join("").split(".").join("").split(",").join(".")));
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
});';
	}
?>


	
//POSICIONADOR DE RENDIBILITAT	

//ROE = Resultat ordinari de l'exercici (abans d'impostos)/Patrimoni net
$("#resultat_abans_impostos").focusout(function() {
	function ROE() {
		var resultat_abans_impostos = $("#resultat_abans_impostos").val().replace(".","").split(".").join("").split(",").join(".");
		var patrimoni_net = $("#patrimoni_net").val().replace(".","").split(".").join("").split(",").join(".");
		resultat_abans_impostos = parseFloat(resultat_abans_impostos);
		patrimoni_net = parseFloat(patrimoni_net);
		return resultat_abans_impostos/patrimoni_net;
	}
	if($("#resultat_abans_impostos").val().length > 0 && $("#patrimoni_net").val().length > 0 && $("#calculadora1").val() == 1){
		var ROE = ROE().toFixed(2);
		console.log("ROE: "+ROE);
	}
});
//ROA = (Resultat ordinari de l'exercici (abans d'impostos)-Despeses financeres i similars)/Actiu total
$("#resultat_abans_impostos").focusout(function() {
	function ROA() {
		var resultat_abans_impostos = $("#resultat_abans_impostos").val().replace(".","").split(".").join("").split(",").join(".");
		var despeses_financeres = $("#despeses_financeres").val().replace(".","").split(".").join("").split(",").join(".");
		var actiu_total = $("#total-actiu").val().replace(".","").split(".").join("").split(",").join(".");
		resultat_abans_impostos = parseFloat(resultat_abans_impostos);
		despeses_financeres = parseFloat(despeses_financeres);
		actiu_total = parseFloat(actiu_total);
		return (resultat_abans_impostos-despeses_financeres)/actiu_total;
	}
	if($("#resultat_abans_impostos").val().length > 0 && $("#despeses_financeres").val().length > 0 && $("#total-actiu").val().length > 0 && $("#calculadora1").val() == 1){
		var ROA = ROA().toFixed(2);
		console.log("ROA: "+ROA);
	}
	
});

//Palanquejament financer = ((Passiu total+Patrimoni net)/Patrimoni net)*(Resultat ordinari de l'exercici (abans d'impostos)/(Resultat ordinari de l'exercici (abans d'impostos)+Despeses financeres i similars))
$("#resultat_abans_impostos").focusout(function() {
	function palanquejament_financer() {
		var resultat_abans_impostos = $("#resultat_abans_impostos").val().replace(".","").split(".").join("").split(",").join(".");		
		var passiu_corrent = $("#passiu_corrent").val().replace(".","").split(".").join("").split(",").join(".");
		var passiu_no_corrent = $("#passiu_no_corrent").val().replace(".","").split(".").join("").split(",").join(".");
		var patrimoni_net = $("#patrimoni_net").val().replace(".","").split(".").join("").split(",").join(".");
		var despeses_financeres = $("#despeses_financeres").val().replace(".","").split(".").join("").split(",").join(".");
		
		resultat_abans_impostos = parseFloat(resultat_abans_impostos);
		passiu_corrent = parseFloat(passiu_corrent);
		passiu_no_corrent = parseFloat(passiu_no_corrent);
		patrimoni_net = parseFloat(patrimoni_net);
		despeses_financeres = parseFloat(despeses_financeres);
		return ((passiu_corrent+passiu_no_corrent+patrimoni_net)/patrimoni_net)*(resultat_abans_impostos/(resultat_abans_impostos-despeses_financeres));
	}
	if($("#resultat_abans_impostos").val().length > 0 && $("#passiu_corrent").val().length > 0 && $("#passiu_no_corrent").val().length > 0 && $("#patrimoni_net").val().length > 0 && $("#despeses_financeres").val().length > 0 && $("#calculadora1").val() == 1){
		var palanquejament_financer = palanquejament_financer().toFixed(2);
		console.log("Palanquejament financer: "+palanquejament_financer);
	}
});
//Marge	= (Resultat ordinari de l'exercici (abans d'impostos)-Despeses financeres i similars)/(Import net de la xifra de negocis+Altres ingressos d'explotació)
$("#resultat_abans_impostos").focusout(function() {
	function marge() {
		var resultat_abans_impostos = $("#resultat_abans_impostos").val().replace(".","").split(".").join("").split(",").join(".");	
		var despeses_financeres = $("#despeses_financeres").val().replace(".","").split(".").join("").split(",").join(".");	
		var xifra_negocis = $("#xifra_negocis").val().replace(".","").split(".").join("").split(",").join(".");
		var altres_ingressos = $("#altres_ingressos").val().replace(".","").split(".").join("").split(",").join(".");		
		
		resultat_abans_impostos = parseFloat(resultat_abans_impostos);
		despeses_financeres = parseFloat(despeses_financeres);
		xifra_negocis = parseFloat(xifra_negocis);
		altres_ingressos = parseFloat(altres_ingressos);
		
		return (resultat_abans_impostos-despeses_financeres)/(xifra_negocis+altres_ingressos);
	}
	if($("#resultat_abans_impostos").val().length > 0 && $("#despeses_financeres").val().length > 0 && $("#xifra_negocis").val().length > 0 && $("#altres_ingressos").val().length > 0 && $("#calculadora1").val() == 1){
		var marge = marge().toFixed(2);
		console.log("Marge: "+marge);
	}
});

//Rotació = (Import net de la xifra de negocis+Altres ingressos d'explotació)/Actiu total
$("#altres_ingressos").focusout(function() {
	function rotacio() {
		var xifra_negocis = $("#xifra_negocis").val().replace(".","").split(".").join("").split(",").join(".");
		var altres_ingressos = $("#altres_ingressos").val().replace(".","").split(".").join("").split(",").join(".");
		var actiu_total = $("#total-actiu").val().replace(".","").split(".").join("").split(",").join(".");
			
		xifra_negocis = parseFloat(xifra_negocis);
		altres_ingressos = parseFloat(altres_ingressos);
		actiu_total = parseFloat(actiu_total);	
		
		return (xifra_negocis+altres_ingressos)/actiu_total;
	}
	if($("#xifra_negocis").val().length > 0 && $("#altres_ingressos").val().length > 0 && $("#total-actiu").val().length > 0 && $("#calculadora1").val() == 1){
		var rotacio = rotacio().toFixed(2);
		console.log("Rotació: "+rotacio);
	}
});
	
//CALCULADORA DE PRODUCTIVITAT	
//Productivitat del capital	(Resultat ordinari de l'exercici (abans d'impostos)-Despeses de personal-Despeses financeres i similars-Dotació a l'amortització de l'immobilitzat)/Actiu total
$("#resultat_abans_impostos").focusout(function() {
	function productivitat_capital() {
		var resultat_abans_impostos = $("#resultat_abans_impostos").val().replace(".","").split(".").join("").split(",").join(".");
		var despeses_personal = $("#despeses_personal").val().replace(".","").split(".").join("").split(",").join(".");
		var despeses_financeres = $("#despeses_financeres").val().replace(".","").split(".").join("").split(",").join(".");
		var actiu_total = $("#total-actiu").val().replace(".","").split(".").join("").split(",").join(".");
		var amortitzacio_immobilitzat = $("#amortitzacio_immobilitzat").val().replace(".","").split(".").join("").split(",").join(".");
			
		resultat_abans_impostos = parseFloat(resultat_abans_impostos);
		despeses_personal = parseFloat(despeses_personal);
		despeses_financeres = parseFloat(despeses_financeres);	
		amortitzacio_immobilitzat = parseFloat(amortitzacio_immobilitzat);
		actiu_total = parseFloat(actiu_total);
		
		return (resultat_abans_impostos-despeses_personal-despeses_financeres-amortitzacio_immobilitzat)/actiu_total;
	}
	if($("#resultat_abans_impostos").val().length > 0 && $("#despeses_personal").val().length > 0 && $("#despeses_financeres").val().length > 0 && $("#total-actiu").val().length > 0 &&  $("#amortitzacio_immobilitzat").val().length > 0 && $("#calculadora2").val() == 1){
		var productivitat_capital = productivitat_capital().toFixed(2);
		console.log("Productivitat del capital: "+productivitat_capital);
	}
});
//Cost financer mitjà = Despeses financeres i similars/Passiu total
$("#despeses_financeres").focusout(function() {
	function cost_financer_mitja() {
		var despeses_financeres = $("#despeses_financeres").val().replace(".","").split(".").join("").split(",").join(".");
		var passiu_corrent = $("#passiu_corrent").val().replace(".","").split(".").join("").split(",").join(".");
		var passiu_no_corrent = $("#passiu_no_corrent").val().replace(".","").split(".").join("").split(",").join(".");
			
		despeses_financeres = parseFloat(despeses_financeres);
		passiu_corrent = parseFloat(passiu_corrent);
		passiu_no_corrent = parseFloat(passiu_no_corrent);	
		
		return (-1)*(despeses_financeres/(passiu_corrent+passiu_no_corrent));
	}
	if($("#despeses_financeres").val().length > 0 && $("#passiu_corrent").val().length > 0 && $("#passiu_no_corrent").val().length > 0 && $("#calculadora2").val() == 1){
		var cost_financer_mitja = cost_financer_mitja().toFixed(2);
		console.log("Cost financer mitjà : "+cost_financer_mitja);
	}
});
//Productivitat del treball = (Resultat ordinari de l'exercici (abans d'impostos)-Despeses de personal-Despeses financeres i similars-Dotació a l'amortització de l'immobilitzat)/Treballadors en plantilla
$("#resultat_abans_impostos").focusout(function() {
	function productivitat_treball() {
		var resultat_abans_impostos = $("#resultat_abans_impostos").val().replace(".","").split(".").join("").split(",").join(".");
		var despeses_personal = $("#despeses_personal").val().replace(".","").split(".").join("").split(",").join(".");
		var despeses_financeres = $("#despeses_financeres").val().replace(".","").split(".").join("").split(",").join(".");
		var amortitzacio_immobilitzat = $("#amortitzacio_immobilitzat").val().replace(".","").split(".").join("").split(",").join(".");
		var num_ocupats = $("#num_ocupats").val().replace(".","").split(".").join("").split(",").join(".");
			
		resultat_abans_impostos = parseFloat(resultat_abans_impostos);
		despeses_personal = parseFloat(despeses_personal);
		despeses_financeres = parseFloat(despeses_financeres);	
		amortitzacio_immobilitzat = parseFloat(amortitzacio_immobilitzat);
		num_ocupats = parseFloat(num_ocupats);	
		
		return (resultat_abans_impostos-despeses_personal-despeses_financeres-amortitzacio_immobilitzat)/num_ocupats;
	}
	if($("#resultat_abans_impostos").val().length > 0 && $("#despeses_personal").val().length > 0 && $("#despeses_financeres").val().length > 0 && $("#amortitzacio_immobilitzat").val().length > 0 && $("#num_ocupats").val().length > 0 && $("#calculadora2").val() == 1){
		var productivitat_treball = productivitat_treball().toFixed(2);
		console.log("Productivitat del treball: "+productivitat_treball);
	}
});
//Costos laborals unitaris = (Despeses de personal/Treballadors en plantilla)/((Resultat ordinari de l'exercici (abans d'impostos)-Despeses de personal-Despeses financeres i similars-Dotació a l'amortització de l'immobilitzat)/Treballadors en plantilla)
$("#resultat_abans_impostos").focusout(function() {
	function costos_laborals_unitaris() {
		var resultat_abans_impostos = $("#resultat_abans_impostos").val().replace(".","").split(".").join("").split(",").join(".");
		var despeses_personal = $("#despeses_personal").val().replace(".","").split(".").join("").split(",").join(".");
		var despeses_financeres = $("#despeses_financeres").val().replace(".","").split(".").join("").split(",").join(".");
		var amortitzacio_immobilitzat = $("#amortitzacio_immobilitzat").val().replace(".","").split(".").join("").split(",").join(".");
		var num_ocupats = $("#num_ocupats").val().replace(".","").split(".").join("").split(",").join(".");
			
		resultat_abans_impostos = parseFloat(resultat_abans_impostos);
		despeses_personal = parseFloat(despeses_personal);
		despeses_financeres = parseFloat(despeses_financeres);	
		amortitzacio_immobilitzat = parseFloat(amortitzacio_immobilitzat);
		num_ocupats = parseFloat(num_ocupats);	
		
		return (despeses_personal/num_ocupats)/((resultat_abans_impostos-despeses_personal-despeses_financeres-amortitzacio_immobilitzat)/num_ocupats);
	}
	if($("#resultat_abans_impostos").val().length > 0 && $("#despeses_personal").val().length > 0 && $("#despeses_financeres").val().length > 0 && $("#amortitzacio_immobilitzat").val().length > 0 && $("#num_ocupats").val().length > 0 && $("#calculadora2").val() == 1){
		var costos_laborals_unitaris = costos_laborals_unitaris().toFixed(2);
		console.log("Costos laborals unitaris: "+costos_laborals_unitaris);
	}
});

//Despeses de personal per treballador = Despeses de personal/Treballadors en plantilla
$("#despeses_personal").focusout(function() {
	function despeses_personal_per_treballador() {
		var despeses_personal = $("#despeses_personal").val().replace(".","").split(".").join("").split(",").join(".");
		var num_ocupats = $("#num_ocupats").val().replace(".","").split(".").join("").split(",").join(".");
			
		despeses_personal = parseFloat(despeses_personal);
		num_ocupats = parseFloat(num_ocupats);	
		
		return (-1)*(despeses_personal/num_ocupats);
	}
	if($("#despeses_personal").val().length > 0 && $("#num_ocupats").val().length > 0 && $("#calculadora2").val() == 1){
		var despeses_personal_per_treballador = despeses_personal_per_treballador().toFixed(2);
		console.log("Despeses de personal per treballador: "+despeses_personal_per_treballador);
	}
});
	
//MARCADOR D'EQUILIBRI FINANCER	
//Endeutament = (Passiu total+Patrimoni net)/Patrimoni net
$("#patrimoni_net").focusout(function() {
	function endeutament() {
		var passiu_corrent = $("#passiu_corrent").val().replace(".","").split(".").join("").split(",").join(".");
		var passiu_no_corrent = $("#passiu_no_corrent").val().replace(".","").split(".").join("").split(",").join(".");
		var patrimoni_net = $("#patrimoni_net").val().replace(".","").split(".").join("").split(",").join(".");
			
		passiu_corrent = parseFloat(passiu_corrent);
		passiu_no_corrent = parseFloat(passiu_no_corrent);	
		patrimoni_net = parseFloat(patrimoni_net);	
		
		return (passiu_corrent+passiu_no_corrent+patrimoni_net)/patrimoni_net;
	}
	if($("#patrimoni_net").val().length > 0 && $("#passiu_corrent").val().length > 0 && $("#passiu_no_corrent").val().length > 0 && $("#calculadora3").val() == 1){
		var endeutament = endeutament().toFixed(2);
		console.log("Endeutament: "+endeutament);
	}
});
//Solvència = Actiu total/Passiu total
$("#passiu_no_corrent").focusout(function() {
	function solvencia() {
		var actiu_corrent = $("#actiu_corrent").val().replace(".","").split(".").join("").split(",").join(".");
		var actiu_no_corrent = $("#actiu_no_corrent").val().replace(".","").split(".").join("").split(",").join(".");
		var passiu_corrent = $("#passiu_corrent").val().replace(".","").split(".").join("").split(",").join(".");
		var passiu_no_corrent = $("#passiu_no_corrent").val().replace(".","").split(".").join("").split(",").join(".");

		actiu_corrent = parseFloat(actiu_corrent);	
		actiu_no_corrent = parseFloat(actiu_no_corrent);		
		passiu_corrent = parseFloat(passiu_corrent);
		passiu_no_corrent = parseFloat(passiu_no_corrent);	
		
		return (actiu_corrent+actiu_no_corrent)/(passiu_corrent+passiu_no_corrent);
	}
	if($("#actiu_corrent").val().length > 0 && $("#actiu_no_corrent").val().length > 0 && $("#passiu_corrent").val().length > 0 && $("#passiu_no_corrent").val().length > 0 && $("#calculadora3").val() == 1){
		var solvencia = solvencia().toFixed(2);
		console.log("Solvència: "+solvencia);
	}
});
//Liquiditat = Actiu corrent/Passiu corrent
$("#passiu_corrent").focusout(function() {
	function liquiditat() {
		var actiu_corrent = $("#actiu_corrent").val().replace(".","").split(".").join("").split(",").join(".");
		var passiu_corrent = $("#passiu_corrent").val().replace(".","").split(".").join("").split(",").join(".");

		actiu_corrent = parseFloat(actiu_corrent);			
		passiu_corrent = parseFloat(passiu_corrent);
		
		return actiu_corrent/passiu_corrent;
	}
	if($("#actiu_corrent").val().length > 0 && $("#passiu_corrent").val().length > 0 && $("#calculadora3").val() == 1){
		var liquiditat = liquiditat().toFixed(2);
		console.log("Liquiditat: "+liquiditat);
	}
});
//Fons de maniobra = (Patrimoni net + Passiu no corrent)/Actiu no corrent
$("#patrimoni_net").focusout(function() {
	function fons_de_maniobra() {
		var actiu_no_corrent = $("#actiu_no_corrent").val().replace(".","").split(".").join("").split(",").join(".");
		var passiu_no_corrent = $("#passiu_no_corrent").val().replace(".","").split(".").join("").split(",").join(".");
		var patrimoni_net = $("#patrimoni_net").val().replace(".","").split(".").join("").split(",").join(".");

		actiu_no_corrent = parseFloat(actiu_no_corrent);			
		passiu_no_corrent = parseFloat(passiu_no_corrent);
		patrimoni_net = parseFloat(patrimoni_net);
		
		return (patrimoni_net+passiu_no_corrent)/actiu_no_corrent;
	}
	if($("#patrimoni_net").val().length > 0 && $("#passiu_no_corrent").val().length > 0 && $("#actiu_no_corrent").val().length > 0 && $("#calculadora3").val() == 1){
		var fons_de_maniobra = fons_de_maniobra().toFixed(2);
		console.log("Fons de maniobra: "+fons_de_maniobra);
	}
});
//Autonomia financera = Patrimoni net/(Patrimoni net+Passiu total)
$("#patrimoni_net").focusout(function() {
	function autonomia_financera() {
		var passiu_corrent = $("#passiu_corrent").val().replace(".","").split(".").join("").split(",").join(".");
		var passiu_no_corrent = $("#passiu_no_corrent").val().replace(".","").split(".").join("").split(",").join(".");
		var patrimoni_net = $("#patrimoni_net").val().replace(".","").split(".").join("").split(",").join(".");

		passiu_corrent = parseFloat(passiu_corrent);			
		passiu_no_corrent = parseFloat(passiu_no_corrent);
		patrimoni_net = parseFloat(patrimoni_net);
		
		return patrimoni_net/(patrimoni_net+passiu_corrent+passiu_no_corrent);
	}
	if($("#patrimoni_net").val().length > 0 && $("#passiu_corrent").val().length > 0 && $("#passiu_no_corrent").val().length > 0 && $("#calculadora3").val() == 1){
		var autonomia_financera = autonomia_financera().toFixed(2);
		console.log("Autonomia financera: "+autonomia_financera);
	}
});

	


<?php if (empty($_GET['r']) && (empty($_GET['id_form']) || $_GET['id_form']=="") && empty($_GET['form']) && count($array_plantilles)>0) {  ?>
	$(document).ready( 
		function () { 
			$('#modal_sense')[0].click(); 
		}
	);
<?php } ?>

</script>  
 

       <input class="modal-state" id="condicions_text" type="checkbox" />
<div class="modal" style="z-index:1000">
  <label class="modal__bg" for="condicions_text" style="border:0px;"></label>
  <div class="modal__inner">
    <label class="modal__close" for="condicions_text" style="border:0"></label>
    <h2>Aviso legal</h2>
    <p>Política de Protección de Datos<br><br>
<span style="color: #444">1. Derechos de información </span>
<br>De conformidad con la Ley 15/1999, de 13 de diciembre, de protección de datos de carácter personal (LOPD) y del reglamento que la desarrolla aprobado por Real Decreto 1720/2007, de 21 de diciembre, la Agencia para la competitividad de la empresa, en adelante <span style="color: #ffa101"> IMPULSA BALEARS </span>, informa al usuario de la existencia de un fichero automatizado de datos de carácter personal, con el fin de llevar a cabo el mantenimiento y la gestión de la relación con los solicitantes de información o usuarios que han accedido a través de formularios electrónicos propios de la Agencia habilidades en el Sitio Web, o bien mediante mensajes de correo electrónico. Los ficheros han sido debidamente inscritos en la Agencia de Protección de Datos. <br> Les informamos que para el perfecto desarrollo y consecución de sus objetivos, <span style="color: #ffa101"> IMPULSA BALEARS </span> puede comunicar sus datos personales a terceras entidades que presten servicios de tratamiento de datos a favor de <span style="color: #ffa101"> IMPULSA BALEARS </span> para las finalidades anteriormente detalladas. </p> <p> ciertos servicios ofrecidos en el Sitio Web pueden contener condiciones particulares con previsiones en materia de protección de datos personales. </p> <p> <span style="color: #444">2. Finalidad</span> <br> Los datos que el usuario facilita son recogidas por <span style="color: #ffa101"> IMPULSA BALEARS </span> con el fin de gestionar su solicitud, tramitar los servicios que solicite, así como facilitarle información de los servicios que puedan resultar de su interés. </p> <p> <span style="color: #444">3. Consentimiento del usuario</span> <br> El envío de los datos, mediante el uso de los formularios electrónicos o mensajes de correo electrónico, supone el consentimiento expreso del remitente al tratamiento automatizado de los datos incluidos en los medios de comunicación indicados, al tiempo que la envío de comunicaciones por vía telemática y postal con información de nuestros servicios. El usuario también autoriza expresamente la comunicación de sus datos a terceras entidades domiciliadas tanto en territorio español como en el extranjero que presten servicios de tratamiento de datos a favor de <span style="color: #ffa101"> IMPULSA BALEARS </span> para las finalidades anteriormente indicadas. La aceptación del usuario para que sus datos sean tratados, reciba comunicaciones comerciales por vía telemática o postal oa la transferencia internacional de datos en la forma establecida en este párrafo tiene siempre un carácter revocable sin efectos retroactivos, conforme lo dispuesto en la legislación vigente. </p> El usuario garantiza que los datos personales facilitados a <span style="color: #ffa101"> IMPULSA BALEARS </span> son verdaderos y se hace responsable de comunicar al mismo cualquier modificación de estas. </p> <p> <span style="color: #444">4. Derechos de acceso, rectificación, oposición y cancelación de los usuarios</span> <br> El usuario podrá ejercer sus derechos de acceso, rectificación, oposición y cancelación al tratamiento de sus datos personales, de acuerdo con los términos y condiciones previstos en la propia LOPD, dirigiendo un escrito a <a href="mailto:info@impulsabalears.org" class="dir_mail" title="info@impulsabalears.org"> info@impulsabalears.org </a>. </p> <p> <span style="color: #444">5. Seguridad </span><br> <span style="color: #ffa101"> IMPULSA BALEARS </span> mantiene los niveles de seguridad de protección de sus datos conforme al Real Decreto 1720/2007, de 21 de diciembre, por el que se aprueba el Reglamento de desarrollo de la Ley orgánica 15/1999, de 13 de diciembre, de protección de datos de carácter personal y ha establecido todos los medios técnicos a su alcance para evitar la pérdida, mal uso, alteración, acceso no autorizado y robo de los datos que el usuario facilite a través del Sitio Web, sin perjuicio de informarle de que las medidas de seguridad en Internet no son inexpugnables. </p> <p> <span style="color: #ffa101"> IMPULSA BALEARS </span> se compromete a cumplir con el deber de secreto y confidencialidad respecto de los datos contenidos en el fichero automatizado de acuerdo con la legislación aplicable, a la vez que a conferirles un tratamiento seguro en las cesiones y movimientos internacionales de datos que , en su caso, puedan producirse. </p> <p> La Agencia para la competitivitat de la Empresa, <span style="color: #ffa101"> IMPULSA BALEARS </span>, permite la reutilización de los contenidos y de los datos para todo el mundo y sin limitación temporal ni restricción, de acuerdo con el artículo 17.1 de la Ley 19/2014, de 29 de diciembre, de transparencia, acceso a la información pública y más allá de las condiciones básicas establecidas en el artículo 8 de la Ley 37/2007 sobre la reutilización de la información del sector público (cita de la fuente, no alteración ni desnaturalización de la información y especificación de la fecha de última actualización), y siempre que no se contradiga con la licencia o aviso que pueda tener una obra y que es la que prevalece.</p>
  </div>
</div>

</body>
</html>