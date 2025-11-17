<?php
    require_once('../../config_impulsa/config_recursos_test.php');
	$ordenacio = ' ORDER BY id_cluster ASC, id ASC';
	$id;
	$illa='balears';
	/*variable per saber si ve de fitxa i hem de posar la capçalera*/
$fitxa ="";
if (!empty($_GET["fitxa"])) $fitxa = $_GET["fitxa"];
	
	if(empty($_GET['cluster'])){
		$id=100;
		
	}else{
		$id=$_GET['cluster'];
	}
if (!empty($_GET['illa'])) $illa = $_GET['illa'];
	
    /*$conexion = mysql_connect(DB_HOST, DB_USER, DB_PASSWORD);
    mysql_select_db(DB_DATABASE);*/
	
	function eliminar_accents($string) { 
	return str_replace( array('á','à','é','è','í','ï','ó','ò','ú','ü'), array('a','a','e','e','i','i','o','o','u','u'), $string); 
	}
	
	function cambiar_accents($string) { 
		return str_replace( array('&aacute;','&eacute;','&iacute;','&oacute;','&uacute;','&agrave;','&egrave;','&igrave;','&ograve;','&ugrave;','&iuml;','&uuml;','&Aacute;','&Eacute;','&Iacute;','&Oacute;','&Uacute;','&Aacute;','&Egrave;','&Igrave;','&Ograve;','&Ugrave;','&Iuml;','&Uuml;','&Ccedil;','&ccedil;','&Ntilde;','&ntilde;'), array('á','é','í','ó','ú','à','è','ì','ò','ù','ï','ü','Á','É','Í','Ó','Ú','À','È','Ì','Ò','Ù','Ï','Ü','Ç','ç','Ñ','ñ'), $string); 
	}

$seleccio_clusters = $mysqli->query('SELECT count(*) as total_clusters FROM taula_clusters_'.$illa.'_2020 WHERE id < 100 AND 2020_cartera_clusters > 0'.$ordenacio);
$resultat_clusters = mysqli_fetch_array($seleccio_clusters);

$seleccio_clusters_llista = $mysqli->query('SELECT ci.id_cluster AS id_cluster, ci.id as id, ci.nom_cat as nom_cat, cb.sector as sector FROM taula_clusters_'.$illa.'_2020 ci INNER JOIN taula_clusters_balears_2020 cb ON ci.id_cluster = cb.id_cluster WHERE cb.sector IS NOT NULL AND ci.id < 100 AND ci.radi > 0 AND ci.2020_cartera_clusters > 0 ORDER BY sector ASC, nom_cat ASC');
$array_clusters_llista = array();

while($row_clusters_llista = mysqli_fetch_assoc($seleccio_clusters_llista)){
  $array_clusters_llista[] = $row_clusters_llista;
  
}

//echo $resultat_clusters['total_clusters'];

$seleccio_segments = $mysqli->query('SELECT count(*) as total_segments FROM taula_clusters_'.$illa.'_2020 WHERE id > 100 AND 2020_cartera_clusters > 0'.$ordenacio);
$resultat_segments = mysqli_fetch_array($seleccio_segments);

//echo $resultat_segments['total_segments'];

$seleccio_teixit = $mysqli->query('SELECT FORMAT(sum(2020_teixit_productiu),1) as suma_teixit FROM taula_clusters_'.$illa.'_2020 WHERE id < 100 AND 2020_teixit_productiu > 0'.$ordenacio);
$resultat_teixit = mysqli_fetch_array($seleccio_teixit);

//echo $resultat_teixit['suma_teixit'];

if($id==100){
$seleccio = $mysqli->query('SELECT * FROM taula_clusters_'.$illa.'_2020 WHERE 1=1'.$ordenacio);
}else{
	$seleccio = $mysqli->query('SELECT * FROM taula_clusters_'.$illa.'_2020 WHERE id_cluster='.$id.$ordenacio);
}

$array_radi = array();

while($row_radi = mysqli_fetch_assoc($seleccio)){
  $array_radi[] = $row_radi;
  
}

$seleccio_clusters = $mysqli->query('SELECT * FROM taula_clusters_'.$illa.'_2020 WHERE id < 100 AND radi > 0 AND id<>44 ORDER BY nom_cat ASC');

$array_clusters = array();

while($row_clusters = mysqli_fetch_assoc($seleccio_clusters)){
  $array_clusters[] = $row_clusters;
  
}



