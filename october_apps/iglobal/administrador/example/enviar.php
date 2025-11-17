<?php
//error_reporting(0);
include("../source/PHPMailer/PHPMailerAutoload.php"); //Here magic Begen we include PHPMailer Library.
include("../source/PHPMailer/class.phpmailer.php");   
require_once('../../../../config_impulsa/config_recursos.php');
//$idDash = $_GET["idDash"];
function cambiar_accents($string) { 
	return str_replace( array('á','é','í','ó','ú','à','è','ì','ò','ù','ï','ü','Á','É','Í','Ó','Ú','À','È','Ì','Ò','Ù','Ï','Ü','Ç','ç','·','\''),array('&aacute;','&eacute;','&iacute;','&oacute;','&uacute;','&agrave;','&egrave;','&igrave;','&ograve;','&ugrave;','&iuml;','&uuml;','&Aacute;','&Eacute;','&Iacute;','&Oacute;','&Uacute;','&Aacute;','&Egrave;','&Igrave;','&Ograve;','&Ugrave;','&Iuml;','&Uuml;','&Ccedil;','&ccedil;','&middot;','\'\''), $string); 
}

/*$sql_host =     "localhost";  
$sql_username = "dbo751361933";    
$sql_password = "studiolum";       
$sql_database = "db751361933";   */

//$mysqli_ocms = new mysqli("localhost" , "root" , "" , "fib_web");

$mysqli_ocms = new mysqli("db5011026283.hosting-data.io" , "dbu281415" , "Refineria20212!" , "dbs9319876", "3306");

$headers  ="";

$idDash = $_POST["idDash"];
$text = $_POST["text"];


$subject  ="i|global - Sistema de alertas"; 
$mysqli->query("SET NAMES utf8"); 
$sql_articles = $mysqli->query("SELECT article_title, idioma, category_id, grup, DATE_FORMAT(data_modificacio_dades, '%d/%m/%Y') as data_act,descripcio_actualitzacio, equivalencia_idioma,  periode_referencia, situacio, evolucio, posicio FROM articles WHERE id= " . $idDash);
$row_articles = mysqli_fetch_assoc($sql_articles);

