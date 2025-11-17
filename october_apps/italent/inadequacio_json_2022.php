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
	
$sector = '_temps_2';
//$sector = '';

require_once('../../config_impulsa/config_recursos.php');
/*$conexion = mysql_connect(DB_HOST, DB_USER, DB_PASSWORD);
mysql_select_db(DB_DATABASE);*/

function eliminar_accents($string) { 
	return str_replace( array('á','à','é','è','í','ï','ó','ò','ú','ü'), array('a','a','e','e','i','i','o','o','u','u'), $string); 
}

function cambiar_accents($string) { 
	return str_replace( array('&aacute;','&eacute;','&iacute;','&oacute;','&uacute;','&agrave;','&egrave;','&igrave;','&ograve;','&ugrave;','&iuml;','&uuml;','&Aacute;','&Eacute;','&Iacute;','&Oacute;','&Uacute;','&Aacute;','&Egrave;','&Igrave;','&Ograve;','&Ugrave;','&Iuml;','&Uuml;','&Ccedil;','&ccedil;','&Ntilde;','&ntilde;'), array('á','é','í','ó','ú','à','è','ì','ò','ù','ï','ü','Á','É','Í','Ó','Ú','À','È','Ì','Ò','Ù','Ï','Ü','Ç','ç','Ñ','ñ'), $string); 
}

// DADES 10 SUBSECTORS
$seleccio = $mysqli->query("SELECT Nom_Oferta, Nom_demanda, OB_".$ambit.$sector.''.", OM_".$ambit.$sector.''.", OA_".$ambit.$sector.''.", TOTAL_D_".$ambit.$sector.''.", TOTAL_O_".$ambit.$sector.''.", B_".$ambit.$sector.''.", M_".$ambit.$sector.''.", A_".$ambit.$sector.''." FROM taula_sexe_edat_2022 ORDER BY id");


// DADES DE 0 a 10
//$seleccio = $mysqli->query("SELECT Nom_Oferta, Nom_demanda, OB_".$ambit.''.", OM_".$ambit.''.", OA_".$ambit.''.", TOTAL_D_".$ambit.''.", TOTAL_O_".$ambit.''.", B_".$ambit.''.", M_".$ambit.''.", A_".$ambit.''." FROM taula_inadequacio_2022 ORDER BY id");

//echo "SELECT Nom_Oferta, Nom_demanda, OB_".$ambit.''.", OM_".$ambit.''.", OA_".$ambit.''.", TOTAL_D_".$ambit.''.", TOTAL_O_".$ambit.''.", B_".$ambit.''.", M_".$ambit.''.", A_".$ambit.''." FROM taula_inadequacio_2021 ORDER BY id";


$array_cat = array();

while($row_cat = mysqli_fetch_assoc($seleccio)){
  $array_cat[] = $row_cat;
  
}


$seleccio_ambit = $mysqli->query("SELECT * FROM taula_ambits_2022 WHERE codi_sector=".$ambit." ORDER BY id");


$array_ambit = array();

while($row_ambit = mysqli_fetch_assoc($seleccio_ambit)){
  $array_ambit[] = $row_ambit;
  
}

//print_r($array_cat);
$noms_ambits=array('Agricultura, ramaderia, silvicultura i pesca','Indústria de l’alimentació, el tèxtil, el cuiro, la fusta i el paper','Indústria extractiva, energètica, metal·lúrgica, química, fabricació de plàstics i cautxú, subministrament d’aigua i gestió de residus','Fabricació de maquinària, equipament elèctric i material de transport','Construcció','Comerç, reparacions i hoteleria','Transport, emmagatzematge, informació i comunicacions','Intermediació financera, assegurances, immobiliària, serveis professionals, científics, tècnics i administratius','Administració pública, educació i sanitat','Altres serveis','Total');
?>
<html>
    <head>
        <title>i|talent</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <script type="text/javascript">
			function valueselect(sel) {
			  var value = sel.options[sel.selectedIndex].value;
			  window.location.href = "inadequacio_json_2021.php?ambit="+value;
		   }
		</script>
        
        <style>
	
	  body{
	  font-family:"Raleway",Arial, Helvetica, sans-serif;
	  font-size:13px;
	  
	  }
		
	  .selector {
		position:absolute;
		left:9px; 
		
		margin-top:0px; 
		border:1px dashed #ccc; 
		margin-right:10px; 
		width:1168px; 
		height:25px;
		top:7px;
		z-index:1000;
		padding-bottom:10px;
	  }
	  
	
	
	  </style>
    </head>