/////CREACIÓ DE BOLLES (llevar coma final del text creat)/////
$codi_infografia="";
for($i=0;$i<count($array_radi);$i++){
	
	if($id==100){
		if($array_radi[$i]['id']<100 && $array_radi[$i]['radi']>0){
			
			$codi_infografia .= '{
				 "name": "'.$array_radi[$i]['nom_cat'].'","color":"#ffa101", "id": "'.$array_radi[$i]['id'].'", "size": ';
			if($id==100){
				$codi_infografia .= $array_radi[$i]['radi'];
			}else{
				$codi_infografia .= ((int)str_replace('.','',$array_radi[$i]['radi']))/30;
			}
			$codi_infografia .= ', "cartera_clusters": "'.$array_radi[$i]['2020_cartera_clusters'].'", "teixit_productiu": "'.$array_radi[$i]['2020_teixit_productiu'].'",
				 "children": [';
			
			
		}else{
			if($array_radi[$i]['radi']>0){
			
					$codi_infografia .=  '{"name": "'.$array_radi[$i]['nom_cat'].'", "id": "'.$array_radi[$i]['id'].'", "size": ';
						if($id==100){
							$codi_infografia .= $array_radi[$i]['radi'];
						}else if($id==23){
							$codi_infografia .= ((int)str_replace('.','',$array_radi[$i]['radi']))/150;
						}else if($id==7 || $id==45){
							$codi_infografia .= ((int)str_replace('.','',$array_radi[$i]['radi']))/100;
						}else{
							$codi_infografia .= ((int)str_replace('.','',$array_radi[$i]['radi']))/30;
						}
					$codi_infografia .= ',"color":"#444", "cartera_clusters": "'.$array_radi[$i]['2020_cartera_clusters'].'", "teixit_productiu": "'.$array_radi[$i]['2020_teixit_productiu'].'"},';
			}	
		}
		
		if(($i<count($array_radi)-1) && $array_radi[($i+1)]['id']<100 && $array_radi[($i+1)]['radi']>0){
			$codi_infografia .=  ']},';
		}
	}else{
		if($array_radi[$i]['id']<100 && $array_radi[$i]['radi']>0){
			
			$codi_infografia .= '{
				 "name": "'.$array_radi[$i]['nom_cat'].'","color":"#ffa101", "id": "'.$array_radi[$i]['id'].'", "size": ';
			if($id==100){
				$codi_infografia .= $array_radi[$i]['radi'];
			}else{
				$codi_infografia .= $array_radi[$i]['radi100'];
			}
			$codi_infografia .= ', "cartera_clusters": "'.$array_radi[$i]['2020_cartera_clusters'].'", "teixit_productiu": "'.$array_radi[$i]['2020_teixit_productiu'].'",
				 "children": [';
			
			
		}else{
			if($array_radi[$i]['radi']>0){
			
					$codi_infografia .=  '{"name": "'.$array_radi[$i]['nom_cat'].'", "id": "'.$array_radi[$i]['id'].'", "size": ';
						if($id==100){
							$codi_infografia .= $array_radi[$i]['radi'];
						}else{
							$codi_infografia .= $array_radi[$i]['radi100'];
						}
					$codi_infografia .= ',"color":"#444", "cartera_clusters": "'.$array_radi[$i]['2020_cartera_clusters'].'", "teixit_productiu": "'.$array_radi[$i]['2020_teixit_productiu'].'"},';
			}	
		}
		
		if(($i<count($array_radi)-1) && $array_radi[($i+1)]['id']<100 && $array_radi[($i+1)]['radi']>0){
			$codi_infografia .=  ']},';
		}
	}
	
}
if($array_radi[0]['radi']==0){
	$codi_infografia = substr($codi_infografia,3,-1).']}';
}else{
	$codi_infografia = substr($codi_infografia,0,-1).']}';
}
/////FI CREACIÓ DE BOLLES/////

$codi_condicio="";
/////CREACIÓ DE CONDICIONS CLÚSTERS/////
for($i=0;$i<count($array_radi);$i++){

	if($id==100){
		$codi_condicio .= "else if(d.id=='".$array_radi[$i]['id']."'){return ";
		
			$codi_condicio .= $array_radi[$i]['radi'];
		
		
		$codi_condicio .= ";}";
		
	}else{
		if($array_radi[$i]['id']<100){
			$codi_condicio .= "else if(d.id=='".$array_radi[$i]['id']."'){return ";
			
				$codi_condicio .= '100';
			
			
			$codi_condicio .= ";}";
		}
	}
	
}
/////FI CREACIÓ DE CONDICIONS CLÚSTERS/////

?>

<!DOCTYPE html>
<html>
  <!-- Use the Source, Luke -->
  <head>
    <title>Cl&uacute;sters</title>
    <meta http-equiv="Content-Type" content="text/html;charset=utf-8">
    <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/estils.css">
    <style type="text/css">
		body{
			font-family: Inter,Arial,sans-serif;
		  font-size:15px;
		}
		a {
		color:#ffffff;
		
		}
		a:hover {
		color:#ffffff;
		text-decoration:underline;
		
		}
		circle.node {
		  cursor: pointer;
		  stroke: #ff0000;
		  stroke-width: 1px;
		}
		
		circle.node.directory {
		  stroke: #ff0000;
		  stroke-width: 3px;
		}
		
		circle.node.collapsed {
		  stroke: #ccc;
		  stroke-width: 1px;
		}
		
		.nodetext {
		  fill: #252929;
		  font-family: Inter,Arial,sans-serif;
		  text-shadow: 0 0 0.2em white;
		}
		
		line.link {
		  fill: none;
		  stroke: #ccc;
		  stroke-width: 1px;
		  
		}
		
		div.tooltip {
		  position: absolute;	
		  text-align: center;	
		  width: 250px;	
			
		  padding: 5px;	
		  font-family: Inter,Arial,sans-serif;
		  font-size:14px;
		  
		 /*  pointer-events: none;	This line needs to be removed */
			
		}
		.contingut_clusters{

		 
			border:0px solid #ccc; 
			width:330px; 
			position:absolute; 
			top:25px; 
			left:780px;
			padding-left:10px;
			padding-right:10px;
			padding-bottom:10px;
			
			z-index:100;
		}
		
		.llegenda{
		
			border:0px solid #ccc; 
			width:240px; 
			position:absolute; 
			top:25px; 
			left:40px;
			padding:10px;
			font-size:13px;
			z-index:100;
		}
		 .graph {
                width: 100%; /* width and height are arbitrary, just make sure the #bar styles are changed accordingly */
                height: 30px;
                border: 0px solid #888; 
                background: rgb(168,168,168);
				margin-left:-35px;
                background: linear-gradient(top, rgba(168,168,168,1) 0%,rgba(204,204,204,1) 23%);
                position: relative;
				border-radius: 4px;
			  
            }
			#barra_taronja {
                height: 30px; /* Not 30px because the 1px top-border brings it up to 30px to match #graph */
                background: #ffa101;  
				border-radius: 4px;
            }
            #barra_taronja p { position: absolute; text-align: left; width: 100%; margin: 0; line-height: 30px; padding-left:5px; color:#fff}

		#cap_fitxa{
			width: 1150px; 
			padding: 10px;
			font-size: 20px !important;
			/*font-weight: lighter;*/
			font-family: Inter,Arial,sans-serif;
			border-bottom: 1px solid #ccc;
			color:#ffa101;
			margin-bottom: 30px;
		}


		.detall_cluster{
			width:340px; 
			box-shadow: 0px 0px 4px 4px #ccc;
			padding:10px; 
			position:absolute; 
			left:780px; 
			top:90px; 
			font-size:14px;
		}
    </style>
  
 
    <script type="text/javascript">
function valueselect(sel) {
      var value = sel.options[sel.selectedIndex].value;
      window.location.href = "index_ca.php?cluster="+value+"&illa=<?php echo $illa; ?>";
   }
</script>
  </head>
  <body>
<div id="cap_fitxa" style="display: <?php if ($fitxa==1) echo "block"; else echo "none"; ?>">
	<table style="width: 100%; vertical-align: bottom !important;">
		<tr>
			<td style="width: 40px;"><img src="//impulsabalears.org/images/icones_30_30/i_cluster.png"/></td>
			<td style="vertical-align: bottom !important;">i|clúster</td>
			<td style="text-align: left;align-self: "><span style="float:right; color:#444; font-size: 16px;">Accedeix al contingut complet <a href="//www.impulsabalears.org/index.php/ca/recursos/i-eines/i-cl%C3%BAster/cluster-mapping" style="color: #ffa101; text-decoration: none;" target="_blank">aquí</a></span></td>
		</tr>
	</table>