$sql_subscriptors = $mysqli->query("SELECT monitor_subscripcions.idioma, monitor_subscripcions.fc, monitor_subscripcions.fc_ca, monitor_subscripcions.userID
									FROM monitor_subscripcions
									WHERE idioma = ".$row_articles["idioma"]."
								AND ((idioma = 2 AND monitor_subscripcions.fc =".$idDash.")
								OR (idioma = 1 AND monitor_subscripcions.fc_ca = ".$idDash."))");
$subscriptors = array();
$usuaris_subscrits=array();
$index=0;
while($row=mysqli_fetch_assoc($sql_subscriptors)){

	$sql_usuaris_ocms = $mysqli_ocms->query("SELECT users.id, users.email," . $row["idioma"] . "," .$row["fc"]. "," . $row["fc_ca"] . " from users where users.id = " . $row["userID"]);

	while($row2 = mysqli_fetch_assoc($sql_usuaris_ocms)){
		$usuaris_subscrits[$index] = $row2;
		$index++;
	}
}


/*$sql_usuaris = $mysqli_ocms->query("SELECT impulsa_users.id,impulsa_users.email, monitor_subscripcions.idioma,
					 monitor_subscripcions.fc, monitor_subscripcions.fc_ca 
							FROM monitor_subscripcions 
							INNER JOIN impulsa_users 
								ON monitor_subscripcions.userID = impulsa_users.id
							WHERE idioma = ".$row_articles["idioma"]."
								AND ((idioma = 2 AND monitor_subscripcions.fc =".$idDash.")
								OR (idioma = 1 AND monitor_subscripcions.fc_ca = ".$idDash."))");
$usuaris_subscrits=array();
$index=0;
while($row = mysqli_fetch_assoc($sql_usuaris)){
	$usuaris_subscrits[$index] = $row;
	$index++;
}*/
$numUsuaris=0;
for ($i=0; $i<count($usuaris_subscrits); $i++) {
	
	
	//català
	if ($row_articles["idioma"]==1){
		$subject  ="i|global - Sistema d'alertes"; 
		$nivell = "Resultats de competitivitat global";
		$canal ="Creixement i riquesa";
		switch ($row_articles["category_id"]) {
			case 1:
				$canal="Creixement i riquesa";
				$nivell = "Resultats de competitivitat global";
			  	$PCanal = "crecimientoYRiqueza";
				break;
			case 2:
				$canal = "Pres&egrave;ncia exterior";
				$nivell = "Resultats de competitivitat global";
			  	$PCanal = "presenciaExterior";
				break;
			case 3:
				$canal = "Teixit productiu";
				$nivell = "Impulsors de competitivitat global";
			  	$PCanal = "tejidoProductivo";
				break;
			case 4:
				$canal = "Palanques de competitivitat";
				$nivell = "Impulsors de competitivitat global";
			  	$PCanal = "palancasDeCompetitividad";
				break;
		}

		if ($row_articles["situacio"]==3) {
			$situacio = "https://mcusercontent.com/58f008fbdaadc7d667c6a43c3/images/12d1483c-f348-a387-8a2b-a28f5624810a.png";
			$situacio_desc = "Favorable";
		}else if ($row_articles["situacio"]==2) {
			$situacio = "https://mcusercontent.com/58f008fbdaadc7d667c6a43c3/images/1460e259-cb21-431e-da3e-501bb5df6b3a.png";
			$situacio_desc = "Neutre";
		}else if ($row_articles["situacio"]==1) {
			$situacio = "https://mcusercontent.com/58f008fbdaadc7d667c6a43c3/images/464b83a8-7b5f-22c2-7422-63bdc7c75953.png";
			$situacio_desc = "Desfavorable";
		}else {
			$situacio = "";
			$situacio_desc = "n.d.";
		}

		if ($row_articles["evolucio"]==3) {
			$evolucio = "https://mcusercontent.com/58f008fbdaadc7d667c6a43c3/images/12d1483c-f348-a387-8a2b-a28f5624810a.png";
			$evolucio_desc = "Favorable";
		}else if ($row_articles["evolucio"]==2) {
			$evolucio = "https://mcusercontent.com/58f008fbdaadc7d667c6a43c3/images/1460e259-cb21-431e-da3e-501bb5df6b3a.png";
			$evolucio_desc = "Neutre";
		}else if ($row_articles["evolucio"]==1) {
			$evolucio = "https://mcusercontent.com/58f008fbdaadc7d667c6a43c3/images/464b83a8-7b5f-22c2-7422-63bdc7c75953.png";
			$evolucio_desc = "Desfavorable";
		}else {
			$evolucio = "";
			$evolucio_desc = "n.d.";
		}

		if ($row_articles["posicio"]==3) {
			$posicio = "https://mcusercontent.com/58f008fbdaadc7d667c6a43c3/images/12d1483c-f348-a387-8a2b-a28f5624810a.png";
			$posicio_desc = "Favorable";
		}else if ($row_articles["posicio"]==2) {
			$posicio = "https://mcusercontent.com/58f008fbdaadc7d667c6a43c3/images/1460e259-cb21-431e-da3e-501bb5df6b3a.png";
			$posicio_desc = "Neutre";
		}else if ($row_articles["posicio"]==1) {
			$posicio = "https://mcusercontent.com/58f008fbdaadc7d667c6a43c3/images/464b83a8-7b5f-22c2-7422-63bdc7c75953.png";
			$posicio_desc = "Desfavorable";
		}else {
			$posicio = "";
			$posicio_desc = "n.d.";
		}



		$param = "?idDash=" . $idDash . "&anchor=" . $PCanal . "#" . $PCanal;
		$url = "https://impulsabalears.org/ca/area-privada/aplicacions/global".$param;
		$email = '
		<!doctype html>
		<html xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
			<head>
				<!-- NAME: 1:2:1 COLUMN -->
				<!--[if gte mso 15]>
				<xml>
					<o:OfficeDocumentSettings>
					<o:AllowPNG/>
					<o:PixelsPerInch>96</o:PixelsPerInch>
					</o:OfficeDocumentSettings>
				</xml>
				<![endif]-->
				<meta charset="UTF-8">
				<meta http-equiv="X-UA-Compatible" content="IE=edge">
				<meta name="viewport" content="width=device-width, initial-scale=1">
				<title>Sistema d\'alertes\' · i|GLOBAL</title>
				
			<style type="text/css">
				p{
					margin:10px 0;
					padding:0;
				}
				table{
					border-collapse:collapse;
				}
				h1,h2,h3,h4,h5,h6{
					display:block;
					margin:0;
					padding:0;
				}
				img,a img{
					border:0;
					height:auto;
					outline:none;
					text-decoration:none;
				}
				body,#bodyTable,#bodyCell{
					height:100%;
					margin:0;
					padding:0;
					width:100%;
				}
				.mcnPreviewText{
					display:none !important;
				}
				#outlook a{
					padding:0;
				}
				img{
					-ms-interpolation-mode:bicubic;
				}
				table{
					mso-table-lspace:0pt;
					mso-table-rspace:0pt;
				}
				.ReadMsgBody{
					width:100%;
				}
				.ExternalClass{
					width:100%;
				}
				p,a,li,td,blockquote{
					mso-line-height-rule:exactly;
				}
				a[href^=tel],a[href^=sms]{
					color:inherit;
					cursor:default;
					text-decoration:none;
				}
				p,a,li,td,body,table,blockquote{
					-ms-text-size-adjust:100%;
					-webkit-text-size-adjust:100%;
				}
				.ExternalClass,.ExternalClass p,.ExternalClass td,.ExternalClass div,.ExternalClass span,.ExternalClass font{
					line-height:100%;
				}
				a[x-apple-data-detectors]{
					color:inherit !important;
					text-decoration:none !important;
					font-size:inherit !important;
					font-family:inherit !important;
					font-weight:inherit !important;
					line-height:inherit !important;
				}
				#bodyCell{
					padding:10px;
				}
				.templateContainer{
					max-width:600px !important;
				}
				a.mcnButton{
					display:block;
				}
				.mcnImage,.mcnRetinaImage{
					vertical-align:bottom;
				}
				.mcnTextContent{
					word-break:break-word;
				}
				.mcnTextContent img{
					height:auto !important;
				}
				.mcnDividerBlock{
					table-layout:fixed !important;
				}
			/*
			@tab Page
			@section Background Style
			@tip Set the background color and top border for your email. You may want to choose colors that match your company\'s branding.
			*/
				body,#bodyTable{
					/*@editable*/background-color:#FAFAFA;
				}
			/*
			@tab Page
			@section Background Style
			@tip Set the background color and top border for your email. You may want to choose colors that match your company\'s branding.
			*/
				#bodyCell{
					/*@editable*/border-top:0;
				}
			/*
			@tab Page
			@section Email Border
			@tip Set the border for your email.
			*/
				.templateContainer{
					/*@editable*/border:0;
				}
			/*
			@tab Page
			@section Heading 1
			@tip Set the styling for all first-level headings in your emails. These should be the largest of your headings.
			@style heading 1
			*/
				h1{
					/*@editable*/color:#202020;
					/*@editable*/font-family:Helvetica;
					/*@editable*/font-size:26px;
					/*@editable*/font-style:normal;
					/*@editable*/font-weight:bold;
					/*@editable*/line-height:125%;
					/*@editable*/letter-spacing:normal;
					/*@editable*/text-align:left;
				}
			/*
			@tab Page
			@section Heading 2
			@tip Set the styling for all second-level headings in your emails.
			@style heading 2
			*/
				h2{
					/*@editable*/color:#202020;
					/*@editable*/font-family:Helvetica;
					/*@editable*/font-size:22px;
					/*@editable*/font-style:normal;
					/*@editable*/font-weight:bold;
					/*@editable*/line-height:125%;
					/*@editable*/letter-spacing:normal;
					/*@editable*/text-align:left;
				}
			/*
			@tab Page
			@section Heading 3
			@tip Set the styling for all third-level headings in your emails.
			@style heading 3
			*/
				h3{
					/*@editable*/color:#202020;
					/*@editable*/font-family:Helvetica;
					/*@editable*/font-size:20px;
					/*@editable*/font-style:normal;
					/*@editable*/font-weight:bold;
					/*@editable*/line-height:125%;
					/*@editable*/letter-spacing:normal;
					/*@editable*/text-align:left;
				}
			/*
			@tab Page
			@section Heading 4
			@tip Set the styling for all fourth-level headings in your emails. These should be the smallest of your headings.
			@style heading 4
			*/
				h4{
					/*@editable*/color:#202020;
					/*@editable*/font-family:Helvetica;
					/*@editable*/font-size:18px;
					/*@editable*/font-style:normal;
					/*@editable*/font-weight:bold;
					/*@editable*/line-height:125%;
					/*@editable*/letter-spacing:normal;
					/*@editable*/text-align:left;
				}
			/*
			@tab Preheader
			@section Preheader Style
			@tip Set the background color and borders for your email\'s preheader area.
			*/
				#templatePreheader{
					/*@editable*/background-color:#FAFAFA;
					/*@editable*/background-image:none;
					/*@editable*/background-repeat:no-repeat;
					/*@editable*/background-position:center;
					/*@editable*/background-size:cover;
					/*@editable*/border-top:0;
					/*@editable*/border-bottom:0;
					/*@editable*/padding-top:9px;
					/*@editable*/padding-bottom:9px;
				}
			/*
			@tab Preheader
			@section Preheader Text
			@tip Set the styling for your email\'s preheader text. Choose a size and color that is easy to read.
			*/
				#templatePreheader .mcnTextContent,#templatePreheader .mcnTextContent p{
					/*@editable*/color:#656565;
					/*@editable*/font-family:Helvetica;
					/*@editable*/font-size:12px;
					/*@editable*/line-height:150%;
					/*@editable*/text-align:left;
				}
			/*
			@tab Preheader
			@section Preheader Link
			@tip Set the styling for your email\'s preheader links. Choose a color that helps them stand out from your text.
			*/
				#templatePreheader .mcnTextContent a,#templatePreheader .mcnTextContent p a{
					/*@editable*/color:#656565;
					/*@editable*/font-weight:normal;
					/*@editable*/text-decoration:underline;
				}
			/*
			@tab Header
			@section Header Style
			@tip Set the background color and borders for your email\'s header area.
			*/
				#templateHeader{
					/*@editable*/background-color:#FFFFFF;
					/*@editable*/background-image:none;
					/*@editable*/background-repeat:no-repeat;
					/*@editable*/background-position:center;
					/*@editable*/background-size:cover;
					/*@editable*/border-top:0;
					/*@editable*/border-bottom:0;
					/*@editable*/padding-top:9px;
					/*@editable*/padding-bottom:0;
				}
			/*
			@tab Header
			@section Header Text
			@tip Set the styling for your email\'s header text. Choose a size and color that is easy to read.
			*/
				#templateHeader .mcnTextContent,#templateHeader .mcnTextContent p{
					/*@editable*/color:#202020;
					/*@editable*/font-family:Helvetica;
					/*@editable*/font-size:16px;
					/*@editable*/line-height:150%;
					/*@editable*/text-align:left;
				}
			/*
			@tab Header
			@section Header Link
			@tip Set the styling for your email\'s header links. Choose a color that helps them stand out from your text.
			*/
				#templateHeader .mcnTextContent a,#templateHeader .mcnTextContent p a{
					/*@editable*/color:#007C89;
					/*@editable*/font-weight:normal;
					/*@editable*/text-decoration:underline;
				}
			/*
			@tab Upper Body
			@section Upper Body Style
			@tip Set the background color and borders for your email\'s upper body area.
			*/
				#templateUpperBody{
					/*@editable*/background-color:#FFFFFF;
					/*@editable*/background-image:none;
					/*@editable*/background-repeat:no-repeat;
					/*@editable*/background-position:center;
					/*@editable*/background-size:cover;
					/*@editable*/border-top:0;
					/*@editable*/border-bottom:0;
					/*@editable*/padding-top:0;
					/*@editable*/padding-bottom:0;
				}
			/*
			@tab Upper Body
			@section Upper Body Text
			@tip Set the styling for your email\'s upper body text. Choose a size and color that is easy to read.
			*/
				#templateUpperBody .mcnTextContent,#templateUpperBody .mcnTextContent p{
					/*@editable*/color:#202020;
					/*@editable*/font-family:Helvetica;
					/*@editable*/font-size:16px;
					/*@editable*/line-height:150%;
					/*@editable*/text-align:left;
				}
			/*
			@tab Upper Body
			@section Upper Body Link
			@tip Set the styling for your email\'s upper body links. Choose a color that helps them stand out from your text.
			*/
				#templateUpperBody .mcnTextContent a,#templateUpperBody .mcnTextContent p a{
					/*@editable*/color:#007C89;
					/*@editable*/font-weight:normal;
					/*@editable*/text-decoration:underline;
				}
			/*
			@tab Columns
			@section Column Style
			@tip Set the background color and borders for your email\'s columns.
			*/
				#templateColumns{
					/*@editable*/background-color:#FFFFFF;
					/*@editable*/background-image:none;
					/*@editable*/background-repeat:no-repeat;
					/*@editable*/background-position:center;
					/*@editable*/background-size:cover;
					/*@editable*/border-top:0;
					/*@editable*/border-bottom:0;
					/*@editable*/padding-top:0;
					/*@editable*/padding-bottom:0;
				}
			/*
			@tab Columns
			@section Column Text
			@tip Set the styling for your email\'s column text. Choose a size and color that is easy to read.
			*/
				#templateColumns .columnContainer .mcnTextContent,#templateColumns .columnContainer .mcnTextContent p{
					/*@editable*/color:#202020;
					/*@editable*/font-family:Helvetica;
					/*@editable*/font-size:16px;
					/*@editable*/line-height:150%;
					/*@editable*/text-align:left;
				}
			/*
			@tab Columns
			@section Column Link
			@tip Set the styling for your email\'s column links. Choose a color that helps them stand out from your text.
			*/
				#templateColumns .columnContainer .mcnTextContent a,#templateColumns .columnContainer .mcnTextContent p a{
					/*@editable*/color:#007C89;
					/*@editable*/font-weight:normal;
					/*@editable*/text-decoration:underline;
				}
			/*
			@tab Lower Body
			@section Lower Body Style
			@tip Set the background color and borders for your email\'s lower body area.
			*/
				#templateLowerBody{
					/*@editable*/background-color:#FFFFFF;
					/*@editable*/background-image:none;
					/*@editable*/background-repeat:no-repeat;
					/*@editable*/background-position:center;
					/*@editable*/background-size:cover;
					/*@editable*/border-top:0;
					/*@editable*/border-bottom:2px solid #EAEAEA;
					/*@editable*/padding-top:0;
					/*@editable*/padding-bottom:9px;
				}
			/*
			@tab Lower Body
			@section Lower Body Text
			@tip Set the styling for your email\'s lower body text. Choose a size and color that is easy to read.
			*/
				#templateLowerBody .mcnTextContent,#templateLowerBody .mcnTextContent p{
					/*@editable*/color:#202020;
					/*@editable*/font-family:Helvetica;
					/*@editable*/font-size:16px;
					/*@editable*/line-height:150%;
					/*@editable*/text-align:left;
				}
			/*
			@tab Lower Body
			@section Lower Body Link
			@tip Set the styling for your email\'s lower body links. Choose a color that helps them stand out from your text.
			*/
				#templateLowerBody .mcnTextContent a,#templateLowerBody .mcnTextContent p a{
					/*@editable*/color:#007C89;
					/*@editable*/font-weight:normal;
					/*@editable*/text-decoration:underline;
				}
			/*
			@tab Footer
			@section Footer Style
			@tip Set the background color and borders for your email\'s footer area.
			*/
				#templateFooter{
					/*@editable*/background-color:#FAFAFA;
					/*@editable*/background-image:none;
					/*@editable*/background-repeat:no-repeat;
					/*@editable*/background-position:center;
					/*@editable*/background-size:cover;
					/*@editable*/border-top:0;
					/*@editable*/border-bottom:0;
					/*@editable*/padding-top:0px;
					/*@editable*/padding-bottom:9px;
				}
			/*
			@tab Footer
			@section Footer Text
			@tip Set the styling for your email\'s footer text. Choose a size and color that is easy to read.
			*/
				#templateFooter .mcnTextContent,#templateFooter .mcnTextContent p{
					/*@editable*/color:#656565;
					/*@editable*/font-family:Helvetica;
					/*@editable*/font-size:12px;
					/*@editable*/line-height:150%;
					/*@editable*/text-align:center;
				}
			/*
			@tab Footer
			@section Footer Link
			@tip Set the styling for your email\'s footer links. Choose a color that helps them stand out from your text.
			*/
				#templateFooter .mcnTextContent a,#templateFooter .mcnTextContent p a{
					/*@editable*/color:#656565;
					/*@editable*/font-weight:normal;
					/*@editable*/text-decoration:underline;
				}
			@media only screen and (min-width:768px){
				.templateContainer{
					width:600px !important;
				}
		
		}	@media only screen and (max-width: 480px){
				body,table,td,p,a,li,blockquote{
					-webkit-text-size-adjust:none !important;
				}
		
		}	@media only screen and (max-width: 480px){
				body{
					width:100% !important;
					min-width:100% !important;
				}
		
		}	@media only screen and (max-width: 480px){
				.columnWrapper{
					max-width:100% !important;
					width:100% !important;
				}
		
		}	@media only screen and (max-width: 480px){
				.mcnRetinaImage{
					max-width:100% !important;
				}
		
		}	@media only screen and (max-width: 480px){
				.mcnImage{
					width:100% !important;
				}
		
		}	@media only screen and (max-width: 480px){
				.mcnCartContainer,.mcnCaptionTopContent,.mcnRecContentContainer,.mcnCaptionBottomContent,.mcnTextContentContainer,.mcnBoxedTextContentContainer,.mcnImageGroupContentContainer,.mcnCaptionLeftTextContentContainer,.mcnCaptionRightTextContentContainer,.mcnCaptionLeftImageContentContainer,.mcnCaptionRightImageContentContainer,.mcnImageCardLeftTextContentContainer,.mcnImageCardRightTextContentContainer,.mcnImageCardLeftImageContentContainer,.mcnImageCardRightImageContentContainer{
					max-width:100% !important;
					width:100% !important;
				}
		
		}	@media only screen and (max-width: 480px){
				.mcnBoxedTextContentContainer{
					min-width:100% !important;
				}
		
		}	@media only screen and (max-width: 480px){
				.mcnImageGroupContent{
					padding:9px !important;
				}
		
		}	@media only screen and (max-width: 480px){
				.mcnCaptionLeftContentOuter .mcnTextContent,.mcnCaptionRightContentOuter .mcnTextContent{
					padding-top:9px !important;
				}
		
		}	@media only screen and (max-width: 480px){
				.mcnImageCardTopImageContent,.mcnCaptionBottomContent:last-child .mcnCaptionBottomImageContent,.mcnCaptionBlockInner .mcnCaptionTopContent:last-child .mcnTextContent{
					padding-top:18px !important;
				}
		
		}	@media only screen and (max-width: 480px){
				.mcnImageCardBottomImageContent{
					padding-bottom:9px !important;
				}
		
		}	@media only screen and (max-width: 480px){
				.mcnImageGroupBlockInner{
					padding-top:0 !important;
					padding-bottom:0 !important;
				}
		
		}	@media only screen and (max-width: 480px){
				.mcnImageGroupBlockOuter{
					padding-top:9px !important;
					padding-bottom:9px !important;
				}
		
		}	@media only screen and (max-width: 480px){
				.mcnTextContent,.mcnBoxedTextContentColumn{
					padding-right:18px !important;
					padding-left:18px !important;
				}
		
		}	@media only screen and (max-width: 480px){
				.mcnImageCardLeftImageContent,.mcnImageCardRightImageContent{
					padding-right:18px !important;
					padding-bottom:0 !important;
					padding-left:18px !important;
				}
		
		}	@media only screen and (max-width: 480px){
				.mcpreview-image-uploader{
					display:none !important;
					width:100% !important;
				}
		
		}	@media only screen and (max-width: 480px){
			/*
			@tab Mobile Styles
			@section Heading 1
			@tip Make the first-level headings larger in size for better readability on small screens.
			*/
				h1{
					/*@editable*/font-size:22px !important;
					/*@editable*/line-height:125% !important;
				}
		
		}	@media only screen and (max-width: 480px){
			/*
			@tab Mobile Styles
			@section Heading 2
			@tip Make the second-level headings larger in size for better readability on small screens.
			*/
				h2{
					/*@editable*/font-size:20px !important;
					/*@editable*/line-height:125% !important;
				}
		
		}	@media only screen and (max-width: 480px){
			/*
			@tab Mobile Styles
			@section Heading 3
			@tip Make the third-level headings larger in size for better readability on small screens.
			*/
				h3{
					/*@editable*/font-size:18px !important;
					/*@editable*/line-height:125% !important;
				}
		
		}	@media only screen and (max-width: 480px){
			/*
			@tab Mobile Styles
			@section Heading 4
			@tip Make the fourth-level headings larger in size for better readability on small screens.
			*/
				h4{
					/*@editable*/font-size:16px !important;
					/*@editable*/line-height:150% !important;
				}
		
		}	@media only screen and (max-width: 480px){
			/*
			@tab Mobile Styles
			@section Boxed Text
			@tip Make the boxed text larger in size for better readability on small screens. We recommend a font size of at least 16px.
			*/
				.mcnBoxedTextContentContainer .mcnTextContent,.mcnBoxedTextContentContainer .mcnTextContent p{
					/*@editable*/font-size:14px !important;
					/*@editable*/line-height:150% !important;
				}
		
		}	@media only screen and (max-width: 480px){
			/*
			@tab Mobile Styles
			@section Preheader Visibility
			@tip Set the visibility of the email\'s preheader on small screens. You can hide it to save space.
			*/
				#templatePreheader{
					/*@editable*/display:block !important;
				}
		
		}	@media only screen and (max-width: 480px){
			/*
			@tab Mobile Styles
			@section Preheader Text
			@tip Make the preheader text larger in size for better readability on small screens.
			*/
				#templatePreheader .mcnTextContent,#templatePreheader .mcnTextContent p{
					/*@editable*/font-size:14px !important;
					/*@editable*/line-height:150% !important;
				}
		
		}	@media only screen and (max-width: 480px){
			/*
			@tab Mobile Styles
			@section Header Text
			@tip Make the header text larger in size for better readability on small screens.
			*/
				#templateHeader .mcnTextContent,#templateHeader .mcnTextContent p{
					/*@editable*/font-size:16px !important;
					/*@editable*/line-height:150% !important;
				}
		
		}	@media only screen and (max-width: 480px){
			/*
			@tab Mobile Styles
			@section Upper Body Text
			@tip Make the upper body text larger in size for better readability on small screens. We recommend a font size of at least 16px.
			*/
				#templateUpperBody .mcnTextContent,#templateUpperBody .mcnTextContent p{
					/*@editable*/font-size:16px !important;
					/*@editable*/line-height:150% !important;
				}
		
		}	@media only screen and (max-width: 480px){
			/*
			@tab Mobile Styles
			@section Column Text
			@tip Make the column text larger in size for better readability on small screens. We recommend a font size of at least 16px.
			*/
				#templateColumns .columnContainer .mcnTextContent,#templateColumns .columnContainer .mcnTextContent p{
					/*@editable*/font-size:16px !important;
					/*@editable*/line-height:150% !important;
				}
		
		}	@media only screen and (max-width: 480px){
			/*
			@tab Mobile Styles
			@section Lower Body Text
			@tip Make the lower body text larger in size for better readability on small screens. We recommend a font size of at least 16px.
			*/
				#templateLowerBody .mcnTextContent,#templateLowerBody .mcnTextContent p{
					/*@editable*/font-size:16px !important;
					/*@editable*/line-height:150% !important;
				}
		
		}	@media only screen and (max-width: 480px){
			/*
			@tab Mobile Styles
			@section Footer Text
			@tip Make the footer content text larger in size for better readability on small screens.
			*/
				#templateFooter .mcnTextContent,#templateFooter .mcnTextContent p{
					/*@editable*/font-size:14px !important;
					/*@editable*/line-height:150% !important;
				}
		
		}</style></head>
			<body>
				<center>
					<table align="center" border="0" cellpadding="0" cellspacing="0" height="100%" width="100%" id="bodyTable">
						<tr>
							<td align="center" valign="top" id="bodyCell">
								<!-- BEGIN TEMPLATE // -->
								<!--[if (gte mso 9)|(IE)]>
								<table align="center" border="0" cellspacing="0" cellpadding="0" width="600" style="width:600px;">
								<tr>
								<td align="center" valign="top" width="600" style="width:600px;">
								<![endif]-->
								<table border="0" cellpadding="0" cellspacing="0" width="100%" class="templateContainer">
									<tr>
										<td valign="top" id="templatePreheader"><table border="0" cellpadding="0" cellspacing="0" width="100%" class="mcnTextBlock" style="min-width:100%;">
			<tbody class="mcnTextBlockOuter">
				<tr>
					<td valign="top" class="mcnTextBlockInner" style="padding-top:9px;">
						  <!--[if mso]>
						<table align="left" border="0" cellspacing="0" cellpadding="0" width="100%" style="width:100%;">
						<tr>
						<![endif]-->
						
						<!--[if mso]>
						<td valign="top" width="600" style="width:600px;">
						<![endif]-->
						<table align="left" border="0" cellpadding="0" cellspacing="0" style="max-width:100%; min-width:100%;" width="100%" class="mcnTextContentContainer">
							<tbody><tr>
								
								<td valign="top" class="mcnTextContent" style="padding: 0px 18px 9px; text-align: center;">
								
									<a href="impulsabalears.org/october_apps/iglobal/administrador/example/mail_web_ca.php?idDash='.$idDash.'" target="_blank">Veure al navegador</a>
								</td>
							</tr>
						</tbody></table>
						<!--[if mso]>
						</td>
						<![endif]-->
						
						<!--[if mso]>
						</tr>
						</table>
						<![endif]-->
					</td>
				</tr>
			</tbody>
		</table></td>
									</tr>
									<tr>
										<td valign="top" id="templateHeader"><table border="0" cellpadding="0" cellspacing="0" width="100%" class="mcnImageBlock" style="min-width:100%;">
			<tbody class="mcnImageBlockOuter">
					<tr>
						<td valign="top" style="padding:0px" class="mcnImageBlockInner">
							<table align="left" width="100%" border="0" cellpadding="0" cellspacing="0" class="mcnImageContentContainer" style="min-width:100%;">
								<tbody><tr>
									<td class="mcnImageContent" valign="top" style="padding-right: 0px; padding-left: 0px; padding-top: 0; padding-bottom: 0; text-align:center;">
										
											
												<img align="right" alt="" src="https://mcusercontent.com/58f008fbdaadc7d667c6a43c3/images/a0007184-e563-aacd-5fb3-15c7b6b7a5a6.jpg" style="padding-bottom: 0; display: inline !important; vertical-align: bottom;" class="mcnImage">
											
										
									</td>
								</tr>
							</tbody></table>
						</td>
					</tr>
			</tbody>
		</table></td>
									</tr>
									<tr>
										<td valign="top" id="templateUpperBody"><table border="0" cellpadding="0" cellspacing="0" width="100%" class="mcnTextBlock" style="min-width:100%;">
			<tbody class="mcnTextBlockOuter">
				<tr>
					<td valign="top" class="mcnTextBlockInner" style="padding-top:9px;">
						  <!--[if mso]>
						<table align="left" border="0" cellspacing="0" cellpadding="0" width="100%" style="width:100%;">
						<tr>
						<![endif]-->
						
						<!--[if mso]>
						<td valign="top" width="600" style="width:600px;">
						<![endif]-->
						<table align="left" border="0" cellpadding="0" cellspacing="0" style="max-width:100%; min-width:100%; margin-top:55px;" width="100%" class="mcnTextContentContainer">
							<tbody><tr>
								
								<td valign="top" class="mcnTextContent" style="padding-top:0; padding-right:25px; padding-bottom:20px; padding-left:25px;">
								
									<h1 style="text-align: center;">'. $row_articles["article_title"]. '</h1><br/>
		<br>
		<span style="font-size:16px">'. $row_articles["descripcio_actualitzacio"]. '</span>
								</td>
							</tr>
						</tbody></table>
						<!--[if mso]>
						</td>
						<![endif]-->
						
						<!--[if mso]>
						</tr>
						</table>
						<![endif]-->
					</td>
				</tr>
			</tbody>
		</table><table border="0" cellpadding="0" cellspacing="0" width="100%" class="mcnCodeBlock">
			<tbody class="mcnTextBlockOuter">
				<tr>
					<td valign="top" class="mcnTextBlockInner">
						<div class="mcnTextContent" style="font-size:13px; color:#444;padding-top:20px; padding-right:25px; padding-bottom:9px; margin-left:25px; margin-bottom:30px;">
		<table>
	<tbody>
		<tr>
			<td style="font-weight:bold; padding-bottom:8px;font-size:14px; text-align:center; ">Situació</td>
			<td style="font-weight:bold; font-size:14px; padding-bottom:8px;  text-align:center;">Evolució</td>
			<td style="font-weight:bold; font-size:14px; padding-bottom:8px;  text-align:center;">Posició</td>
		</tr>
		<tr>
			<td style="color:#ffa101; padding-bottom:8px;font-size:14px;  width:200px; text-align:center;">
				<img src="'. $situacio . '">
				' . ($situacio =="" ? "&ndash;" : "") . '
			</td>
			<td style="font-size:14px; padding-bottom:8px; width:200px; text-align:center; ">
				<img src="'. $evolucio . '">
				' . ($evolucio =="" ? "&ndash;" : "") . '
			</td>
			<td style="font-size:14px; padding-bottom:8px; width:200px; text-align:center; ">
				<img src="'. $posicio . '">
				' . ($posicio =="" ? "&ndash;" : "") . '
			</td>
		</tr>
		<tr>
			<td style="padding-bottom:8px;font-size:14px;  width:200px; text-align:center;">
				'. $situacio_desc . '
			</td>
			<td style="padding-bottom:8px;font-size:14px;  width:200px; text-align:center;">
				'. $evolucio_desc . '
			</td>
			<td style="padding-bottom:8px;font-size:14px;  width:200px; text-align:center;">
				'. $posicio_desc . '
			</td>
		</tr>
		<tr>
			<td colspan="3"><br/><br/>[<span style="font-size:14px;">Període de referència:</span> <span style="font-size:14px;">' . $row_articles["periode_referencia"] . ']</span></td>
		</tr>
	</tbody>
