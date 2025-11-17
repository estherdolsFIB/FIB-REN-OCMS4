<?php
require("config.php");
$idDash = $_GET["idDash"];
$userID = $_GET["userID"];
$mysqli->query("SET NAMES utf8"); 
$sql = $mysqli->query("SELECT article_title, category_id, grup, DATE_FORMAT(data_modificacio_dades, '%d/%m/%Y') as data_act,descripcio_actualitzacio, equivalencia_idioma FROM articles WHERE id=".$idDash);
$row = mysqli_fetch_assoc($sql);


$nivell = "Resultados de competitividad global";
$canal ="Crecimiento y riqueza";
switch ($row["category_id"]) {
	case 1:
		$canal="Crecimiento y riqueza";
		$nivell = "Resultados de competitividad global";
		break;
	case 2:
		$canal = "Presencia exterior";
		$nivell = "Resultados de competitividad global";
		break;
	case 3:
		$canal = "Tejido productivo";
		$nivell = "Impulsores de competitividad global";
		break;
	case 4:
		$canal = "Palancas de competitividad";
		$nivell = "Impulsores de competitividad global";
		break;
}


function acortar_enlace($enlace) {
    $usuario = "estherdols";
    $apikey = "R_07deed1547c44dce98b7e042f8a89292";
    $tempo = "http://api.bit.ly/v3/shorten?login=".$usuario."&apiKey=".$apikey."&uri=".$enlace."&format=txt";
    return file_get_contents($tempo);
}