</div>
  
  <?php 
  
  $seleccio_dades_cluster = $mysqli->query('SELECT * FROM taula_clusters_'.$illa.'_2020 WHERE id ='.$id.$ordenacio);
$array_dades_cluster = array();

while($row_dades_cluster = mysqli_fetch_assoc($seleccio_dades_cluster)){
  $array_dades_cluster[] = $row_dades_cluster;
  
}

  $seleccio_dades = $mysqli->query('SELECT max(2010_posicio) AS clusters_2010, max(2020_posicio) AS clusters_2020 FROM taula_clusters_'.$illa.'_2020 WHERE id < 100 AND id<>44 ORDER BY nom_cat');
$array_dades = array();

$array_dades = mysqli_fetch_array($seleccio_dades);

  	if($id!=100){
	echo '<div class="detall_cluster">
  <table style="width:100%">
  <tr>
  </tr>
  <tr>
  <td colspan="3" style="color:#444; font-weight:bold;font-size:15px; padding:15px;"><center>'.$array_dades_cluster[0]['nom_cat'].'</center></td>
  </tr>
  <tr>
  <td style="color:#444; font-weight:bold; padding:5px; width:175px !important;">Presència</td><td style="color:#444; font-weight:bold; padding:5px"><center>2020</center></td><td style="color:#444; font-weight:bold; padding:5px"><center>2010</center></td>
  </tr>
  <tr>
  <td style="background:#ffffff; color:#ffa101; padding:5px; border-bottom:1px solid #444">Posici&oacute; a la cartera</td><td style="background:#fff; color:#444; padding:5px; border-bottom:1px solid #444"><center>'.$array_dades_cluster[0]['2020_posicio'].'/'.$resultat_clusters['total_clusters'].'</center></td><td style="background:#fff; color:#444; padding:5px; border-bottom:1px solid #444"><center>';
  if($array_dades_cluster[0]['2010_posicio'] != null){
  	echo $array_dades_cluster[0]['2010_posicio'].'/'.$array_dades['clusters_2010'];
  }else{
	  echo '-';
  }
  echo '</center></td>
  </tr>
  <tr>
  <td style="background:#ffffff; color:#ffa101; padding:5px; border-bottom:1px solid #444">% Cartera de cl&uacute;sters</td><td style="background:#fff; color:#444; padding:5px; border-bottom:1px solid #444"><center>'.number_format($array_dades_cluster[0]['2020_cartera_clusters'], 2, ',', ' ').'%</center></td><td style="background:#fff; color:#444; padding:5px; border-bottom:1px solid #444"><center>';
  if($array_dades_cluster[0]['2010_cartera_clusters'] != '0'){
  	echo number_format($array_dades_cluster[0]['2010_cartera_clusters'], 2, ',', ' ').'%';
  }else{
	  echo '-';
  }
  echo '</center></td>
  </tr>
  <tr>
  <td style="background:#ffffff; color:#ffa101; padding:5px; border-bottom:0px solid #ffa101"">% Teixit productiu</td><td style="background:#fff; color:#444; padding:5px; border-bottom:0px solid #ffa101"><center>';
  
  	  if($array_dades_cluster[0]['2020_teixit_productiu'] < 0.005){
		  echo '< 0,01%';
	  }else{
		  echo number_format($array_dades_cluster[0]['2020_teixit_productiu'], 2, ',', ' ').'%';
	  }
  
  echo '</center></td>
  <td style="background:#fff; color:#444; padding:5px; border-bottom:0px solid #ffa101">
  <center>';
   if($array_dades_cluster[0]['2010_teixit_productiu'] != '0'){
	  if($array_dades_cluster[0]['2010_teixit_productiu'] < 0.005){
		  echo '< 0,01%';
	  }else{
		  echo number_format($array_dades_cluster[0]['2010_teixit_productiu'], 2, ',', ' ').'%';
	  }
  	 
  }else{
	  echo '-';
  }
  echo '
  </center>
  </td>
  </tr>
  <tr>
  <td style="color:#444; font-weight:bold; padding:5px; padding-top:15px;">Composici&oacute;</td><td style="color:#444; font-weight:bold; padding:5px; padding-top:15px;"><center>2020</center></td><td style="color:#444; font-weight:bold; padding:5px; padding-top:15px;"><center>2010</center></td>
  </tr>
  <tr>
  <td style="background:#ffffff; color:#ffa101; padding:5px; border-bottom:1px solid #444;">Segments productius</td><td style="background:#fff; color:#444; padding:5px; border-bottom:1px solid #444"><center>'.$array_dades_cluster[0]['2020_segments'].'</center></td><td style="background:#fff; color:#444; padding:5px; border-bottom:1px solid #444"><center>';
  if($array_dades_cluster[0]['2010_segments'] != '0'){
  	 echo $array_dades_cluster[0]['2010_segments'];
  }else{
	  echo '-';
  }
  echo '</center></td>
  </tr>
  <tr>
  <td style="background:#ffffff; color:#ffa101; padding:5px; "> Agricultura</td><td style="background:#fff; color:#444; padding:5px;"><center>'.number_format($array_dades_cluster[0]['2020_a'], 2, ',', ' ').'%</center></td><td style="background:#fff; color:#444; padding:5px;"><center>';
  if($array_dades_cluster[0]['2010_a'] != null && $array_dades_cluster[0]['2010_a'] != '-'){
  	 echo number_format($array_dades_cluster[0]['2010_a'], 2, ',', ' ').'%';
  }else{
	  echo '-';
  }  
  echo '</center></td>
  </tr>
  <tr>
  <td style="background:#ffffff; color:#ffa101; padding:5px; "> Ind&uacute;stria</td><td style="background:#fff; color:#444; padding:5px;"><center>'.number_format($array_dades_cluster[0]['2020_i'], 2, ',', ' ').'%</center></td><td style="background:#fff; color:#444; padding:5px;"><center>';
  if($array_dades_cluster[0]['2010_i'] != null && $array_dades_cluster[0]['2010_i'] != '-'){
  	 echo number_format($array_dades_cluster[0]['2010_i'], 2, ',', ' ').'%';
  }else{
	  echo '-';
  }  
  echo '</center></td>
  </tr>
  <tr>
  <td style="background:#ffffff; color:#ffa101; padding:5px; "> Construcci&oacute;</td><td style="background:#fff; color:#444; padding:5px;"><center>'.number_format($array_dades_cluster[0]['2020_c'], 2, ',', ' ').'%</center></td><td style="background:#fff; color:#444; padding:5px;"><center>';
  if($array_dades_cluster[0]['2010_c'] != null && $array_dades_cluster[0]['2010_c'] != '-'){
  	 echo number_format($array_dades_cluster[0]['2010_c'], 2, ',', ' ').'%';
  }else{
	  echo '-';
  }  
  echo '</center></td>
  </tr>
  <tr>
  <td style="background:#ffffff; color:#ffa101; padding:5px; "> Serveis</td><td style="background:#fff; color:#444; padding:5px;"><center>'.number_format($array_dades_cluster[0]['2020_s'], 2, ',', ' ').'%</center></td><td style="background:#fff; color:#444; padding:5px;"><center>';
  if($array_dades_cluster[0]['2010_s'] != null && $array_dades_cluster[0]['2010_s'] != '-'){
  	 echo number_format($array_dades_cluster[0]['2010_s'], 2, ',', ' ').'%';
  }else{
	  echo '-';
  }  
  echo '</center></td>
  </tr>
  <tr>
  <td style="color:#444; font-weight:bold; padding:5px; padding-top:15px;">Empremta territorial</td><td style="color:#444; font-weight:bold; padding:5px; padding-top:15px;"><center>2020</center></td><td style="color:#444; font-weight:bold; padding:5px; padding-top:15px;"><center>2010</center></td>
  </tr>';
  if ($illa!="balears") {
	  echo '<tr>
			  <td style="background:#ffffff; color:#ffa101; padding:5px; border-bottom:1px solid #444; ">% Cl&uacute;ster balear</td><td style="background:#fff; color:#444; padding:5px; border-bottom:1px solid #444"><center>'.number_format($array_dades_cluster[0]['2020_pes_ib'], 2, ',', ' ').'%</center></td><td style="background:#fff; color:#444; padding:5px; border-bottom:1px solid #444"><center>';
				  if($array_dades_cluster[0]['2010_pes_ib'] != null && $array_dades_cluster[0]['2010_pes_ib'] > 0){
					 echo number_format($array_dades_cluster[0]['2010_pes_ib'], 2, ',', ' ').'%';
				  }else{
					  echo '-';
				  }
				  echo '</center></td>
		  </tr>';
  }
  echo '<tr>
  <td colspan="3" style="background:#ffffff; color:#ffa101; padding:5px;">&Iacute;ndex d\'especialitzaci&oacute;</td>
  </tr>
  <tr>
  <td colspan="3" style="background:#ffffff; color:#444; padding:0px 5px 5px 5px; font-size:10px">El valor unitat equival a la concentraci&oacute; mitjana de les Balears</td>
  </tr>';
  if ($illa=="balears" || $illa=="mallorca") {
	  echo '<tr>
	  <td style="background:#ffffff; color:#ffa101; padding:5px; "> Mallorca</td><td style="background:#fff; color:#444; padding:5px;"><center>'.number_format($array_dades_cluster[0]['2020_index_esp_mall'], 3, ',', ' ').'</center></td><td style="background:#fff; color:#444; padding:5px;"><center>'.number_format($array_dades_cluster[0]['2010_index_esp_mall'], 3, ',', ' ').'</center></td>
	  </tr>
	  <tr>
	  <td style="background:#ffffff; color:#ffa101; padding:5px; "> Menorca</td><td style="background:#fff; color:#444; padding:5px;"><center>';
	  if($array_dades_cluster[0]['2020_index_esp_men'] != null && $array_dades_cluster[0]['2020_index_esp_men'] > 0){
		 echo number_format($array_dades_cluster[0]['2020_index_esp_men'], 3, ',', ' ');
	  }else{
		  echo '-';
	  } 


	  echo '</center></td><td style="background:#fff; color:#444; padding:5px;"><center>';
	  if($array_dades_cluster[0]['2010_index_esp_men'] != null && $array_dades_cluster[0]['2010_index_esp_men'] > 0){
		 echo number_format($array_dades_cluster[0]['2010_index_esp_men'], 3, ',', ' ');
	  }else{
		  echo '-';
	  }  
	  echo '</center></td>
	  </tr>
	  <tr>
	  <td style="background:#ffffff; color:#ffa101; padding:5px; "> Eivissa</td><td style="background:#fff; color:#444; padding:5px;"><center>';
	  if($array_dades_cluster[0]['2020_index_esp_eiv'] != null && $array_dades_cluster[0]['2020_index_esp_eiv'] > 0){
		 echo number_format($array_dades_cluster[0]['2020_index_esp_eiv'], 3, ',', ' ');
	  }else{
		  echo '-';
	  }


	  echo '</center></td><td style="background:#fff; color:#444; padding:5px;"><center>';

	  if($array_dades_cluster[0]['2010_index_esp_eiv'] != null && $array_dades_cluster[0]['2010_index_esp_eiv'] > 0){
		 echo number_format($array_dades_cluster[0]['2010_index_esp_eiv'], 3, ',', ' ');
	  }else{
		  echo '-';
	  }

	  echo '</center></td>
	  </tr>';

	  echo '<tr>
	  <td style="background:#ffffff; color:#ffa101; padding:5px; "> Formentera</td><td style="background:#fff; color:#444; padding:5px;"><center>';

	  if($array_dades_cluster[0]['2020_index_esp_form'] != null && $array_dades_cluster[0]['2020_index_esp_form'] > 0){
		 echo number_format($array_dades_cluster[0]['2020_index_esp_form'], 3, ',', ' ');
	  }else{
		  echo '-';
	  } 


	  echo '</center></td><td style="background:#fff; color:#444; padding:5px;"><center>';

	  if($array_dades_cluster[0]['2010_index_esp_form'] != null && $array_dades_cluster[0]['2010_index_esp_form'] > 0){
		 echo number_format($array_dades_cluster[0]['2010_index_esp_form'], 3, ',', ' ');
	  }else{
		  echo '-';
	  }  
	  echo '</center></td>
	  </tr>';
  }elseif ($illa=="menorca") {
	  echo '<tr>
	  <td style="background:#ffffff; color:#ffa101; padding:5px; "> Menorca</td><td style="background:#fff; color:#444; padding:5px;"><center>';
	  if($array_dades_cluster[0]['2020_index_esp_men'] != null && $array_dades_cluster[0]['2020_index_esp_men'] > 0){
		 echo number_format($array_dades_cluster[0]['2020_index_esp_men'], 3, ',', ' ');
	  }else{
		  echo '-';
	  } 


	  echo '</center></td><td style="background:#fff; color:#444; padding:5px;"><center>';
	  if($array_dades_cluster[0]['2010_index_esp_men'] != null && $array_dades_cluster[0]['2010_index_esp_men'] > 0){
		 echo number_format($array_dades_cluster[0]['2010_index_esp_men'], 3, ',', ' ');
	  }else{
		  echo '-';
	  }  
	  echo '</center></td>
	  </tr>
	  <tr>
	  <td style="background:#ffffff; color:#ffa101; padding:5px; "> Mallorca</td><td style="background:#fff; color:#444; padding:5px;"><center>'.number_format($array_dades_cluster[0]['2020_index_esp_mall'], 3, ',', ' ').'</center></td><td style="background:#fff; color:#444; padding:5px;"><center>'.number_format($array_dades_cluster[0]['2010_index_esp_mall'], 3, ',', ' ').'</center></td>
	  </tr>
	  <tr>
	  <td style="background:#ffffff; color:#ffa101; padding:5px; "> Eivissa</td><td style="background:#fff; color:#444; padding:5px;"><center>';
	  if($array_dades_cluster[0]['2020_index_esp_eiv'] != null && $array_dades_cluster[0]['2020_index_esp_eiv'] > 0){
		 echo number_format($array_dades_cluster[0]['2020_index_esp_eiv'], 3, ',', ' ');
	  }else{
		  echo '-';
	  }


	  echo '</center></td><td style="background:#fff; color:#444; padding:5px;"><center>';

	  if($array_dades_cluster[0]['2010_index_esp_eiv'] != null && $array_dades_cluster[0]['2010_index_esp_eiv'] > 0){
		 echo number_format($array_dades_cluster[0]['2010_index_esp_eiv'], 3, ',', ' ');
	  }else{
		  echo '-';
	  }

	  echo '</center></td>
	  </tr>';

	  echo '<tr>
	  <td style="background:#ffffff; color:#ffa101; padding:5px; "> Formentera</td><td style="background:#fff; color:#444; padding:5px;"><center>';

	  if($array_dades_cluster[0]['2020_index_esp_form'] != null && $array_dades_cluster[0]['2020_index_esp_form'] > 0){
		 echo number_format($array_dades_cluster[0]['2020_index_esp_form'], 3, ',', ' ');
	  }else{
		  echo '-';
	  } 


	  echo '</center></td><td style="background:#fff; color:#444; padding:5px;"><center>';

	  if($array_dades_cluster[0]['2010_index_esp_form'] != null && $array_dades_cluster[0]['2010_index_esp_form'] > 0){
		 echo number_format($array_dades_cluster[0]['2010_index_esp_form'], 3, ',', ' ');
	  }else{
		  echo '-';
	  }  
	  echo '</center></td>
	  </tr>';
  }elseif ($illa=="eivissa") {
	  echo '
	  <tr>
	  <td style="background:#ffffff; color:#ffa101; padding:5px; "> Eivissa</td><td style="background:#fff; color:#444; padding:5px;"><center>';
	  if($array_dades_cluster[0]['2020_index_esp_eiv'] != null && $array_dades_cluster[0]['2020_index_esp_eiv'] > 0){
		 echo number_format($array_dades_cluster[0]['2020_index_esp_eiv'], 3, ',', ' ');
	  }else{
		  echo '-';
	  }


	  echo '</center></td><td style="background:#fff; color:#444; padding:5px;"><center>';

	  if($array_dades_cluster[0]['2010_index_esp_eiv'] != null && $array_dades_cluster[0]['2010_index_esp_eiv'] > 0){
		 echo number_format($array_dades_cluster[0]['2010_index_esp_eiv'], 3, ',', ' ');
	  }else{
		  echo '-';
	  }

	  echo '</center></td>
	  </tr>
	  <tr>
	  <td style="background:#ffffff; color:#ffa101; padding:5px; "> Mallorca</td><td style="background:#fff; color:#444; padding:5px;"><center>'.number_format($array_dades_cluster[0]['2020_index_esp_mall'], 3, ',', ' ').'</center></td><td style="background:#fff; color:#444; padding:5px;"><center>'.number_format($array_dades_cluster[0]['2010_index_esp_mall'], 3, ',', ' ').'</center></td>
	  </tr>
	  <tr>
	  <td style="background:#ffffff; color:#ffa101; padding:5px; "> Menorca</td><td style="background:#fff; color:#444; padding:5px;"><center>';
	  if($array_dades_cluster[0]['2020_index_esp_men'] != null && $array_dades_cluster[0]['2020_index_esp_men'] > 0){
		 echo number_format($array_dades_cluster[0]['2020_index_esp_men'], 3, ',', ' ');
	  }else{
		  echo '-';
	  } 


	  echo '</center></td><td style="background:#fff; color:#444; padding:5px;"><center>';
	  if($array_dades_cluster[0]['2010_index_esp_men'] != null && $array_dades_cluster[0]['2010_index_esp_men'] > 0){
		 echo number_format($array_dades_cluster[0]['2010_index_esp_men'], 3, ',', ' ');
	  }else{
		  echo '-';
	  }  
	  echo '</center></td>
	  </tr><tr>
	  <td style="background:#ffffff; color:#ffa101; padding:5px; "> Formentera</td><td style="background:#fff; color:#444; padding:5px;"><center>';

	  if($array_dades_cluster[0]['2020_index_esp_form'] != null && $array_dades_cluster[0]['2020_index_esp_form'] > 0){
		 echo number_format($array_dades_cluster[0]['2020_index_esp_form'], 3, ',', ' ');
	  }else{
		  echo '-';
	  } 


	  echo '</center></td><td style="background:#fff; color:#444; padding:5px;"><center>';

	  if($array_dades_cluster[0]['2010_index_esp_form'] != null && $array_dades_cluster[0]['2010_index_esp_form'] > 0){
		 echo number_format($array_dades_cluster[0]['2010_index_esp_form'], 3, ',', ' ');
	  }else{
		  echo '-';
	  }  
	  echo '</center></td>
	  </tr>';
  }elseif ($illa=="formentera") {

	  echo '<tr>
	  <td style="background:#ffffff; color:#ffa101; padding:5px; "> Formentera</td><td style="background:#fff; color:#444; padding:5px;"><center>';

	  if($array_dades_cluster[0]['2020_index_esp_form'] != null && $array_dades_cluster[0]['2020_index_esp_form'] > 0){
		 echo number_format($array_dades_cluster[0]['2020_index_esp_form'], 3, ',', ' ');
	  }else{
		  echo '-';
	  } 


	  echo '</center></td><td style="background:#fff; color:#444; padding:5px;"><center>';

	  if($array_dades_cluster[0]['2010_index_esp_form'] != null && $array_dades_cluster[0]['2010_index_esp_form'] > 0){
		 echo number_format($array_dades_cluster[0]['2010_index_esp_form'], 3, ',', ' ');
	  }else{
		  echo '-';
	  }  
	  echo '</center></td>
	  </tr>';
	  echo '<tr>
	  <td style="background:#ffffff; color:#ffa101; padding:5px; "> Mallorca</td><td style="background:#fff; color:#444; padding:5px;"><center>'.number_format($array_dades_cluster[0]['2020_index_esp_mall'], 3, ',', ' ').'</center></td><td style="background:#fff; color:#444; padding:5px;"><center>'.number_format($array_dades_cluster[0]['2010_index_esp_mall'], 3, ',', ' ').'</center></td>
	  </tr>
	  <tr>
	  <td style="background:#ffffff; color:#ffa101; padding:5px; "> Menorca</td><td style="background:#fff; color:#444; padding:5px;"><center>';
	  if($array_dades_cluster[0]['2020_index_esp_men'] != null && $array_dades_cluster[0]['2020_index_esp_men'] > 0){
		 echo number_format($array_dades_cluster[0]['2020_index_esp_men'], 3, ',', ' ');
	  }else{
		  echo '-';
	  } 


	  echo '</center></td><td style="background:#fff; color:#444; padding:5px;"><center>';
	  if($array_dades_cluster[0]['2010_index_esp_men'] != null && $array_dades_cluster[0]['2010_index_esp_men'] > 0){
		 echo number_format($array_dades_cluster[0]['2010_index_esp_men'], 3, ',', ' ');
	  }else{
		  echo '-';
	  }  
	  echo '</center></td>
	  </tr>
	  <tr>
	  <td style="background:#ffffff; color:#ffa101; padding:5px; "> Eivissa</td><td style="background:#fff; color:#444; padding:5px;"><center>';
	  if($array_dades_cluster[0]['2020_index_esp_eiv'] != null && $array_dades_cluster[0]['2020_index_esp_eiv'] > 0){
		 echo number_format($array_dades_cluster[0]['2020_index_esp_eiv'], 3, ',', ' ');
	  }else{
		  echo '-';
	  }


	  echo '</center></td><td style="background:#fff; color:#444; padding:5px;"><center>';

	  if($array_dades_cluster[0]['2010_index_esp_eiv'] != null && $array_dades_cluster[0]['2010_index_esp_eiv'] > 0){
		 echo number_format($array_dades_cluster[0]['2010_index_esp_eiv'], 3, ',', ' ');
	  }else{
		  echo '-';
	  }

	  echo '</center></td>
	  </tr>';
  }
		
  /*echo '<tr>
  <td colspan="3" style="background:#444; color:#fff; padding:5px">';
  
  if($array_dades_cluster[0]['pregunta']==1){
  	echo '<a href="//www.impulsabalears.org/index.php/ca/recursos/i-eines/i-cl%C3%BAster/ind%C3%BAstries-emergents/index.php?valor=cluster&cluster='.$array_dades_cluster[0]['id_cluster'].'&illa='.$illa.'" target="'.($fitxa==1 ? "_blank" : "_parent").'">Vols con&egrave;ixer amb quines ind&uacute;stries emergents es relaciona?</a>';
  }else{
  	echo '<span style=" color::#ffffff">Aquest cl&uacute;ster no est&agrave; relacionat amb cap ind&uacute;stria emergent.</span>';
  }
  
  echo '</td>
  </tr>';
  if ($illa=='balears'){
  echo '<tr>
  <td style="background:#ffffff; color:#ffa101; padding:1px; "></td>
  </tr>
  <tr>
  <td colspan="3" style="background:#444; color:#fff; padding:5px">';
  

  	echo '<a href="//www.impulsabalears.org/index.php/ca/recursos/i-eines/i-cl%C3%BAster/potencial-impulsor/index.php?id_cluster='.$array_dades_cluster[0]['id_cluster'].'" target="'.($fitxa==1 ? "_blank" : "_parent").'">Vols avaluar el potencial impulsor de les activitats econ&ograve;miques que s’hi relacionen?</a>';
 
  echo '</td>
  </tr>';
	  }*/
  echo '</table>
  
  </div>';
	}
  	if($id==100){
		echo '	<div style=" position:absolute; top:30px; left:20px"><svg height="36" width="36"><circle cx="11" cy="12" r="9" stroke="#ccc" stroke-width="1" fill="#ffa101" style=" margin-top:10px;"/></svg></div>
  				<div style=" position:absolute; top:60px; left:20px"><svg height="36" width="36"><circle cx="11" cy="11" r="9" stroke="#ccc" stroke-width="1" fill="#444" style=" margin-top:10px;"/></svg></div>';
		echo '<div id="llegenda" class="llegenda">';
		echo '<p>'.$resultat_clusters['total_clusters'].' Cl&uacute;sters</p>';
		echo $resultat_segments['total_segments'].' Segments productius<br><div style="border-top:1px solid #ccc; height:1px; width:180px; margin-top:5px""></div>';
		echo '<div style=" padding-top:15px; margin-top:-5px; width:180px">'.str_replace('.',',',$resultat_teixit['suma_teixit']).'% del teixit productiu</div>';
		
		
		echo '</div>';
	}
  ?>
  