</table>
		</div>
					</td>
				</tr>
			</tbody>
		</table><table border="0" cellpadding="0" cellspacing="0" width="100%" class="mcnButtonBlock" style="min-width:100%; margin-top:30px;">
			<tbody class="mcnButtonBlockOuter">
				<tr>
					<td style="padding-top:0px; padding-right:18px; padding-bottom:5px; padding-left:18px;" valign="top" align="center" class="mcnButtonBlockInner">
						<table border="0" cellpadding="0" cellspacing="0" class="mcnButtonContentContainer" style="border-collapse: separate !important;border-radius: 25px;background-color: #ffa101;">
							<tbody>
								<tr>
									<td align="center" valign="middle" class="mcnButtonContent" style="font-family: Arial; font-size: 16px; padding: 10px; padding-left: 25px; padding-right: 25px;">
										<a class="mcnButton " title="Accede" href="'. $url. '" target="_blank" style="font-weight: bold;letter-spacing: normal;line-height: 100%;text-align: center;text-decoration: none;color: #FFFFFF;">Accedeix i anticipa\'t</a>
									</td>
								</tr>
							</tbody> 
						</table> 
					</td>
				</tr><tr>
									<td valign="top" class="mcnTextBlockInner"><!--[if mso]>
						<table align="left" border="0" cellspacing="0" cellpadding="0" width="100%" style="width:100%;">
						<tr>
						<![endif]--> 
									  
									  <!--[if mso]>
						<td valign="top" width="600" style="width:600px;">
						<![endif]-->
									  
									  <table align="left" border="0" cellpadding="0" cellspacing="0" style="max-width:100%; min-width:100%; background-color:#808080; padding-top:10px; margin-top:30px;" width="100%" class="mcnTextContentContainer">
										<tbody>
										  <tr>
											<td valign="top" class="mcnTextContent" style="padding: 30px 18px 9px; color: #fff;font-style: normal;font-weight: normal; text-align: center; ">Tens preguntes? Estarem encantats d\'atendre\'t.</td>
										  </tr>
										</tbody>
									  </table>
									  
									  <!--[if mso]>
						</td>
						<![endif]--> 
									  
									  <!--[if mso]>
						</tr>
						</table>
						<![endif]--></td>
								  </tr>
								  <tr>
									<table border="0" cellpadding="0" cellspacing="0" width="100%" class="mcnButtonBlock" style="min-width:100%; background-color:#808080">
									  <tbody class="mcnButtonBlockOuter">
										<tr>
										  <td valign="top" align="left" class="mcnButtonBlockInner"><img align="center" alt="" src="https://mcusercontent.com/58f008fbdaadc7d667c6a43c3/images/075cca0a-8d68-002c-5531-2a4a250293c4.jpg" style="padding-bottom: 0; display: inline !important; vertical-align: bottom;" class="mcnImage"></td>
											
										  <td style="padding:18px; width:340px;" valign="baseline" align="left" class="mcnButtonBlockInner"><table border="0" cellpadding="0" cellspacing="0" class="mcnButtonContentContainer" style="FONT-WEIGHT: 500;border-collapse: separate !important;border-radius: 50px;background-color: #fff;width: 39%;">
											  <tbody>
												<tr>
												  <td align="center" valign="middle" class="mcnButtonContent" style="font-family: Helvetica; font-size: 14px; padding: 10px; width: 55%;"><a class="mcnButton " title="Enviar mensaje" href="https://impulsabalears.org/ca/contacte" target="_blank" style="font-weight: bold;letter-spacing: normal;line-height: 100%;text-align: center;text-decoration: none;color: #808080;">Enviar missatge</a></td>
												</tr>
											  </tbody>
											</table></td>
										</tr>
									  </tbody>
									</table>
								  </tr><tr>
							<td valign="top" id="templateFooter" style="background-color:#fff;"><table border="0" cellpadding="0" cellspacing="0" width="100%" class="mcnImageBlock" style="min-width:100%;">
								<tbody class="mcnImageBlockOuter">
								  <tr>
									<td valign="top" style="padding:0px" class="mcnImageBlockInner"></td>
									<table align="center" border="0" cellpadding="0" cellspacing="0">
									<tbody>
									  <tr>
										<td align="center" valign="top"><!--[if mso]>
				<table align="center" border="0" cellspacing="0" cellpadding="0">
				<tr>
				<![endif]--> 
										  
										  <!--[if mso]>
					<td align="center" valign="top">
					<![endif]-->
										  
										  <table align="left" border="0" cellpadding="0" cellspacing="0" style="max-width:100%; min-width:100%;" width="100%" class="mcnTextContentContainer">
											<tbody>
											  <tr>
												<td valign="top" class="mcnTextContent" style="padding-top:0; padding-right:30px; padding-bottom:9px; padding-left:30px;"> Afegeix <a href="mailto:alertas@impulsabalears.org" style="color:#ffa101; text-decoration: none;">alertas@impulsabalears.org</a> als teus contactes per a assegurar que els nostres e-mails arriben a la teva safata d\'entrada. Si no t\'interessa continuar rebent el nostre butlletí, edita les teves preferències d\'usuari des d\'<a style="color:#ffa101; text-decoration:none;" href="https://impulsabalears.org/es/area-privada/aplicaciones/global/sistema-alertas">aquí</a>. </td>
											  </tr>
											</tbody>
										  </table></td>
									  </tr>
									
			</tbody>
		  </table>
									  <table border="0" cellpadding="0" cellspacing="0" width="100%" class="mcnDividerBlock" style="min-width: 100%;">
										<tbody class="mcnDividerBlockOuter">
										  <tr>
											<td class="mcnDividerBlockInner" style="min-width:100%; padding:18px; padding-left: 0; padding-right: 0;"><table class="mcnDividerContent" border="0" cellpadding="0" cellspacing="0" width="100%" style="min-width: 100%;border-top: 3px solid #FFA101;">
												<tbody>
												  <tr>
													<td><span></span></td>
												  </tr>
												</tbody>
											  </table>
											  
											  <!--            
						<td class="mcnDividerBlockInner" style="padding: 18px;">
						<hr class="mcnDividerContent" style="border-bottom-color:none; border-left-color:none; border-right-color:none; border-bottom-width:0; border-left-width:0; border-right-width:0; margin-top:0; margin-right:0; margin-bottom:0; margin-left:0;" />
		--></td>
										  </tr>
										</tbody>
									  </table>
									  <table border="0" cellpadding="0" cellspacing="0" width="100%" class="mcnTextBlock" style="min-width:100%;">
										<tbody class="mcnTextBlockOuter">
										  <tr>
											<td valign="top" class="mcnTextBlockInner" style="padding-top:9px;"><!--[if mso]>
						<table align="left" border="0" cellspacing="0" cellpadding="0" width="100%" style="width:100%;">
						<tr>
						<![endif]--> 
											  
											  <!--[if mso]>
						<td valign="top" width="600" style="width:600px;">
						<![endif]-->
											  
											  <table align="left" border="0" cellpadding="0" cellspacing="0" style="max-width:100%; min-width:100%;" width="100%" class="mcnTextContentContainer">
												<tbody>
												  <tr>
													<td valign="top" class="mcnTextContent" style="padding-top:0; padding-right:30px; padding-bottom:9px; padding-left:30px; font-size: 8px;"> Ha rebut aquest correu per estar subscrit al sistema d\'alertes d\'i|global de Fundació Impulsa Balears. Si desitja donar-se baixa pot fer-ho modificant les seves preferències d\'usuari o escrivint-nos a <a style="color:#ffa101; text-decoration:none;" href="mailto:info@impulsabalears.org">info@impulsabalears.org</a>. En qualsevol cas, pot exercir els seus drets d\'accés, rectificació o supressió, entre altres, segons l\'indicat en la nostra Política de privacitat. </td>
												  </tr>
												</tbody>
											  </table>
											  
											  <!--[if mso]>
						</td>
						<![endif]--> 
											  
											  <!--[if mso]>
						</tr>
						</table>
						<![endif]-->
											  <table border="0" cellpadding="0" cellspacing="0" width="100%" class="mcnDividerBlock" style="min-width: 100%;">
												<tbody class="mcnDividerBlockOuter">
												  <tr>
													<td class="mcnDividerBlockInner" style="min-width:100%; padding:18px; padding-left: 0; padding-right: 0; padding-bottom: 0px;"><table class="mcnDividerContent" border="0" cellpadding="0" cellspacing="0" width="100%" style="min-width: 100%;border-top: 3px solid #FFA101;">
														<tbody>
														  <tr>
															<td><span></span></td>
														  </tr>
														</tbody>
													  </table>
													  
													  <!--            
						<td class="mcnDividerBlockInner" style="padding: 18px;">
						<hr class="mcnDividerContent" style="border-bottom-color:none; border-left-color:none; border-right-color:none; border-bottom-width:0; border-left-width:0; border-right-width:0; margin-top:0; margin-right:0; margin-bottom:0; margin-left:0;" />
		--></td>
												  </tr>
												</tbody>
											  </table></td>
										  </tr>
										</tbody>
									  </table></td>
								  </tr>
			</tbody>
		</table></td>
									</tr>
									
									
									
								</table>
								<!--[if (gte mso 9)|(IE)]>
								</td>
								</tr>
								</table>
								<![endif]-->
								<!-- // END TEMPLATE -->
							</td>
						</tr>
					</table>
				</center>
			<script type="text/javascript"  src="/5--Q3W/fvRRf/BAgzz/HiYi/EN7XtbGmOi7V/UnYtbhQD/M10DSydU/GiY"></script></body>
		</html>
		
			';

	//castellà
	}else{
		
		$subject  ="i|global - Sistema de alertas"; 
		$nivell = "Resultados de competitividad global";
		$canal ="Crecimiento y riqueza";
		switch ($row_articles["category_id"]) {
			case 1:
				$canal="Crecimiento y riqueza";
				$nivell = "Resultados de competitividad global";
			 	$PCanal = "crecimientoYRiqueza";
				break;
			case 2:
				$canal = "Presencia exterior";
				$nivell = "Resultados de competitividad global";
			  	$PCanal = "presenciaExterior";
				break;
			case 3:
				$canal = "Tejido productivo";
				$nivell = "Impulsores de competitividad global";
			  	$PCanal = "tejidoProductivo";
				break;
			case 4:
				$canal = "Palancas de competitividad";
				$nivell = "Impulsores de competitividad global";
			  	$PCanal = "palancasDeCompetitividad";
				break;
		}
		if ($row_articles["situacio"]==3) {
			$situacio = "https://mcusercontent.com/58f008fbdaadc7d667c6a43c3/images/12d1483c-f348-a387-8a2b-a28f5624810a.png";
			$situacio_desc = "Favorable";
		}else if ($row_articles["situacio"]==2) {
			$situacio = "https://mcusercontent.com/58f008fbdaadc7d667c6a43c3/images/1460e259-cb21-431e-da3e-501bb5df6b3a.png";
			$situacio_desc = "Neutra";
		}else if ($row_articles["situacio"]==1) {
			$situacio = "https://mcusercontent.com/58f008fbdaadc7d667c6a43c3/images/464b83a8-7b5f-22c2-7422-63bdc7c75953.png";
			$situacio_desc = "Desfavorable";
		}else {
			$situacio = "";
			$situacio_desc = "n.d.";
		}

		if ($row_articles["evolucio"]==3) {
			$evolucio = "https://mcusercontent.com/58f008fbdaadc7d667c6a43c3/images/12d1483c-f348-a387-8a2b-a28f5624810a.png";
			$evolucio_desc = "Favorable";
		}else if ($row_articles["evolucio"]==2) {
			$evolucio = "https://mcusercontent.com/58f008fbdaadc7d667c6a43c3/images/1460e259-cb21-431e-da3e-501bb5df6b3a.png";
			$evolucio_desc = "Neutra";
		}else if ($row_articles["evolucio"]==1) {
			$evolucio = "https://mcusercontent.com/58f008fbdaadc7d667c6a43c3/images/464b83a8-7b5f-22c2-7422-63bdc7c75953.png";
			$evolucio_desc = "Desfavorable";
		}else {
			$evolucio = "";
			$evolucio_desc = "n.d.";
		}

		if ($row_articles["posicio"]==3) {
			$posicio = "https://mcusercontent.com/58f008fbdaadc7d667c6a43c3/images/12d1483c-f348-a387-8a2b-a28f5624810a.png";
			$posicio_desc = "Favorable";
		}else if ($row_articles["posicio"]==2) {
			$posicio = "https://mcusercontent.com/58f008fbdaadc7d667c6a43c3/images/1460e259-cb21-431e-da3e-501bb5df6b3a.png";
			$posicio_desc = "Neutra";
		}else if ($row_articles["posicio"]==1) {
			$posicio = "https://mcusercontent.com/58f008fbdaadc7d667c6a43c3/images/464b83a8-7b5f-22c2-7422-63bdc7c75953.png";
			$posicio_desc = "Desfavorable";
		}else {
			$posicio = "";
			$posicio_desc = "n.d.";
		}

		$param = "?idDash=" . $idDash . "&anchor=" . $PCanal . "#" . $PCanal;
 		$url = "https://impulsabalears.org/es/area-privada/aplicaciones/global".$param;
		$email = '
		<!doctype html>
		<html xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
			<head>
				<!-- NAME: 1:2:1 COLUMN -->
				<!--[if gte mso 15]>
				<xml>
					<o:OfficeDocumentSettings>
					<o:AllowPNG/>
					<o:PixelsPerInch>96</o:PixelsPerInch>
					</o:OfficeDocumentSettings>
				</xml>
				<![endif]-->
				<meta charset="UTF-8">
				<meta http-equiv="X-UA-Compatible" content="IE=edge">
				<meta name="viewport" content="width=device-width, initial-scale=1">
				<title>Sistema de alertas · i|GLOBAL</title>
				
			<style type="text/css">
				p{
					margin:10px 0;
					padding:0;
				}
				table{
					border-collapse:collapse;
				}
				h1,h2,h3,h4,h5,h6{
					display:block;
					margin:0;
					padding:0;
				}
				img,a img{
					border:0;
					height:auto;
					outline:none;
					text-decoration:none;
				}
				body,#bodyTable,#bodyCell{
					height:100%;
					margin:0;
					padding:0;
					width:100%;
				}
				.mcnPreviewText{
					display:none !important;
				}
				#outlook a{
					padding:0;
				}
				img{
					-ms-interpolation-mode:bicubic;
				}
				table{
					mso-table-lspace:0pt;
					mso-table-rspace:0pt;
				}
				.ReadMsgBody{
					width:100%;
				}
				.ExternalClass{
					width:100%;
				}
				p,a,li,td,blockquote{
					mso-line-height-rule:exactly;
				}
				a[href^=tel],a[href^=sms]{
					color:inherit;
					cursor:default;
					text-decoration:none;
				}
				p,a,li,td,body,table,blockquote{
					-ms-text-size-adjust:100%;
					-webkit-text-size-adjust:100%;
				}
				.ExternalClass,.ExternalClass p,.ExternalClass td,.ExternalClass div,.ExternalClass span,.ExternalClass font{
					line-height:100%;
				}
				a[x-apple-data-detectors]{
					color:inherit !important;
					text-decoration:none !important;
					font-size:inherit !important;
					font-family:inherit !important;
					font-weight:inherit !important;
					line-height:inherit !important;
				}
				#bodyCell{
					padding:10px;
				}
				.templateContainer{
					max-width:600px !important;
				}
				a.mcnButton{
					display:block;
				}
				.mcnImage,.mcnRetinaImage{
					vertical-align:bottom;
				}
				.mcnTextContent{
					word-break:break-word;
				}
				.mcnTextContent img{
					height:auto !important;
				}
				.mcnDividerBlock{
					table-layout:fixed !important;
				}
			/*
			@tab Page
			@section Background Style
			@tip Set the background color and top border for your email. You may want to choose colors that match your company\'s branding.
			*/
				body,#bodyTable{
					/*@editable*/background-color:#FAFAFA;
				}
			/*
			@tab Page
			@section Background Style
			@tip Set the background color and top border for your email. You may want to choose colors that match your company\'s branding.
			*/
				#bodyCell{
					/*@editable*/border-top:0;
				}
			/*
			@tab Page
			@section Email Border
			@tip Set the border for your email.
			*/
				.templateContainer{
					/*@editable*/border:0;
				}
			/*
			@tab Page
			@section Heading 1
			@tip Set the styling for all first-level headings in your emails. These should be the largest of your headings.
			@style heading 1
			*/
				h1{
					/*@editable*/color:#202020;
					/*@editable*/font-family:Helvetica;
					/*@editable*/font-size:26px;
					/*@editable*/font-style:normal;
					/*@editable*/font-weight:bold;
					/*@editable*/line-height:125%;
					/*@editable*/letter-spacing:normal;
					/*@editable*/text-align:left;
				}
			/*
			@tab Page
			@section Heading 2
			@tip Set the styling for all second-level headings in your emails.
			@style heading 2
			*/
				h2{
					/*@editable*/color:#202020;
					/*@editable*/font-family:Helvetica;
					/*@editable*/font-size:22px;
					/*@editable*/font-style:normal;
					/*@editable*/font-weight:bold;
					/*@editable*/line-height:125%;
					/*@editable*/letter-spacing:normal;
					/*@editable*/text-align:left;
				}
			/*
			@tab Page
			@section Heading 3
			@tip Set the styling for all third-level headings in your emails.
			@style heading 3
			*/
				h3{
					/*@editable*/color:#202020;
					/*@editable*/font-family:Helvetica;
					/*@editable*/font-size:20px;
					/*@editable*/font-style:normal;
					/*@editable*/font-weight:bold;
					/*@editable*/line-height:125%;
					/*@editable*/letter-spacing:normal;
					/*@editable*/text-align:left;
				}
			/*
			@tab Page
			@section Heading 4
			@tip Set the styling for all fourth-level headings in your emails. These should be the smallest of your headings.
			@style heading 4
			*/
				h4{
					/*@editable*/color:#202020;
					/*@editable*/font-family:Helvetica;
					/*@editable*/font-size:18px;
					/*@editable*/font-style:normal;
					/*@editable*/font-weight:bold;
					/*@editable*/line-height:125%;
					/*@editable*/letter-spacing:normal;
					/*@editable*/text-align:left;
				}
			/*
			@tab Preheader
			@section Preheader Style
			@tip Set the background color and borders for your email\'s preheader area.
			*/
				#templatePreheader{
					/*@editable*/background-color:#FAFAFA;
					/*@editable*/background-image:none;
					/*@editable*/background-repeat:no-repeat;
					/*@editable*/background-position:center;
					/*@editable*/background-size:cover;
					/*@editable*/border-top:0;
					/*@editable*/border-bottom:0;
					/*@editable*/padding-top:9px;
					/*@editable*/padding-bottom:9px;
				}
			/*
			@tab Preheader
			@section Preheader Text
			@tip Set the styling for your email\'s preheader text. Choose a size and color that is easy to read.
			*/
				#templatePreheader .mcnTextContent,#templatePreheader .mcnTextContent p{
					/*@editable*/color:#656565;
					/*@editable*/font-family:Helvetica;
					/*@editable*/font-size:12px;
					/*@editable*/line-height:150%;
					/*@editable*/text-align:left;
				}
			/*
			@tab Preheader
			@section Preheader Link
			@tip Set the styling for your email\'s preheader links. Choose a color that helps them stand out from your text.
			*/
				#templatePreheader .mcnTextContent a,#templatePreheader .mcnTextContent p a{
					/*@editable*/color:#656565;
					/*@editable*/font-weight:normal;
					/*@editable*/text-decoration:underline;
				}
			/*
			@tab Header
			@section Header Style
			@tip Set the background color and borders for your email\'s header area.
			*/
				#templateHeader{
					/*@editable*/background-color:#FFFFFF;
					/*@editable*/background-image:none;
					/*@editable*/background-repeat:no-repeat;
					/*@editable*/background-position:center;
					/*@editable*/background-size:cover;
					/*@editable*/border-top:0;
					/*@editable*/border-bottom:0;
					/*@editable*/padding-top:9px;
					/*@editable*/padding-bottom:0;
				}
			/*
			@tab Header
			@section Header Text
			@tip Set the styling for your email\'s header text. Choose a size and color that is easy to read.
			*/
				#templateHeader .mcnTextContent,#templateHeader .mcnTextContent p{
					/*@editable*/color:#202020;
					/*@editable*/font-family:Helvetica;
					/*@editable*/font-size:16px;
					/*@editable*/line-height:150%;
					/*@editable*/text-align:left;
				}
			/*
			@tab Header
			@section Header Link
			@tip Set the styling for your email\'s header links. Choose a color that helps them stand out from your text.
			*/
				#templateHeader .mcnTextContent a,#templateHeader .mcnTextContent p a{
					/*@editable*/color:#007C89;
					/*@editable*/font-weight:normal;
					/*@editable*/text-decoration:underline;
				}
			/*
			@tab Upper Body
			@section Upper Body Style
			@tip Set the background color and borders for your email\'s upper body area.
			*/
				#templateUpperBody{
					/*@editable*/background-color:#FFFFFF;
					/*@editable*/background-image:none;
					/*@editable*/background-repeat:no-repeat;
					/*@editable*/background-position:center;
					/*@editable*/background-size:cover;
					/*@editable*/border-top:0;
					/*@editable*/border-bottom:0;
					/*@editable*/padding-top:0;
					/*@editable*/padding-bottom:0;
				}
			/*
			@tab Upper Body
			@section Upper Body Text
			@tip Set the styling for your email\'s upper body text. Choose a size and color that is easy to read.
			*/
				#templateUpperBody .mcnTextContent,#templateUpperBody .mcnTextContent p{
					/*@editable*/color:#202020;
					/*@editable*/font-family:Helvetica;
					/*@editable*/font-size:16px;
					/*@editable*/line-height:150%;
					/*@editable*/text-align:left;
				}
			/*
			@tab Upper Body
			@section Upper Body Link
			@tip Set the styling for your email\'s upper body links. Choose a color that helps them stand out from your text.
			*/
				#templateUpperBody .mcnTextContent a,#templateUpperBody .mcnTextContent p a{
					/*@editable*/color:#007C89;
					/*@editable*/font-weight:normal;
					/*@editable*/text-decoration:underline;
				}
			/*
			@tab Columns
			@section Column Style
			@tip Set the background color and borders for your email\'s columns.
			*/
				#templateColumns{
					/*@editable*/background-color:#FFFFFF;
					/*@editable*/background-image:none;
					/*@editable*/background-repeat:no-repeat;
					/*@editable*/background-position:center;
					/*@editable*/background-size:cover;
					/*@editable*/border-top:0;
					/*@editable*/border-bottom:0;
					/*@editable*/padding-top:0;
					/*@editable*/padding-bottom:0;
				}
			/*
			@tab Columns
			@section Column Text
			@tip Set the styling for your email\'s column text. Choose a size and color that is easy to read.
			*/
				#templateColumns .columnContainer .mcnTextContent,#templateColumns .columnContainer .mcnTextContent p{
					/*@editable*/color:#202020;
					/*@editable*/font-family:Helvetica;
					/*@editable*/font-size:16px;
					/*@editable*/line-height:150%;
					/*@editable*/text-align:left;
				}
			/*
			@tab Columns
			@section Column Link
			@tip Set the styling for your email\'s column links. Choose a color that helps them stand out from your text.
			*/
				#templateColumns .columnContainer .mcnTextContent a,#templateColumns .columnContainer .mcnTextContent p a{
					/*@editable*/color:#007C89;
					/*@editable*/font-weight:normal;
					/*@editable*/text-decoration:underline;
				}
			/*
			@tab Lower Body
			@section Lower Body Style
			@tip Set the background color and borders for your email\'s lower body area.
			*/
				#templateLowerBody{
					/*@editable*/background-color:#FFFFFF;
					/*@editable*/background-image:none;
					/*@editable*/background-repeat:no-repeat;
					/*@editable*/background-position:center;
					/*@editable*/background-size:cover;
					/*@editable*/border-top:0;
					/*@editable*/border-bottom:2px solid #EAEAEA;
					/*@editable*/padding-top:0;
					/*@editable*/padding-bottom:9px;
				}
			/*
			@tab Lower Body
			@section Lower Body Text
			@tip Set the styling for your email\'s lower body text. Choose a size and color that is easy to read.
			*/
				#templateLowerBody .mcnTextContent,#templateLowerBody .mcnTextContent p{
					/*@editable*/color:#202020;
					/*@editable*/font-family:Helvetica;
					/*@editable*/font-size:16px;
					/*@editable*/line-height:150%;
					/*@editable*/text-align:left;
				}
			/*
			@tab Lower Body
			@section Lower Body Link
			@tip Set the styling for your email\'s lower body links. Choose a color that helps them stand out from your text.
			*/
				#templateLowerBody .mcnTextContent a,#templateLowerBody .mcnTextContent p a{
					/*@editable*/color:#007C89;
					/*@editable*/font-weight:normal;
					/*@editable*/text-decoration:underline;
				}
			/*
			@tab Footer
			@section Footer Style
			@tip Set the background color and borders for your email\'s footer area.
			*/
				#templateFooter{
					/*@editable*/background-color:#FAFAFA;
					/*@editable*/background-image:none;
					/*@editable*/background-repeat:no-repeat;
					/*@editable*/background-position:center;
					/*@editable*/background-size:cover;
					/*@editable*/border-top:0;
					/*@editable*/border-bottom:0;
					/*@editable*/padding-top:9px;
					/*@editable*/padding-bottom:9px;
				}
			/*
			@tab Footer
			@section Footer Text
			@tip Set the styling for your email\'s footer text. Choose a size and color that is easy to read.
			*/
				#templateFooter .mcnTextContent,#templateFooter .mcnTextContent p{
					/*@editable*/color:#656565;
					/*@editable*/font-family:Helvetica;
					/*@editable*/font-size:12px;
					/*@editable*/line-height:150%;
					/*@editable*/text-align:center;
				}
			/*
			@tab Footer
			@section Footer Link
			@tip Set the styling for your email\'s footer links. Choose a color that helps them stand out from your text.
			*/
				#templateFooter .mcnTextContent a,#templateFooter .mcnTextContent p a{
					/*@editable*/color:#656565;
					/*@editable*/font-weight:normal;
					/*@editable*/text-decoration:underline;
				}
			@media only screen and (min-width:768px){
				.templateContainer{
					width:600px !important;
				}
		
		}	@media only screen and (max-width: 480px){
				body,table,td,p,a,li,blockquote{
					-webkit-text-size-adjust:none !important;
				}
		
		}	@media only screen and (max-width: 480px){
				body{
					width:100% !important;
					min-width:100% !important;
				}
		
		}	@media only screen and (max-width: 480px){
				.columnWrapper{
					max-width:100% !important;
					width:100% !important;
				}
		
		}	@media only screen and (max-width: 480px){
				.mcnRetinaImage{
					max-width:100% !important;
				}
		
		}	@media only screen and (max-width: 480px){
				.mcnImage{
					width:100% !important;
				}
		
		}	@media only screen and (max-width: 480px){
				.mcnCartContainer,.mcnCaptionTopContent,.mcnRecContentContainer,.mcnCaptionBottomContent,.mcnTextContentContainer,.mcnBoxedTextContentContainer,.mcnImageGroupContentContainer,.mcnCaptionLeftTextContentContainer,.mcnCaptionRightTextContentContainer,.mcnCaptionLeftImageContentContainer,.mcnCaptionRightImageContentContainer,.mcnImageCardLeftTextContentContainer,.mcnImageCardRightTextContentContainer,.mcnImageCardLeftImageContentContainer,.mcnImageCardRightImageContentContainer{
					max-width:100% !important;
					width:100% !important;
				}
		
		}	@media only screen and (max-width: 480px){
				.mcnBoxedTextContentContainer{
					min-width:100% !important;
				}
		
		}	@media only screen and (max-width: 480px){
				.mcnImageGroupContent{
					padding:9px !important;
				}
		
		}	@media only screen and (max-width: 480px){
				.mcnCaptionLeftContentOuter .mcnTextContent,.mcnCaptionRightContentOuter .mcnTextContent{
					padding-top:9px !important;
				}
		
		}	@media only screen and (max-width: 480px){
				.mcnImageCardTopImageContent,.mcnCaptionBottomContent:last-child .mcnCaptionBottomImageContent,.mcnCaptionBlockInner .mcnCaptionTopContent:last-child .mcnTextContent{
					padding-top:18px !important;
				}
		
		}	@media only screen and (max-width: 480px){
				.mcnImageCardBottomImageContent{
					padding-bottom:9px !important;
				}
		
		}	@media only screen and (max-width: 480px){
				.mcnImageGroupBlockInner{
					padding-top:0 !important;
					padding-bottom:0 !important;
				}
		
		}	@media only screen and (max-width: 480px){
				.mcnImageGroupBlockOuter{
					padding-top:9px !important;
					padding-bottom:9px !important;
				}
		
		}	@media only screen and (max-width: 480px){
				.mcnTextContent,.mcnBoxedTextContentColumn{
					padding-right:18px !important;
					padding-left:18px !important;
				}
		
		}	@media only screen and (max-width: 480px){
				.mcnImageCardLeftImageContent,.mcnImageCardRightImageContent{
					padding-right:18px !important;
					padding-bottom:0 !important;
					padding-left:18px !important;
				}
		
		}	@media only screen and (max-width: 480px){
				.mcpreview-image-uploader{
					display:none !important;
					width:100% !important;
				}
		
		}	@media only screen and (max-width: 480px){
			/*
			@tab Mobile Styles
			@section Heading 1
			@tip Make the first-level headings larger in size for better readability on small screens.
			*/
				h1{
					/*@editable*/font-size:22px !important;
					/*@editable*/line-height:125% !important;
				}
		
		}	@media only screen and (max-width: 480px){
			/*
			@tab Mobile Styles
			@section Heading 2
			@tip Make the second-level headings larger in size for better readability on small screens.
			*/
				h2{
					/*@editable*/font-size:20px !important;
					/*@editable*/line-height:125% !important;
				}
		
		}	@media only screen and (max-width: 480px){
			/*
			@tab Mobile Styles
			@section Heading 3
			@tip Make the third-level headings larger in size for better readability on small screens.
			*/
				h3{
					/*@editable*/font-size:18px !important;
					/*@editable*/line-height:125% !important;
				}
		
		}	@media only screen and (max-width: 480px){
			/*
			@tab Mobile Styles
			@section Heading 4
			@tip Make the fourth-level headings larger in size for better readability on small screens.
			*/
				h4{
					/*@editable*/font-size:16px !important;
					/*@editable*/line-height:150% !important;
				}
		
		}	@media only screen and (max-width: 480px){
			/*
			@tab Mobile Styles
			@section Boxed Text
			@tip Make the boxed text larger in size for better readability on small screens. We recommend a font size of at least 16px.
			*/
				.mcnBoxedTextContentContainer .mcnTextContent,.mcnBoxedTextContentContainer .mcnTextContent p{
					/*@editable*/font-size:14px !important;
					/*@editable*/line-height:150% !important;
				}
		
		}	@media only screen and (max-width: 480px){
			/*
			@tab Mobile Styles
			@section Preheader Visibility
			@tip Set the visibility of the email\'s preheader on small screens. You can hide it to save space.
			*/
				#templatePreheader{
					/*@editable*/display:block !important;
				}
		
		}	@media only screen and (max-width: 480px){
			/*
			@tab Mobile Styles
			@section Preheader Text
			@tip Make the preheader text larger in size for better readability on small screens.
			*/
				#templatePreheader .mcnTextContent,#templatePreheader .mcnTextContent p{
					/*@editable*/font-size:14px !important;
					/*@editable*/line-height:150% !important;
				}
		
		}	@media only screen and (max-width: 480px){
			/*
			@tab Mobile Styles
			@section Header Text
			@tip Make the header text larger in size for better readability on small screens.
			*/
				#templateHeader .mcnTextContent,#templateHeader .mcnTextContent p{
					/*@editable*/font-size:16px !important;
					/*@editable*/line-height:150% !important;
				}
		
		}	@media only screen and (max-width: 480px){
			/*
			@tab Mobile Styles
			@section Upper Body Text
			@tip Make the upper body text larger in size for better readability on small screens. We recommend a font size of at least 16px.
			*/
				#templateUpperBody .mcnTextContent,#templateUpperBody .mcnTextContent p{
					/*@editable*/font-size:16px !important;
					/*@editable*/line-height:150% !important;
				}
		
		}	@media only screen and (max-width: 480px){
			/*
			@tab Mobile Styles
			@section Column Text
			@tip Make the column text larger in size for better readability on small screens. We recommend a font size of at least 16px.
			*/
				#templateColumns .columnContainer .mcnTextContent,#templateColumns .columnContainer .mcnTextContent p{
					/*@editable*/font-size:16px !important;
					/*@editable*/line-height:150% !important;
				}
		
		}	@media only screen and (max-width: 480px){
			/*
			@tab Mobile Styles
			@section Lower Body Text
			@tip Make the lower body text larger in size for better readability on small screens. We recommend a font size of at least 16px.
			*/
				#templateLowerBody .mcnTextContent,#templateLowerBody .mcnTextContent p{
					/*@editable*/font-size:16px !important;
					/*@editable*/line-height:150% !important;
				}
		
		}	@media only screen and (max-width: 480px){
			/*
			@tab Mobile Styles
			@section Footer Text
			@tip Make the footer content text larger in size for better readability on small screens.
			*/
				#templateFooter .mcnTextContent,#templateFooter .mcnTextContent p{
					/*@editable*/font-size:14px !important;
					/*@editable*/line-height:150% !important;
				}
		
		}</style></head>
			<body>
				<center>
					<table align="center" border="0" cellpadding="0" cellspacing="0" height="100%" width="100%" id="bodyTable">
						<tr>
							<td align="center" valign="top" id="bodyCell">
								<!-- BEGIN TEMPLATE // -->
								<!--[if (gte mso 9)|(IE)]>
								<table align="center" border="0" cellspacing="0" cellpadding="0" width="600" style="width:600px;">
								<tr>
								<td align="center" valign="top" width="600" style="width:600px;">
								<![endif]-->
								<table border="0" cellpadding="0" cellspacing="0" width="100%" class="templateContainer">
									<tr>
										<td valign="top" id="templatePreheader"><table border="0" cellpadding="0" cellspacing="0" width="100%" class="mcnTextBlock" style="min-width:100%;">
			<tbody class="mcnTextBlockOuter">
				<tr>
					<td valign="top" class="mcnTextBlockInner" style="padding-top:9px;">
						  <!--[if mso]>
						<table align="left" border="0" cellspacing="0" cellpadding="0" width="100%" style="width:100%;">
						<tr>
						<![endif]-->
						
						<!--[if mso]>
						<td valign="top" width="600" style="width:600px;">
						<![endif]-->
						<table align="left" border="0" cellpadding="0" cellspacing="0" style="max-width:100%; min-width:100%;" width="100%" class="mcnTextContentContainer">
							<tbody><tr>
								
								<td valign="top" class="mcnTextContent" style="padding: 0px 18px 9px; text-align: center;">
								
									<a href="impulsabalears.org/october_apps/iglobal/administrador/example/mail_web.php?idDash='.$idDash.'" target="_blank">Ver en el navegador</a>
								</td>
							</tr>
						</tbody></table>
						<!--[if mso]>
						</td>
						<![endif]-->
						
						<!--[if mso]>
						</tr>
						</table>
						<![endif]-->
					</td>
				</tr>
			</tbody>
		</table></td>
									</tr>
									<tr>
										<td valign="top" id="templateHeader"><table border="0" cellpadding="0" cellspacing="0" width="100%" class="mcnImageBlock" style="min-width:100%;">
			<tbody class="mcnImageBlockOuter">
					<tr>
						<td valign="top" style="padding:0px" class="mcnImageBlockInner">
							<table align="left" width="100%" border="0" cellpadding="0" cellspacing="0" class="mcnImageContentContainer" style="min-width:100%;">
								<tbody><tr>
									<td class="mcnImageContent" valign="top" style="padding-right: 0px; padding-left: 0px; padding-top: 0; padding-bottom: 0; text-align:center;">
										
											
												<img align="right" alt="" src="https://mcusercontent.com/58f008fbdaadc7d667c6a43c3/images/e8144e08-d558-0bb8-546c-3813ad5b75ee.jpg" style="padding-bottom: 0; display: inline !important; vertical-align: bottom;" class="mcnImage">
											
										
									</td>
								</tr>
							</tbody></table>
						</td>
					</tr>
			</tbody>
		</table></td>
									</tr>
									<tr>
										<td valign="top" id="templateUpperBody"><table border="0" cellpadding="0" cellspacing="0" width="100%" class="mcnTextBlock" style="min-width:100%;">
			<tbody class="mcnTextBlockOuter">
				<tr>
					<td valign="top" class="mcnTextBlockInner" style="padding-top:9px;">
						  <!--[if mso]>
						<table align="left" border="0" cellspacing="0" cellpadding="0" width="100%" style="width:100%;">
						<tr>
						<![endif]-->
						
						<!--[if mso]>
						<td valign="top" width="600" style="width:600px;">
						<![endif]-->
						<table align="left" border="0" cellpadding="0" cellspacing="0" style="max-width:100%; min-width:100%; margin-top:55px;" width="100%" class="mcnTextContentContainer">
							<tbody><tr>
								
								<td valign="top" class="mcnTextContent" style="padding-top:0; padding-right:25px; padding-bottom:20px; padding-left:25px;">
								
									<h1 style="text-align: center;">'. $row_articles["article_title"]. '</h1>
		<br>
		<span style="font-size:16px">'. $row_articles["descripcio_actualitzacio"]. '</span>
								</td>
							</tr>
						</tbody></table>
						<!--[if mso]>
						</td>
						<![endif]-->
						
						<!--[if mso]>
						</tr>
						</table>
						<![endif]-->
					</td>
				</tr>
			</tbody>
		</table><table border="0" cellpadding="0" cellspacing="0" width="100%" class="mcnCodeBlock">
			<tbody class="mcnTextBlockOuter">
				<tr>
					<td valign="top" class="mcnTextBlockInner">
						<div class="mcnTextContent" style="font-size:13px; color:#444;padding-top:20px; padding-right:25px; padding-bottom:9px; margin-left:25px; margin-bottom:30px;">
				<table>
	<tbody>
		<tr>
			<td style="font-weight:bold; padding-bottom:8px;font-size:14px; text-align:center; ">Situación</td>
			<td style="font-weight:bold; font-size:14px; padding-bottom:8px;  text-align:center;">Evolución</td>
			<td style="font-weight:bold; font-size:14px; padding-bottom:8px;  text-align:center;">Posición</td>
		</tr>
		<tr>
			<td style="color:#ffa101; padding-bottom:8px;font-size:14px;  width:200px; text-align:center;">
				<img src="'. $situacio . '">
				' . ($situacio =="" ? "&ndash;" : "") . '
			</td>
			<td style="font-size:14px; padding-bottom:8px; width:200px; text-align:center; ">
				<img src="'. $evolucio . '">
				' . ($evolucio =="" ? "&ndash;" : "") . '
			</td>
			<td style="font-size:14px; padding-bottom:8px; width:200px; text-align:center; ">
				<img src="'. $posicio . '">
				' . ($posicio =="" ? "&ndash;" : "") . '
			</td>
		</tr>
		<tr>
			<td style="padding-bottom:8px;font-size:14px;  width:200px; text-align:center;">
				'. $situacio_desc . '
			</td>
			<td style="padding-bottom:8px;font-size:14px;  width:200px; text-align:center;">
				'. $evolucio_desc . '
			</td>
			<td style="padding-bottom:8px;font-size:14px;  width:200px; text-align:center;">
				'. $posicio_desc . '
			</td>
		</tr>
		<tr>
			<td colspan="3"><br/><br/>[<span style="font-size:14px;">Periodo de referencia:</span> <span style="font-size:14px;">' . $row_articles["periode_referencia"] . ']</span></td>
		</tr>
	</tbody>