?>
<div align="center" style="width:100%; background-color:#ffffff; padding-bottom:20px; color:#ccc;">
			<div id="cap_es"><a href="http://impulsabalears.org/imonitor/example/mail_web.php?idDash='.$idDash.'&userID='.$usuaris_subscrits[$i]["id"].'" style="font-family:'Helvetica Neue', Helvetica, Arial, sans-serif; font-weight:light; text-decoration:none">Si no ves correctamente este mensaje, <strong>pulsa aqu&iacute;</strong>.</a></div>
			&nbsp;

			<!--<div id="cap_ca"><a href="http://impulsabalears.org/imonitor/example/mail_web_ca.php?idDash='.$idDash.'&userID='.$usuaris_subscrits[$i]["id"].'" style="font-family:'Helvetica Neue', Helvetica, Arial, sans-serif; font-weight:light; text-decoration:none">Si no visualitzes correctament aquest missatge, <strong>fes clic aqu&iacute;</strong>.</a><br />
			&nbsp;</div>-->
			<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
			<html>
			   <head>
				  <meta charset="utf-8">
				  <title>Documento sin título</title>
			   </head>
			   <body>
				  <div align="center" style="width:100%; background-color:#ffffff; padding-bottom:20px; color:#ccc;">
					 <table cellpadding="0" cellspacing="0" style="border:1px solid #ccc; border-radius:20px; width:600px; padding:20px; color:#999; font-family:Helvetica, Arial,sans-serif; font-weight:light">
						<thead>
						   <tr>
							  <td colspan="2">
								 <img src="http://www.impulsabalears.org/imonitor/example/img/cap_mailing_es.gif"/>
							  </td>
						   </tr>
						</thead>
						<tbody>
						   <tr>
							  <td style="padding-bottom:20px; padding-right:20px; border-bottom:1px dashed #ccc">
							  </td>
							  <td  style="padding-bottom:20px; padding-right:20px; border-bottom:1px dashed #ccc">
							  </td>
						   </tr>
						   <tr>
							  <td colspan="2" ></td>
						   </tr>
						   <tr>
							  <td colspan="2" style="width: 375px; padding-bottom: 35px; text-align: center;"><span style="font-familiy:Calibri; font-size:30px; color:#ffa101; font-weight: 200;"><?php echo $row["article_title"]; ?></span></td>
						   </tr>
						   <tr>
							   <td colspan="2" style="padding-left: 20px;">
								   <p><span style="font-family:Calibri; font-weight:350; color:#ffa101; text-align: justify; font-size: 16px;">Nivel de vigilancia:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span><span style="font-family:Calibri; color:#666; text-align: justify; font-size: 16px;"><?php echo $nivell; ?></span></p>
								   <p><span style="font-family:Calibri; font-weight:350; color:#ffa101; text-align: justify; font-size: 16px;">Canal:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span><span style="font-family:Calibri; color:#666; text-align: justify; font-size: 16px;"><?php echo $canal; ?></span></p>
								   <p><span style="font-family:Calibri; font-weight:350; color:#ffa101; text-align: justify; font-size: 16px;">Fecha de actualizaci&oacute;n:&nbsp;&nbsp;&nbsp;&nbsp;</span><span style="font-family:Calibri; color:#666; text-align: justify; font-size: 16px;"><?php echo $row["data_act"]; ?></span></p>
								   <p style="font-family:Calibri; color:#666; text-align: justify; font-size: 16px;"><?php echo $row["descripcio_actualitzacio"]; ?></p>
								   
								   <table width="100%" style="margin-top: 30px;">
									  <tr>
										<td width="300" style="text-align: center;" ><a href="https://twitter.com/?status=<?php echo $row["descripcio_actualitzacio"]; ?> <?php echo urlencode($url); ?>" target="_blank"><img alt="Contactar" src="http://impulsabalears.org/images/imatges/twitter.png" style="width:30px" /></a></td>
										<td width="300" style="text-align: center;"><a href="http://www.impulsabalears.org/index.php/recursos/i-monitores/i-global?canal=<?php echo $row["category_id"]; ?>&idDash=<?php echo $idDash; ?>" target="_blank"><img alt="Twitter" src="http://www.impulsabalears.org/imonitor/example/img/arrow.png" style="width:28px" /></a> </td>
									  </tr>
									  <tr>
										  <td width="300" style="text-align: center;"><a href="https://twitter.com/?status=<?php echo $row["descripcio_actualitzacio"]; ?> <?php echo urlencode($url); ?>" target="_blank" style="color:#ffa101; text-decoration: none;">Twittea la alerta</a></td>
										<td width="300" style="text-align: center;"><a href="http://www.impulsabalears.org/index.php/recursos/i-monitores/i-global?canal=<?php echo $row["category_id"]; ?>&idDash=<?php echo $idDash; ?>" target="_blank" style="color:#ffa101; text-decoration: none;">Accede al factor crítico</a></td>
									  </tr>
								  </table><br/>
							   </td>
						   </tr>
                  <td style="padding-bottom:0px; padding-right:20px; border-bottom:1px dashed #ccc">				
                  </td>
                  <td  style="padding-bottom:0px; padding-right:20px; border-bottom:1px dashed #ccc">
                  </td>
               </tr>
               <tr>
                  <td align="center" colspan="2" valign="top">
                     <center>
                        <div style="margin-left:20px; margin-right:20px">
							
                        <img src="http://www.impulsabalears.org/images/newsletter/logo.jpg" width="150" style="margin-top: 20px;" /><br/><br/>
                           <div style="width:100%; height:1px;"></div>
                           <span style="font-size:12px;">&copy; Fundaci&oacute; IMPULSA BALEARS <br/>Edifici Disset, A9. C/Isaac Newton s/n, ParcBit. 07121 Palma Tel. 971 43 97 74<br />
                           Horario: de lunes a viernes, de 8:00 a 15:00 horas</span><br />
                           &nbsp;
                        </div>
                        <p style="font-size:12px; color:#ccc; text-align: center;">
                           <a href="http://impulsabalears.org/pdf/politica_seguretat/Pol%C3%ADtica%20de%20privacidad_es.pdf" target="_blank" style="color:#ffa101; text-decoration:none">Pol&iacute;tica de privacidad</a> | 
                           <a href="http://www.impulsabalears.org/index.php/recursos/i-monitores/i-global/sistema-de-alertas?userID=<?php echo $userID; ?>" style="color:#ffa101; text-decoration:none">Modificar suscripci&oacute;n</a> | 
							<a href="http://www.impulsabalears.org/imonitor/example/ajax_borra_subscripcio.php?userID=<?php echo $userID; ?>" style="color:#ffa101; text-decoration:none">Eliminar suscripci&oacute;n</a>
                        </p>
                     </center>
                  </td>
               </tr>
               <tr>
                  <td colspan="3">
                  </td>
               </tr>
						</tbody>
					 </table>
					 <div style="height:50px; width:100%; background-color:#ffffff; margin-bottom:-50px; z-index:100"></div>
				  </div>
			   </body>
			</html>