<div id="contingut_clusters" class="contingut_clusters">
<form id="form1" name="form1" style="margin:10px; <?php if ($fitxa==1) echo "margin-top:60px"; ?>; width:300px">Cl&uacute;ster:
    <select id="enterprisebox" onChange="javascript:valueselect(this)" style='width:300px' >
    <option id="0" disabled>Selecciona un cl&uacute;ster</option>
    <option id="100" value="100" <?php if($id==100){ echo 'selected'; }?>>CARTERA DE CL&Uacute;STERS</option>
    <?php
	for($i=0;$i<count($array_clusters_llista); $i++){
		if($array_clusters_llista[$i]['nom_cat'] == 'Forestal'){
			echo "<option style='color:#ffa101' disabled></option>";
			echo "<option style='color:#ffa101' disabled><i>Majorit&agrave;riament agr&iacute;coles</i></option>";
		}if($array_clusters_llista[$i]['nom_cat'] == 'Automobil&iacute;stica' || ($illa=='eivissa' && $array_clusters_llista[$i]['nom_cat'] == 'Biofarm&agrave;cia' ) || ($illa=='formentera' && $array_clusters_llista[$i]['nom_cat'] == 'Materials ignis i vulcanitzats' )){
			echo "<option style='color:#ffa101' disabled></option>";
			echo "<option style='color:#ffa101' disabled><i>Majorit&agrave;riament industrials</i></option>";
		}if($array_clusters_llista[$i]['nom_cat'] == 'Allotjament i turisme'){
			echo "<option style='color:#ffa101' disabled></option>";
			echo "<option style='color:#ffa101' disabled><i>Majorit&agrave;riament de serveis</i></option>";
		}
		if($array_clusters_llista[$i]['id'] == $id){
			echo "<option value='".$array_clusters_llista[$i]['id']."' selected>".$array_clusters_llista[$i]['nom_cat']."</option>";
		}else{
			echo "<option value='".$array_clusters_llista[$i]['id']."'>".$array_clusters_llista[$i]['nom_cat']."</option>";
		}
		
	}
        
	?>
    </select>