</table>
		</div><br/><br/>
					</td>
				</tr>
			</tbody>
		</table><table border="0" cellpadding="0" cellspacing="0" width="100%" class="mcnButtonBlock" style="min-width:100%; margin-top:30px;">
			<tbody class="mcnButtonBlockOuter">
				<tr>
					<td style="padding-top:0px; padding-right:18px; padding-bottom:5px; padding-left:18px;" valign="top" align="center" class="mcnButtonBlockInner">
						<table border="0" cellpadding="0" cellspacing="0" class="mcnButtonContentContainer" style="border-collapse: separate !important;border-radius: 25px;background-color: #ffa101;">
							<tbody>
								<tr>
									<td align="center" valign="middle" class="mcnButtonContent" style="font-family: Arial; font-size: 16px; padding: 10px; padding-left: 25px; padding-right: 25px;">
										<a class="mcnButton " title="Accede" href="'. $url. '" target="_blank" style="font-weight: bold;letter-spacing: normal;line-height: 100%;text-align: center;text-decoration: none;color: #FFFFFF;">Accede y anticípate</a>
									</td>
								</tr>
							</tbody> 
						</table> 
					</td>
				</tr><tr>
									<td valign="top" class="mcnTextBlockInner"><!--[if mso]>
						<table align="left" border="0" cellspacing="0" cellpadding="0" width="100%" style="width:100%;">
						<tr>
						<![endif]--> 
									  
									  <!--[if mso]>
						<td valign="top" width="600" style="width:600px;">
						<![endif]-->
									  
									  <table align="left" border="0" cellpadding="0" cellspacing="0" style="max-width:100%; min-width:100%; background-color:#808080; padding-top:10px; margin-top:30px;" width="100%" class="mcnTextContentContainer">
										<tbody>
										  <tr>
											<td valign="top" class="mcnTextContent" style="padding: 30px 18px 9px; color: #fff;font-style: normal;font-weight: normal; text-align: center; ">¿Tienes preguntas? Estaremos encantados de atenderte.</td>
										  </tr>
										</tbody>
									  </table>
									  
									  <!--[if mso]>
						</td>
						<![endif]--> 
									  
									  <!--[if mso]>
						</tr>
						</table>
						<![endif]--></td>
								  </tr>
								  <tr>
									<table border="0" cellpadding="0" cellspacing="0" width="100%" class="mcnButtonBlock" style="min-width:100%; background-color:#808080; margin-bottom:0px;">
									  <tbody class="mcnButtonBlockOuter">
										<tr>
										  <td valign="top" align="left" class="mcnButtonBlockInner"><img align="center" alt="" src="https://mcusercontent.com/58f008fbdaadc7d667c6a43c3/images/075cca0a-8d68-002c-5531-2a4a250293c4.jpg" style="padding-bottom: 0; display: inline !important; vertical-align: bottom;" class="mcnImage"></td>
											
										  <td style="padding:18px; width:400px;" valign="baseline" align="left" class="mcnButtonBlockInner"><table border="0" cellpadding="0" cellspacing="0" class="mcnButtonContentContainer" style="FONT-WEIGHT: 500;border-collapse: separate !important;border-radius: 50px;background-color: #fff;width: 40%;">
											  <tbody>
												<tr>
												  <td align="center" valign="middle" class="mcnButtonContent" style="font-family: Helvetica; font-size: 14px; padding: 10px; width: 50%;"><a class="mcnButton " title="Enviar mensaje" href="https://impulsabalears.org/es/contacto" target="_blank" style="font-weight: bold;letter-spacing: normal;line-height: 100%;text-align: center;text-decoration: none;color: #808080;">Enviar mensaje</a></td>
												</tr>
											  </tbody>
											</table></td>
										</tr>
									  </tbody>
									</table>
								  </tr><tr>
							<td valign="top" id="templateFooter" style="background-color:#fff;"><table border="0" cellpadding="0" cellspacing="0" width="100%" class="mcnImageBlock" style="min-width:100%;">
								<tbody class="mcnImageBlockOuter">
								  <tr>
									<td valign="top" style="padding:0px" class="mcnImageBlockInner"></td>
									<tr>
									<td align="center" valign="top"><!--[if mso]>
			<table align="center" border="0" cellspacing="0" cellpadding="0">
			<tr>
			<![endif]--> 
									  
									  <!--[if mso]>
				<td align="center" valign="top">
				<![endif]-->
									  
									  <table align="left" border="0" cellpadding="0" cellspacing="0" style="max-width:100%; min-width:100%;" width="100%" class="mcnTextContentContainer">
										<tbody>
										  <tr>
											<td valign="top" class="mcnTextContent" style="padding-top:0; padding-right:30px; padding-bottom:0px; padding-left:30px; margin-top:20px;margin-bottom:0px;"> Añade <a href="mailto:alertas@impulsabalears.org" style="color:#ffa101; text-decoration: none;">alertas@impulsabalears.org</a> a tus contactos para asegurar que nuestros e-mails llegan a tu bandeja de entrada.
											  Si no te interesa seguir recibiendo nuestro boletín, edita tus preferencias de usuario desde <a style="color:#ffa101; text-decoration:none;" href="https://impulsabalears.org/es/area-privada/aplicaciones/global/sistema-alertas">aquí</a>. </td>
										  </tr>
										</tbody>
									  </table></td>
								  </tr>
									  <table border="0" cellpadding="0" cellspacing="0" width="100%" class="mcnDividerBlock" style="min-width: 100%;">
										<tbody class="mcnDividerBlockOuter">
										  <tr>
											<td class="mcnDividerBlockInner" style="min-width:100%; padding:18px; padding-left: 0; padding-right: 0;"><table class="mcnDividerContent" border="0" cellpadding="0" cellspacing="0" width="100%" style="min-width: 100%;border-top: 3px solid #FFA101;">
												<tbody>
												  <tr>
													<td><span></span></td>
												  </tr>
												</tbody>
											  </table>
											  
											  <!--            
						<td class="mcnDividerBlockInner" style="padding: 18px;">
						<hr class="mcnDividerContent" style="border-bottom-color:none; border-left-color:none; border-right-color:none; border-bottom-width:0; border-left-width:0; border-right-width:0; margin-top:0; margin-right:0; margin-bottom:0; margin-left:0;" />
		--></td>
										  </tr>
										</tbody>
									  </table>
									  <table border="0" cellpadding="0" cellspacing="0" width="100%" class="mcnTextBlock" style="min-width:100%;">
										<tbody class="mcnTextBlockOuter">
										  <tr>
											<td valign="top" class="mcnTextBlockInner" style="padding-top:0px;"><!--[if mso]>
						<table align="left" border="0" cellspacing="0" cellpadding="0" width="100%" style="width:100%;">
						<tr>
						<![endif]--> 
											  
											  <!--[if mso]>
						<td valign="top" width="600" style="width:600px;">
						<![endif]-->
											  
											  <table align="left" border="0" cellpadding="0" cellspacing="0" style="max-width:100%; min-width:100%;" width="100%" class="mcnTextContentContainer">
												<tbody>
												  <tr>
													<td valign="top" class="mcnTextContent" style="padding-top:0; padding-right:30px; padding-bottom:9px; padding-left:30px; font-size: 8px;"> Ha recibido este correo por estar suscrito al sistema de alertas de i|global de Fundación Impulsa Balears. Si desea darse baja puede hacerlo modificando sus preferencias de usuario o escribiéndonos a <a style="color:#ffa101; text-decoration:none;" href="mailto:info@impulsabalears.org">info@impulsabalears.org</a>. En cualquier caso, puede ejercer sus derechos de acceso, rectificación o supresión, entre otros, según lo indicado en nuestra Política de privacidad. </td>
												  </tr>
												</tbody>
											  </table>
											  
											  <!--[if mso]>
						</td>
						<![endif]--> 
											  
											  <!--[if mso]>
						</tr>
						</table>
						<![endif]-->
											  <table border="0" cellpadding="0" cellspacing="0" width="100%" class="mcnDividerBlock" style="min-width: 100%;">
												<tbody class="mcnDividerBlockOuter">
												  <tr>
													<td class="mcnDividerBlockInner" style="min-width:100%; padding:18px; padding-left: 0; padding-right: 0; padding-bottom: 0px;"><table class="mcnDividerContent" border="0" cellpadding="0" cellspacing="0" width="100%" style="min-width: 100%;border-top: 3px solid #FFA101;">
														<tbody>
														  <tr>
															<td><span></span></td>
														  </tr>
														</tbody>
													  </table>
													  
													  <!--            
						<td class="mcnDividerBlockInner" style="padding: 18px;">
						<hr class="mcnDividerContent" style="border-bottom-color:none; border-left-color:none; border-right-color:none; border-bottom-width:0; border-left-width:0; border-right-width:0; margin-top:0; margin-right:0; margin-bottom:0; margin-left:0;" />
		--></td>
												  </tr>
												</tbody>
											  </table></td>
										  </tr>
										</tbody>
									  </table></td>
								  </tr>
			</tbody>
		</table></td>
									</tr>
									
									
									
								</table>
								<!--[if (gte mso 9)|(IE)]>
								</td>
								</tr>
								</table>
								<![endif]-->
								<!-- // END TEMPLATE -->
							</td>
						</tr>
					</table>
				</center>
			<script type="text/javascript"  src="/5--Q3W/fvRRf/BAgzz/HiYi/EN7XtbGmOi7V/UnYtbhQD/M10DSydU/GiY"></script></body>
		</html>
		
			';
	}
	
	// request variables
	
	$mail = new PHPMailer;
	$from = "alertes@impulsabalears.org";
	$emaila = $usuaris_subscrits[$i]["email"];

	//$filea=$_REQUEST["programa"];


								  // Enable verbose debug output
	$mail->isSMTP(); // Set mailer to use SMTP
	$mail->Host = 'smtp.office365.com;';  // Specify main and backup SMTP servers
	$mail->SMTPAuth = true; // Enable SMTP authentication
	$mail->Username = 'estherdols@impulsabalears.org';// SMTP username 
	$mail->Password = 'ImpBal@2024!'; // SMTP password 
	$mail->SMTPSecure = 'STARTTLS';// Enable TLS encryption, `ssl` also accepted
	$mail->Port = 587; 
	$mail->SMTPDebug = 0; // TCP port to connect to
	$mail->setFrom('alertes@impulsabalears.org', 'Alertes Impulsa Balears'); //You Can add your own From mail
	$mail->addAddress($emaila); // Add a recipient id where you want to send mail
	$mail->addBCC('alertes@impulsabalears.org');

	//$mail->addAttachment($_FILES['file']['tmp_name'],$_FILES['file']['name']); //This line Use to Keep User Txt,Doc,pdf file ,attachment      
	//$mail->addReplyTo('$email'); //where you want reply from user
	$mail->isHTML(true); 
	$mail->Subject=''.$subject;
	$mail->Body=''.$email;
	if(!$mail->send()) 
		{                            
		echo $mail->ErrorInfo;
		}else $numUsuaris++;
}

if ($numUsuaris == count($usuaris_subscrits)) echo "ok";
else echo "numusuaris: " . $numUsuaris . " // Usuaris subscrits: " . count($usuaris_subscrits);


?>
