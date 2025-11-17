<!DOCTYPE html>
<?php
if(!isset($_GET["ambit"])){
			$ambit=10;
			
		}else{
			$ambit = $_GET["ambit"];
		}
		
function contiene($haystack, $needle){
		$pos = strpos($haystack, $needle);
		if($pos === false) {
			return false;
		}else{
			return true;
		}
	}

require_once('../../config_impulsa/config_recursos.php');
/*$conexion = mysql_connect(DB_HOST, DB_USER, DB_PASSWORD);
mysql_select_db(DB_DATABASE);*/

function eliminar_accents($string) { 
	return str_replace( array('á','à','é','è','í','ï','ó','ò','ú','ü'), array('a','a','e','e','i','i','o','o','u','u'), $string); 
}

function cambiar_accents($string) { 
	return str_replace( array('&aacute;','&eacute;','&iacute;','&oacute;','&uacute;','&agrave;','&egrave;','&igrave;','&ograve;','&ugrave;','&iuml;','&uuml;','&Aacute;','&Eacute;','&Iacute;','&Oacute;','&Uacute;','&Aacute;','&Egrave;','&Igrave;','&Ograve;','&Ugrave;','&Iuml;','&Uuml;','&Ccedil;','&ccedil;','&Ntilde;','&ntilde;'), array('á','é','í','ó','ú','à','è','ì','ò','ù','ï','ü','Á','É','Í','Ó','Ú','À','È','Ì','Ò','Ù','Ï','Ü','Ç','ç','Ñ','ñ'), $string); 
}

$seleccio = $mysqli->query("SELECT * FROM taula_empresa_2023");


$array_cat = array();

while($row_cat = mysqli_fetch_assoc($seleccio)){
  $array_cat[] = $row_cat;
  
}

//print_r($array_cat);

?>
<html>
    <head>
        <title>Estructura - array</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
       
    </head>
<body>

  
        <div style="position:absolute; top:10px; width:80%; padding:20px">
        	<?php 
			//array de dades bolles
			$dades="";
			for($i=1;$i<count($array_cat);$i++){
				if($array_cat[$i]['VAR_GRANEMPRESA'] == ''){
					$variacio_gran = 0;
				}else{
					$variacio_gran = $array_cat[$i]['VAR_GRANEMPRESA'];
				}
				if($array_cat[$i]['VAR_MICROEMPRESES'] == ''){
					$variacio_micro = 0;
				}else{
					$variacio_micro = $array_cat[$i]['VAR_MICROEMPRESES'];
				}
				if($array_cat[$i]['VAR_TREB_PETITA'] == ''){
					$variacio_petita = 0;
				}else{
					$variacio_petita = $array_cat[$i]['VAR_PETITAEMPRESA'];
				}
				if($array_cat[$i]['VAR_PETITAEMPRESA'] == ''){
					$variacio_mitjana = 0;
				}else{
					$variacio_mitjana = $array_cat[$i]['VAR_MITJANAEMPRESA'];
				}
				//$dades='{"name":"Benefits Programs","positions":{"total":{"x":308,"y":229},"department":{"x":225,"y":476}},"id":302,"budget_2012":66161000,"change":0.14342286241139,"budget_2013":75650000,"department":"Veterans Affairs","discretion":"Mandatory"},';
				$dades.='{"name":"'.$array_cat[$i]['NOM_CAT'].'","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":'.$array_cat[$i]['CNAE2009'].'001,"budget_2012":0,"change":1,"budget_2013":'.$array_cat[$i]['EMP_MICROEMPRESES'].'00000,"department":"MICROEMPRESA","discretion":"PROVA","sector":'.$array_cat[$i]['EMP_TOTAL'].',"tram":97248,"empreses":'.$array_cat[$i]['EMP_MICROEMPRESES'].',"variacio":'.$variacio_micro.'},{"name":"'.$array_cat[$i]['NOM_CAT'].'","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":'.$array_cat[$i]['CNAE2009'].'002,"budget_2012":0,"change":2,"budget_2013":'.$array_cat[$i]['EMP_PETITAEMPRESA'].'00000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":'.$array_cat[$i]['EMP_TOTAL'].',"tram":3470,"empreses":'.$array_cat[$i]['EMP_PETITAEMPRESA'].',"variacio":'.$variacio_petita.'},{"name":"'.$array_cat[$i]['NOM_CAT'].'","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":'.$array_cat[$i]['CNAE2009'].'003,"budget_2012":0,"change":3,"budget_2013":'.$array_cat[$i]['EMP_MITJANAEMPRESA'].'00000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":'.$array_cat[$i]['EMP_TOTAL'].',"tram":446,"empreses":'.$array_cat[$i]['EMP_MITJANAEMPRESA'].',"variacio":'.$variacio_mitjana.'},{"name":"'.$array_cat[$i]['NOM_CAT'].'","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":'.$array_cat[$i]['CNAE2009'].'004,"budget_2012":0,"change":4,"budget_2013":'.$array_cat[$i]['EMP_GRANEMPRESA'].'00000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":'.$array_cat[$i]['EMP_TOTAL'].',"tram":72,"empreses":'.$array_cat[$i]['EMP_GRANEMPRESA'].',"variacio":'.$variacio_gran.'},';
				//echo $total_oferta.'<br><br>';
				
	
			}
			
			echo substr($dades,0,-1); 
			
			for($i=1;$i<count($array_cat);$i++){
				$categories .= '"'.$array_cat[$i]['NOM_CAT'].'",';
			}
			//echo $categories;
			
			//Informacio categories
			//{"label":"PETITA EMPRESA","total":31608000,"num_children":8,"short_label":"PETITA EMPRESA"},
			for($i=1;$i<count($array_cat);$i++){
				$info_categories .= '{"label":"'.$array_cat[$i]['NOM_CAT'].'","total":31608000,"num_children":8,"short_label":"'.$array_cat[$i]['NOM_CAT'].'"},';
			}
			//echo $info_categories;
			?>
        </div>
        
  </body>
</html>