</form>
</div>
        
            <div id = "visualization"></div>

    <script type="text/javascript" src="js/d3.js"></script>
    <script type="text/javascript" src="js/d3.geom.js"></script>
    <script type="text/javascript" src="js/d3.layout.js"></script>

<script type="text/javascript">
		var tip = d3.select("body")
			.append("div")  // declare the tooltip div 
			.attr("class", "tooltip")              // apply the 'tooltip' class
			.style("opacity", 0); 
	
		var CodeFlower = function(selector, w, h) {
		  this.w = w;
		  this.h = <?php if($id==100){ echo '1100'; }else{ echo '800';}?>;
		
		  d3.select(selector).selectAll("svg").remove();
		
		  this.svg = d3.select(selector).append("svg:svg")
			.attr('width', w)
			.attr('height', <?php if($id==100){ echo '1100'; }else{ echo '800';}?>);
		
		  this.svg.append("svg:rect")
			//.style("stroke", "#999")
			//.style("stroke-dasharray", 5.1)
			.style("fill", "#fff")
			.attr('width', w)
			.attr('height', <?php if($id==100){ echo '1100'; }else{ echo '800';}?>);
		
		  this.force = d3.layout.force()
			.on("tick", this.tick.bind(this))
			.charge(function(d) { 
			
				return d._children ? -d.size / 200 : -150; 
				
			})
			.linkDistance(function(d) { 
				
					<?php
						if($id==100){
							echo 'return d.target._children ? 200 : 60;';
						}else{
							echo 'return 300; ';
						}
					?>
					
				
			})
			.size([h, w]);
		};
		
		CodeFlower.prototype.update = function(json) {
		  if (json) this.json = json;
		
		  this.json.fixed = true;
		  this.json.x = this.w / <?php if($id==100){echo '2'; }else{ echo '3'; }?>;
		  this.json.y = this.h / <?php if($id==100){echo '2.8'; }else{ echo '2'; }?>;;
		
		  var nodes = this.flatten(this.json);
		  var links = d3.layout.tree().links(nodes);
		  var total = nodes.length || 1;
		
		  // remove existing text (will readd it afterwards to be sure it's on top)
		  this.svg.selectAll("text").remove();
		
		  // Restart the force layout
		  this.force
			<?php
				if($id==100){
					echo '.gravity(0.1)';
				}else{
					echo '.gravity(0.001)';
				}
			?>
			.nodes(nodes)
			.links(links)
			.start();
		
		  // Update the links
		  this.link = this.svg.selectAll("line.link")
			.data(links, function(d) { return d.target.name; });
		
		  // Enter any new links
		  this.link.enter().insert("svg:line", ".node")
			.attr("class", "link")
			.attr("x1", function(d) { return d.source.x; })
			.attr("y1", function(d) { return d.source.y; })
			.attr("x2", function(d) { return d.target.x; })
			.attr("y2", function(d) { return d.target.y; });
		
		  // Exit any old links.
		  this.link.exit().remove();
		
		  // Update the nodes
		  this.node = this.svg.selectAll("circle.node")
			.data(nodes, function(d) { return d.name; })
			.classed("collapsed", function(d) { return d._children ? 1 : 0; });
		
		  this.node.transition()
			.attr("r", function(d) { return d.children ? 3.5 : Math.pow(d.size, 2/5) || 1; });
			
		  // Enter any new nodes
		  
		  this.node.enter().append('svg:circle')
			.attr("class", "node")
			.classed('directory', function(d) { return (d._children || d.children) ? 1 : 0; })
			.attr("r", function(d) { /*return d.children ? 3.5 : Math.pow(d.size, 2/5) || 1;*/ if(d.name=='central'){return 10;}<?php echo $codi_condicio; ?>else{return d.size; } })
			.style("fill", function color(d) {
			  //return "hsl(" + parseInt(360 / total * d.id, 10) + ",90%,70%)";
			  return d.color;
			})
			.style("stroke", function color(d) {
			  //return "hsl(" + parseInt(360 / total * d.id, 10) + ",90%,70%)";
			  return "#ccc";
			})
			
			.style("stroke-width", "1px")
			.call(this.force.drag)
			<?php 
				if($id==100){
					//echo '.on("click", this.click.bind(this))';
					echo '.on("click", function(d) {var url = "index_ca.php?cluster="+d.id+"&illa='.$illa.'";  if(d.color == "#ffa101"){window.location = url;}})';
				}else{
					echo '.on("click", function(d) {var url = "index_ca.php?cluster=100&illa='.$illa.'"; if(d.color == "#ffa101"){window.location = url;}})';
				}
			?>
			/*.on("mouseover", this.mouseover.bind(this))
			.on("mouseout", this.mouseout.bind(this));*/
			
			.on("mouseover", function(d) {		
            //alert(d3.event.pageX);
			tip.transition()
				.duration(200)	
				.style("opacity", .9);	
			var text_cluster = (d.id < 100) ? "Cartera de clústers" : "Clúster";
			
			if(d.cartera_clusters != 100){
				var cartera = parseFloat(d.cartera_clusters).toFixed(2);
			}else{
				var cartera =100;
			}
			
			var teixit = parseFloat(d.teixit_productiu).toFixed(2);
			var cartera_final = (cartera < 0.005) ? "< 0,01" : cartera;
			var teixit_final = (teixit < 0.005) ? "< 0,01" : teixit;
			var veure_tooltip = (d.id > 100) ? "block" : "none";
			if(d.name == 'central'){
				$('#llegenda_over').hide();
			}
			
			<?php if($id==100){?>
			tip	.html('<div id="llegenda_over" style="background:#fff; padding:5px; box-shadow: 0px 0px 4px 4px #ccc;"><table style=" min-width:100%"><tr><td style=""color:#444; font-weight:bold; font-size:16px; padding:5px;" colspan="2"><center><b>' + d.name + '</b></center></td></tr><tr><td style="border-bottom:1px solid #444; padding:5px; text-align:left; color:#ffa101">% '+text_cluster+'</td><td style="border-bottom:1px solid #444; padding:5px; text-align:right; color:#444444">' + cartera_final.toString().replace('.',',') + '%</td></tr><tr><td style="border-bottom:0px solid #ffa101; padding:5px; text-align:left; color:#ffa101">% Teixit productiu</td><td style="border-bottom:0px solid #ffa101; padding:5px; text-align:right; color:#444444">' + teixit_final.toString().replace('.',',') + '%</td></tr></table></div>')	 
			<?php }else{ ?>
			
			tip	.html('<div style="background:#fff; padding:5px; box-shadow: 0px 0px 4px 4px #ccc; display:'+ veure_tooltip +'"><table style=" min-width:100%;"><tr><td style=""color:#444; font-weight:bold; font-size:16px; padding:5px" colspan="2"><center><b>' + d.name + '</b></center></td></tr><tr><td style="border-bottom:1px solid #444; padding:5px; text-align:left; color:#ffa101">% '+text_cluster+'</td><td style="border-bottom:1px solid #444; padding:5px; text-align:right; color:#444444">' + cartera_final.toString().replace('.',',') + '%</td></tr><tr><td style="border-bottom:0px solid #ffa101; padding:5px; text-align:left; color:#ffa101">% Teixit productiu</td><td style="border-bottom:0px solid #ffa101; padding:5px; text-align:right; color:#444444">' + teixit_final.toString().replace('.',',') + '%</td></tr></table></div>')	 
			
			<?php } ?>
				.style("left", function (d){ if(d3.event.pageX>900){return (d3.event.pageX-240+ "px");}else{return (d3.event.pageX+20)+ "px";}})	
				.style("margin-top", function (d){ if(d3.event.pageY<100){return (d3.event.pageY+80+ "px");}else{return "0px";}})	
				.style("visibility", "visible")		
				
				.style("top", (d3.event.pageY-100) + "px");
			})
			.on("mouseout", function(d) {		
            
			tip.transition()
				.duration(200)	
				.style("opacity", .9);	
			tip	.html('' + d.name + '')	 
				.style("left", (d3.pageX) + "px")	
				.style("visibility", "hidden")		 
				.style("top", (d3.pageY) + "px");
			})
		
		  // Exit any old nodes
		  this.node.exit().remove();
		
		  this.text = this.svg.append('svg:text')
			.attr('class', 'nodetext')
			.attr('dy', 0)
			.attr('dx', 0)
			.attr('text-anchor', 'middle');
		
		  return this;
		};
		
		CodeFlower.prototype.flatten = function(root) {
		  var nodes = [], i = 0;
		
		  function recurse(node) {
			if (node.children) {
			  node.size = node.children.reduce(function(p, v) {
				return p + recurse(v);
			  }, 0);
			}
			if (!node.id) node.id = ++i;
			nodes.push(node);
			return node.size;
		  }
		
		  root.size = recurse(root);
		  return nodes;
		};
		
		CodeFlower.prototype.click = function(d) {
		  // Toggle children on click.
		  if (d.children) {
			d._children = d.children;
			d.children = null;
		  } else {
			d.children = d._children;
			d._children = null;
		  }
		  this.update();
		};
		
		CodeFlower.prototype.mouseover = function(d) {
		  this.text.attr('transform', 'translate(' + d.x + ',' + (d.y - 5 - (d.children ? 3.5 : Math.sqrt(d.size) / 2)) + ')')
			.html(d.name)
			/*.html('<table style=" border:0px"><tr><td style=" background-color:#444; color:#ffffff; padding: 10px">'+ d.name + '</td><td style=" background-color:#444; color:#ffffff; padding: 10px"><center>xxxxxx</center></td></tr><tr><td style=" background-color:#fff; color:#444; padding: 10px; color:#ffa101; border-bottom:1px dashed #ffa101">Ocupados</td><td style=" background-color:#fff; color:#444; padding: 10px; border-bottom:1px dashed #ffa101; text-align:right">xxxxxx</td></tr><tr><td style=" background-color:#fff; color:#444; padding: 10px;color:#ffa101; border-bottom:1px dashed #ffa101">% 0xxxxx total</td><td style=" background-color:#fff; color:#444; padding: 10px; border-bottom:1px dashed #ffa101; text-align:right">000000%</td></tr></table>')*/
			.style('display', null);
		};
		
		CodeFlower.prototype.mouseout = function(d) {
		  this.text.style('display', 'none');
		};
		
		CodeFlower.prototype.tick = function() {
		  var h = this.h;
		  var w = this.w;
		  this.link.attr("x1", function(d) { return d.source.x; })
			.attr("y1", function(d) { return d.source.y; })
			.attr("x2", function(d) { return d.target.x; })
			.attr("y2", function(d) { return d.target.y; });
		
		  this.node.attr("transform", function(d) {
			return "translate(" + Math.max(5, Math.min(w - 5, d.x)) + "," + Math.max(5, Math.min(h - 5, d.y)) + ")";
		  });
		};
		
		CodeFlower.prototype.cleanup = function() {
		  this.update([]);
		  this.force.stop();
		};

<?php
if($id==100){
	echo '     var jsonData = 
	 {
 "name": "central","color":"#ffffff","size": 0,
 "children": [';
	
 echo $codi_infografia;
 echo'	
 ]
};';
}else{
	echo '     var jsonData = 
	 ';
	
 echo $codi_infografia;

}
?>


var myFlower = new CodeFlower("#visualization", 1140, 800);
myFlower.update(jsonData);

    </script>
    
	</body>
</html>