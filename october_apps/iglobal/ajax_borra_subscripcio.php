<!doctype html>
<html>
   <head>
      <meta charset="utf-8">
      <title>Baja Sistema de alertas i|global</title>
      <meta name="viewport" content="width=device-width, initial-scale=1.0" />
      <link rel="stylesheet" type="text/css" href="//fonts.googleapis.com/css?family=Raleway" />
   </head>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/5.0.0/normalize.min.css">
   <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Raleway" />
   <link rel='stylesheet prefetch' href='http://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.6.3/css/font-awesome.min.css'>
   <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
   <script src="http://code.jquery.com/ui/1.11.0/jquery-ui.js"></script>
   <link rel="stylesheet" href="http://ajax.googleapis.com/ajax/libs/jqueryui/1.8.16/themes/base/jquery-ui.css">
   <style type="text/css">
      body {
      font-family:"Raleway";
		  color:#444;
		  width: 1140px;
		  font-size: 16px;
      }
	    
	   .modal {
		  opacity: 0;
		  visibility: hidden;
		  position: fixed;
		  top: 0;
		  right: 0;
		  bottom: 0;
		  left: 0;
		  text-align: left;
		  background: rgba(0,0,0, .4);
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
		  width: 400px;
		  margin: auto;
		  overflow: auto;
		  background: #fff;
		  border-radius: 5px;
		  padding: 1em 2em;
		  height: 120px;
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
   </style>
	<script type="text/javascript">
	</script>
	<body>
		  <label for="condicions_text" id="obri_popup"></label>
		 <label for="condicions_text2" id="obri_popup_es"></label>
		<input class="modal-state" id="condicions_text" type="checkbox" />
	   <div class="modal" style="z-index:1000">
		  <label class="modal__bg" for="condicions_text" style="border:0px;"></label>
		  <div class="modal__inner">
			<label class="modal__close" for="condicions_text" style="border:0" id="modal_close" onClick="top.location.href='http://www.impulsabalears.org/index.php/ca/';"></label>
			<h3 style="color:#ffa101; font-weight: 300;">IMPULSA BALEARS</h3>
		
			<p>La teva subscripció s'ha eliminat correctament. </p>
		  </div>
		</div>
		
		<input class="modal-state" id="condicions_text2" type="checkbox" />
	   <div class="modal" style="z-index:1000">
		  <label class="modal__bg" for="condicions_text2" style="border:0px;"></label>
		  <div class="modal__inner">
			<label class="modal__close" for="condicions_text2" style="border:0" id="modal_close" onClick="top.location.href='http://www.impulsabalears.org';"></label>
			<h3 style="color:#ffa101; font-weight: 300;">IMPULSA BALEARS</h3>
		
			<p>Tu suscripción se ha eliminado correctamente. </p>
		  </div>
		</div>
	</body>
</html>
<?php 
require("config.php");

$userID = $_GET['userID'];				
$idioma = $_GET['idioma'];

$sql = $mysqli->query("DELETE FROM monitor_subscripcions WHERE userID=".$userID);

if ($sql) {
	if ($idioma==1)	echo "<script language='javascript'>document.getElementById(\"obri_popup\").click();</script>";   
	else echo "<script language='javascript'>document.getElementById(\"obri_popup_es\").click();</script>";   
}
?>