<body>

            <form id="form1" name="form1" style="margin:10px;">&Aacute;mbito productivo:  
                <select id="enterprisebox" onChange="javascript:valueselect(this)" style="width:280px" >
                    <option id="cap" disabled>Selecciona uno </option>
                    <?php
                        for($i=0;$i<count($noms_ambits);$i++){
                            echo "<option value='".$i."' "; if($i==$ambit){echo"selected";}; echo">".$noms_ambits[$i]."</option>";
                        }
                    ?>
                    
                </select>
            </form>
       
  
        <div style="position:absolute; top:100px; width:100%; border:1px dashed #ccc; padding:20px">
        	<?php 
			$total_oferta=$array_cat[2]['TOTAL_O_'.$ambit.$sector.''] + $array_cat[1]['TOTAL_O_'.$ambit.$sector.''] + $array_cat[0]['TOTAL_O_'.$ambit.$sector.''];
			$total_demanda=$array_cat[2]['TOTAL_D_'.$ambit.$sector.''] + $array_cat[1]['TOTAL_D_'.$ambit.$sector.''] + $array_cat[0]['TOTAL_D_'.$ambit.$sector.''];

			$dades='{"nodes":[<br>
				
	{"name":"'.$array_cat[2]['Nom_Oferta'].'","ocupats_total": '.$array_cat[2]['TOTAL_O_'.$ambit.$sector.''].',"percentatge":'.round((((int)$array_cat[2]['TOTAL_O_'.$ambit.$sector.''.'']/(int)$total_oferta)*100),1).'},<br>
	{"name":"'.$array_cat[1]['Nom_Oferta'].'","ocupats_total": '.$array_cat[1]['TOTAL_O_'.$ambit.$sector.''].',"percentatge":'.round((((int)$array_cat[1]['TOTAL_O_'.$ambit.$sector.''.'']/(int)$total_oferta)*100),1).'},<br>
	{"name":"'.$array_cat[0]['Nom_Oferta'].'","ocupats_total": '.$array_cat[0]['TOTAL_O_'.$ambit.$sector.''].',"percentatge":'.round((((int)$array_cat[0]['TOTAL_O_'.$ambit.$sector.''.'']/(int)$total_oferta)*100),1).'},<br>
	{"name":"'.$array_cat[2]['Nom_demanda'].'","ocupats_total":'.$array_cat[2]['TOTAL_D_'.$ambit.$sector.''].',"percentatge":'.round((((int)$array_cat[2]['TOTAL_D_'.$ambit.$sector.''.'']/(int)$total_demanda)*100),1).'},<br>
	{"name":"'.$array_cat[1]['Nom_demanda'].'","ocupats_total":'.$array_cat[1]['TOTAL_D_'.$ambit.$sector.''].',"percentatge":'.round((((int)$array_cat[1]['TOTAL_D_'.$ambit.$sector.''.'']/(int)$total_demanda)*100),1).'},<br>
	{"name":"'.$array_cat[0]['Nom_demanda'].'","ocupats_total":'.$array_cat[0]['TOTAL_D_'.$ambit.$sector.''].',"percentatge":'.round((((int)$array_cat[0]['TOTAL_D_'.$ambit.$sector.''.'']/(int)$total_demanda)*100),1).'}<br>
	],<br>
	"links":[<br>
	{"source":2,"target":5,"value":'.$array_cat[0]['B_'.$ambit.$sector.''].',"ocupats":'.$array_cat[0]['OB_'.$ambit.$sector.''].',"ocupats_total_nivell": '.$array_cat[0]['TOTAL_O_'.$ambit.$sector.''].',"ocupats_total_categoria": '.$array_cat[0]['TOTAL_D_'.$ambit.$sector.''].'},<br>
	{"source":1,"target":5,"value":'.$array_cat[0]['M_'.$ambit.$sector.''].',"ocupats":'.$array_cat[0]['OM_'.$ambit.$sector.''].',"ocupats_total_nivell": '.$array_cat[1]['TOTAL_O_'.$ambit.$sector.''].',"ocupats_total_categoria": '.$array_cat[0]['TOTAL_D_'.$ambit.$sector.''].'},<br>
	{"source":0,"target":5,"value":'.$array_cat[0]['A_'.$ambit.$sector.''].',"ocupats":'.$array_cat[0]['OA_'.$ambit.$sector.''].',"ocupats_total_nivell": '.$array_cat[2]['TOTAL_O_'.$ambit.$sector.''].',"ocupats_total_categoria": '.$array_cat[0]['TOTAL_D_'.$ambit.$sector.''].'},<br>
	{"source":2,"target":4,"value":'.$array_cat[1]['B_'.$ambit.$sector.''].',"ocupats":'.$array_cat[1]['OB_'.$ambit.$sector.''].',"ocupats_total_nivell": '.$array_cat[0]['TOTAL_O_'.$ambit.$sector.''].',"ocupats_total_categoria": '.$array_cat[1]['TOTAL_D_'.$ambit.$sector.''].'},<br>
	{"source":1,"target":4,"value":'.$array_cat[1]['M_'.$ambit.$sector.''].',"ocupats":'.$array_cat[1]['OM_'.$ambit.$sector.''].',"ocupats_total_nivell": '.$array_cat[1]['TOTAL_O_'.$ambit.$sector.''].',"ocupats_total_categoria": '.$array_cat[1]['TOTAL_D_'.$ambit.$sector.''].'},<br>
	{"source":0,"target":4,"value":'.$array_cat[1]['A_'.$ambit.$sector.''].',"ocupats":'.$array_cat[1]['OA_'.$ambit.$sector.''].',"ocupats_total_nivell": '.$array_cat[2]['TOTAL_O_'.$ambit.$sector.''].',"ocupats_total_categoria": '.$array_cat[1]['TOTAL_D_'.$ambit.$sector.''].'},<br>
	{"source":2,"target":3,"value":'.$array_cat[2]['B_'.$ambit.$sector.''].',"ocupats":'.$array_cat[2]['OB_'.$ambit.$sector.''].',"ocupats_total_nivell": '.$array_cat[0]['TOTAL_O_'.$ambit.$sector.''].',"ocupats_total_categoria": '.$array_cat[2]['TOTAL_D_'.$ambit.$sector.''].'},<br>
	{"source":1,"target":3,"value":'.$array_cat[2]['M_'.$ambit.$sector.''].',"ocupats":'.$array_cat[2]['OM_'.$ambit.$sector.''].',"ocupats_total_nivell": '.$array_cat[1]['TOTAL_O_'.$ambit.$sector.''].',"ocupats_total_categoria": '.$array_cat[2]['TOTAL_D_'.$ambit.$sector.''].'},<br>
	{"source":0,"target":3,"value":'.$array_cat[2]['A_'.$ambit.$sector.''].',"ocupats":'.$array_cat[2]['OA_'.$ambit.$sector.''].',"ocupats_total_nivell": '.$array_cat[2]['TOTAL_O_'.$ambit.$sector.''].',"ocupats_total_categoria": '.$array_cat[2]['TOTAL_D_'.$ambit.$sector.''].'}<br>
	<br>
	]}<br>';
			//echo $total_oferta.'<br><br>';
			echo $dades; 
	


			?>
        </div>
        
  </body>
</html>