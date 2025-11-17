<?php 
require("../../config_impulsa/config_recursos.php");

$usuari = $_GET['userid'];


$mysqli->query("SET NAMES utf8"); 

/*idioma subscripcio*/
$sql_idioma = $mysqli->query("select idioma from monitor_subscripcions where userID=".$usuari." limit 1");
if (mysqli_num_rows($sql_idioma)>0) {
	$idioma1 = mysqli_fetch_assoc($sql_idioma);
	$idioma = $idioma1["idioma"];	
}else {
	$idioma = 2;
}

$sql = $mysqli->query("select articles.id, articles.article_title, articles.category_id, articles.grup, monitor_subscripcions.userID 
					from articles 
					left join monitor_subscripcions on articles.id = monitor_subscripcions.fc 
						and monitor_subscripcions.userID = ".$usuari." 
					where articles.category_id = 1 and articles.idioma = 2 and articles.activat = 1 
					order by articles.grup, articles.ordre_element");
//$result = mysqli_fetch_array($sql);
	
$index1=0;$index2=0;$index3 = 0;
$array1_grup1 = array(); $array1_grup2 = array(); $array1_grup3 = array();
while($row = mysqli_fetch_assoc($sql)){ // bucle per emmagatzemar les dades en una matriu associativa.
	 switch ($row["grup"]) {
		 case "1":
			 $array1_grup1[$index1] = $row;
			 $index1++;
			 break;
		 case "2":
			 $array1_grup2[$index2] = $row;
			 $index2++;
			 break;
		 case "3":
			 $array1_grup3[$index3] = $row;
			 $index3++;
			 break;
	 }
}

$sql2 = $mysqli->query("select articles.id, articles.article_title, articles.category_id, articles.grup, monitor_subscripcions.userID 
					from articles 
					left join monitor_subscripcions on articles.id = monitor_subscripcions.fc 
						and monitor_subscripcions.userID = ".$usuari." 
					where articles.category_id = 2 and articles.idioma = 2 and articles.activat = 1 
					order by articles.grup, articles.ordre_element");
//$result = mysqli_fetch_array($sql);
	
$index4=0;$index5=0;$index6 = 0;
$array2_grup1 = array(); $array2_grup2 = array(); $array2_grup3 = array();
while($row = mysqli_fetch_assoc($sql2)){ // bucle per emmagatzemar les dades en una matriu associativa.
	 switch ($row["grup"]) {
		 case "4":
			 $array2_grup1[$index4] = $row;
			 $index4++;
			 break;
		 case "5":
			 $array2_grup2[$index5] = $row;
			 $index5++;
			 break;
		 case "6":
			 $array2_grup3[$index6] = $row;
			 $index6++;
			 break;
	 }
}

$sql3 = $mysqli->query("select articles.id, articles.article_title, articles.category_id, articles.grup, monitor_subscripcions.userID 
					from articles 
					left join monitor_subscripcions on articles.id = monitor_subscripcions.fc 
						and monitor_subscripcions.userID = ".$usuari." 
					where articles.category_id = 3 and articles.idioma = 2 and articles.activat = 1 
					order by articles.grup, articles.ordre_element");
//$result = mysqli_fetch_array($sql);
	
$index7 = 0;$index8 = 0;$index9 = 0;$index10 = 0;
$array3_grup1 = array(); $array3_grup2 = array(); $array3_grup3 = array(); $array3_grup4 = array();
while($row = mysqli_fetch_assoc($sql3)){ // bucle per emmagatzemar les dades en una matriu associativa.
	 switch ($row["grup"]) {
		 case "7":
			 $array3_grup1[$index7] = $row;
			 $index7++;
			 break;
		 case "8":
			 $array3_grup2[$index8] = $row;
			 $index8++;
			 break;
		 case "9":
			 $array3_grup3[$index9] = $row;
			 $index9++;
			 break;
		 case "10":
			 $array3_grup4[$index10] = $row;
			 $index10++;
			 break;
	 }
}

$sql4 = $mysqli->query("select articles.id, articles.article_title, articles.category_id, articles.grup, monitor_subscripcions.userID 
					from articles 
					left join monitor_subscripcions on articles.id = monitor_subscripcions.fc 
						and monitor_subscripcions.userID = ".$usuari." 
					where articles.category_id = 4 and articles.idioma = 2 and articles.activat = 1 
					order by articles.grup, articles.ordre_element");
//$result = mysqli_fetch_array($sql);
	
$index11 = 0;$index12 = 0;$index13 = 0;$index14 = 0;$index15 = 0;
$array4_grup1 = array(); $array4_grup2 = array(); $array4_grup3 = array(); $array4_grup4 = array(); $array4_grup5 = array();
while($row = mysqli_fetch_assoc($sql4)){ // bucle per emmagatzemar les dades en una matriu associativa.
	 switch ($row["grup"]) {
		 case "11":
			 $array4_grup1[$index11] = $row;
			 $index11++;
			 break;
		 case "12":
			 $array4_grup2[$index12] = $row;
			 $index12++;
			 break;
		 case "13":
			 $array4_grup3[$index13] = $row;
			 $index13++;
			 break;
		 case "14":
			 $array4_grup4[$index14] = $row;
			 $index14++;
			 break;
		 case "15":
			 $array4_grup5[$index15] = $row;
			 $index15++;
			 break;
	 }
}

?>
<!doctype html>
<html>
   <head>
      <meta charset="utf-8">
      <title>Suscríbete a i|global</title>
      <meta name="viewport" content="width=device-width, initial-scale=1.0" />
   </head>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/5.0.0/normalize.min.css">
   <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" />
   <link rel='stylesheet prefetch' href='http://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.6.3/css/font-awesome.min.css'>
   <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
   <script src="http://code.jquery.com/ui/1.11.0/jquery-ui.js"></script>
   <link rel="stylesheet" href="http://ajax.googleapis.com/ajax/libs/jqueryui/1.8.16/themes/base/jquery-ui.css">
   <style type="text/css">
      body {
		font-family: Inter,Arial,sans-serif;
		  color:#444;
		  width: 1100px;
		  font-size: 16px;
      }
	   .titular{
		   background-color: #fff;
		   padding: 10px;
		   color: #ffa101;
		   font-weight:bold;
		   text-align: left;
		   widows: 1100px;
		   border-top: 1px solid #444;
		   border-bottom: 1px solid #444;
	   }
	   .grup{
		   border: none;
		   padding: 10px;
		   margin-left: 30px;
		   color: #ffa101;
		   text-align: left;
		   widows: 1100px;
		   border-bottom: 1px solid #444;
	   }
	   .factor{
		   padding: 10px;
		   margin-left: 30px;
		   border-bottom: 1px solid #444;
	   }
	   
	   /* The container */
		.container {
			float: right;
			margin-right: 20px;
			display: block;
			position: relative;
			padding-left: 35px;
			margin-bottom: 12px;
			cursor: pointer;
			-webkit-user-select: none;
			-moz-user-select: none;
			-ms-user-select: none;
			user-select: none;
		}

		/* Hide the browser's default checkbox */
		.container input {
			position: absolute;
			opacity: 0;
			cursor: pointer;
		}

		/* Create a custom checkbox */
		.checkmark {
			position: absolute;
			top: 0;
			left: 0;
			height: 20px;
			width: 20px;
			background-color: #eee;
			border-radius: 25px;
		}

		/* On mouse-over, add a grey background color */
		.container:hover input ~ .checkmark {
			background-color: #ccc;
		}

		/* When the checkbox is checked, add a blue background */
		.container input:checked ~ .checkmark {
			background-color: #ffa101;
		}

		/* Create the checkmark/indicator (hidden when not checked) */
		.checkmark:after {
			content: "";
			position: absolute;
			display: none;
		}

		/* Show the checkmark when checked */
		.container input:checked ~ .checkmark:after {
			display: block;
		}

		/* Style the checkmark/indicator */
		.container .checkmark:after {
			left: 6.5px;
			top: 3px;
			width: 5px;
			height: 8px;
			border: solid #fff;
			border-width: 0px 2px 2px 0;
			-webkit-transform: rotate(45deg);
			-ms-transform: rotate(45deg);
			transform: rotate(45deg);
		}
	   
	   .subgrup{
		   margin-left: 20px;
		   vertical-align: middle;
	   }
	   .btn {
			display: inline-block;
			vertical-align: top;
			font-family: Inter,Arial,sans-serif;
			font-size: 14px;
			font-weight: 300;
			line-height: 1;
			text-align: center;
			text-decoration: none;
			color: #fff;
			margin: 0;
			border: none;
			box-shadow: none;
			cursor: pointer;
			background: #ffa101;
			padding: 9px 20px;
			text-transform: uppercase;
		}
	   .cancela {
		   display: inline-block;
			vertical-align: top;
			font-family: Inter,Arial,sans-serif;
			font-size: 14px;
			font-weight: 300;
			line-height: 1;
			text-align: center;
			text-decoration: none;
			color: #fff;
			margin: 0;
			border: none;
			box-shadow: none;
			cursor: pointer;
			background: #444;
			padding: 9px 20px;
			text-transform: uppercase;
		    margin-right: 30px;
	   }
	   .nivell{
		    width: 100%;
   			text-align: right;
    		font-size: 13px;
    		color: #ffa101;
		    margin-right: 15px;
			text-transform:uppercase;
	   }
	   
	   .triangle {
			 width: 0; 
			 height: 0; 
			 border-left: 10px solid #fff;
			 border-top: 5px solid transparent;
			 border-bottom: 5px solid transparent; 
		     	-webkit-transform: rotate(90deg);
		}
	   
	   .condicions{
		   margin-right: 15px; 
		   text-align: right;
		   font-size: 14px;
		   margin-top: 40px;
	   }
	   
	   .deshabilitat{
		   background-color:#FFA101;
		   opacity: 0.5;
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

		.radio-item {
			display: inline-block;
			position: relative;
			padding: 0 6px;
			margin: 10px 0 0;
			}

			.radio-item input[type='radio'] {
			display: none;
			}

			.radio-item label {
			color: #666;
			font-weight: normal;
			}

			.radio-item label:before {
			content: " ";
			display: inline-block;
			position: relative;
			top: 2px;
			margin: 0 5px 0 0;
			width: 10px;
			height: 10px;
			border-radius: 11px;
			border: 2px solid #ffa101;
			background-color: transparent;
			}

			.radio-item input[type=radio]:checked + label:after {
			border-radius: 11px;
			width: 6px;
			height: 6px;
			position: absolute;
			top: 6px;
			left: 10px;
			content: " ";
			display: block;
			background: #ffa101;
			}
   </style>
	<script type="text/javascript">
		function visibilitat(id) {
			switch(id) {
				case "canal_1":
					document.getElementById("canal_1").style.display="block";
					document.getElementById("canal_2").style.display="none";
					document.getElementById("canal_3").style.display="none";
					document.getElementById("canal_4").style.display="none";
					$("#titular1_span").text('-');
					$("#titular2_span").text('+');
					$("#titular3_span").text('+');
					$("#titular4_span").text('+');
					break;
				case "canal_2":
					document.getElementById("canal_1").style.display="none";
					document.getElementById("canal_2").style.display="block";
					document.getElementById("canal_3").style.display="none";
					document.getElementById("canal_4").style.display="none";
					$("#titular2").css("border-top", "none");
					$("#titular4").css("border-top", "none");
					$("#titular1_span").text('+');
					$("#titular2_span").text('-');
					$("#titular3_span").text('+');
					$("#titular4_span").text('+');
					break;
				case "canal_3":
					document.getElementById("canal_1").style.display="none";
					document.getElementById("canal_2").style.display="none";
					document.getElementById("canal_3").style.display="block";
					document.getElementById("canal_4").style.display="none";
					$("#titular2").css("border-top", "none");
					$("#titular1_span").text('+');
					$("#titular2_span").text('+');
					$("#titular3_span").text('-');
					$("#titular4_span").text('+');
					break;
				case "canal_4":
					document.getElementById("canal_1").style.display="none";
					document.getElementById("canal_2").style.display="none";
					document.getElementById("canal_3").style.display="none";
					document.getElementById("canal_4").style.display="block";
					$("#titular4").css("border-top", "none");
					$("#titular1_span").text('+');
					$("#titular2_span").text('+');
					$("#titular3_span").text('+');
					$("#titular4_span").text('-');
					break;
			}
		}
		function validacio_formulari() {
			var fc = "";
			var checks = document.getElementsByClassName("check");
			for (var i = 0; i< checks.length; i++) {
				if (checks[i].checked) fc+= checks[i].id.split("_")[1] + ",";
			}
			var usuari = <?php echo $usuari; ?>;
			var fc_def= fc.slice(0,fc.length-1);
			var idioma = $("input:radio[name='idioma']:checked").val();
			//alert(idioma);
			
			$.ajax({
			type: "POST",
			url: "ajax_subscripcio.php",
			data: "userid="+ usuari + "&fc="+fc_def+"&idioma="+idioma,
			success: function(result) {
			//	alert(result);
			  $("#obri_popup").click();
				
				//document.location="resultats.php?id="+result;
				//parent.document.location.href='http://impulsabalears.org/index.php/recursos/i-aplicaciones/i-rating/posicionador-de-rentabilidad/resultados/index.php?id_form='+result+'&visible=r'
			}
		});
		}
		
		function baja() {
			var usuari = <?php echo $usuari; ?>;
			if (confirm("¿Está seguro que quiere darse de baja del sistema de alertas de i|global?")) {
				$.ajax({
				type: "POST",
				url: "ajax_borra_subscripcio.php",
				data: "userid="+ usuari,
				success: function(result) {
						//alert(result);
						alert('Se ha dado de baja correctamente.'); 
						document.location.reload();
						//document.location="resultats.php?id="+result;
						//parent.document.location.href='http://impulsabalears.org/index.php/recursos/i-aplicaciones/i-rating/posicionador-de-rentabilidad/resultados/index.php?id_form='+result+'&visible=r'
					}
				});
			}
		}
		
		function canvia_boto() {
			var check = $("#condicions");
			<?php if ($usuari<>0) { ?>
				if (check.is(':checked')) {
					$('#enviar').removeClass("deshabilitat");	
					$('#enviar').attr('disabled', false);
				} else{
					$('#enviar').removeClass("deshabilitat").addClass("deshabilitat"); 
					$('#enviar').attr('disabled', true);
				}  
			<?php } ?>
		}
		
		$('#modal_popup').on('c', function () {
			alert("tancat");
		});
	</script>
   </head>
   <body>
	  <p class="nivell">Nivel de vigilancia · Resultados de competitividad global&nbsp;&nbsp;</p>
	  <div class="titular" onClick="visibilitat('canal_1');" id="titular1">Canal · Crecimiento y riqueza <span id="titular1_span">-</span></div>
	  <div id="canal_1">
		  <div class="grup" style="margin-top:10px;">Ciclo económico</div>
		  <?php 			  
			for ($i = 0; $i < count($array1_grup1); $i++) {
				echo "<div class='factor'><span class='subgrup'>" . $array1_grup1[$i]["article_title"] . "</span><label class='container'><input class='check'  type='checkbox' id='check_".$array1_grup1[$i]["id"]."' ".($array1_grup1[$i]["userID"]!=null ? "checked" : "")."/><span class='checkmark'></span></div>";
			} 
		  ?>
		  <div class="grup" style="border-top:none;">Eficiencia</div>
		  <?php 			  
			for ($i = 0; $i < count($array1_grup2); $i++) {
				echo "<div class='factor'><span class='subgrup'>" . $array1_grup2[$i]["article_title"] . "</span><label class='container'><input class='check' type='checkbox' id='check_".$array1_grup2[$i]["id"]."' ".($array1_grup2[$i]["userID"]!=null ? "checked" : "")."/><span class='checkmark'></span></div>";
			}  
		  ?>  
		  <div class="grup" style="border-top:none;">Flujo de renta</div>
		  <?php 			  
			for ($i = 0; $i < count($array1_grup3); $i++) {
				echo "<div class='factor' ".($i == count($array1_grup3)-1 ? "style='border-bottom:none;'": '"')."><span class='subgrup'>" . $array1_grup3[$i]["article_title"] . "</span><label class='container'><input class='check' type='checkbox' id='check_".$array1_grup3[$i]["id"]."' ".($array1_grup3[$i]["userID"]!=null ? "checked" : "")."/><span class='checkmark'></span></div>";
			}   
		  ?>  
	  </div>
	  <div class="titular" onClick="visibilitat('canal_2');" id="titular2">Canal · Presencia exterior <span id="titular2_span">+</span></div>
	  <div id="canal_2" style="margin-bottom:20px; display:none;">
		  <div class="grup" style="margin-top:10px;">Posición competitiva</div>
		  <?php 			  
			for ($i = 0; $i < count($array2_grup1); $i++) {
				echo "<div class='factor'><span class='subgrup'>" . $array2_grup1[$i]["article_title"] . "</span><label class='container'><input class='check' type='checkbox' id='check_".$array2_grup1[$i]["id"]."' ".($array2_grup1[$i]["userID"]!=null ? "checked" : "")."/><span class='checkmark'></span></div>";
			} 
		  ?>
		  <div class="grup" style="border-top:none;">Posición exportadora</div>
		  <?php 			  
			for ($i = 0; $i < count($array2_grup2); $i++) {
				echo "<div class='factor'><span class='subgrup'>" . $array2_grup2[$i]["article_title"] . "</span><label class='container'><input class='check' type='checkbox' id='check_".$array2_grup2[$i]["id"]."' ".($array2_grup2[$i]["userID"]!=null ? "checked" : "")."/><span class='checkmark'></span></div>";
			}  
		  ?>  
		  <div class="grup" style="border-top:none;">Posición inversora</div>
		  <?php 			  
			for ($i = 0; $i < count($array2_grup3); $i++) {
				echo "<div class='factor'><span class='subgrup'>" . $array2_grup3[$i]["article_title"] . "</span><label class='container'><input class='check' type='checkbox' id='check_".$array2_grup3[$i]["id"]."' ".($array2_grup3[$i]["userID"]!=null ? "checked" : "")."/><span class='checkmark'></span></div>";
			}   
		  ?>  
	  </div>
	   <br/><br/>
	  <!--<div style="border-top:1px dashed #ffa101; width: 40%; float: right;"></div><br/>-->
	  <p class="nivell" style="margin-top:-5px;">Nivel de vigilancia · Impulsores de competitividad global&nbsp;&nbsp;</p>
	  <div class="titular" onClick="visibilitat('canal_3');" id="titular3">Canal · Tejido productivo <span id="titular3_span">+</span></div>
	  <div id="canal_3" style="margin-bottom:20px; display:none;">
		  <div class="grup" style="margin-top:10px;">Masa crítica y capacidad de resilencia</div>
		  <?php 			  
			for ($i = 0; $i < count($array3_grup1); $i++) {
				echo "<div class='factor'><span class='subgrup'>" . $array3_grup1[$i]["article_title"] . "</span><label class='container'><input class='check' type='checkbox' id='check_".$array3_grup1[$i]["id"]."' ".($array3_grup1[$i]["userID"]!=null ? "checked" : "")."/><span class='checkmark'></span></div>";
			} 
		  ?>
		  <div class="grup" style="border-top:none;">Estructura y ciclo de vida</div>
		  <?php 			  
			for ($i = 0; $i < count($array3_grup2); $i++) {
				echo "<div class='factor'><span class='subgrup'>" . $array3_grup2[$i]["article_title"] . "</span><label class='container'><input class='check' type='checkbox' id='check_".$array3_grup2[$i]["id"]."' ".($array3_grup2[$i]["userID"]!=null ? "checked" : "")."/><span class='checkmark'></span></div>";
			}  
		  ?>  
		  <div class="grup" style="border-top:none;">Fundamentos productivos</div>
		  <?php 			  
			for ($i = 0; $i < count($array3_grup3); $i++) {
				echo "<div class='factor'><span class='subgrup'>" . $array3_grup3[$i]["article_title"] . "</span><label class='container'><input class='check' type='checkbox' id='check_".$array3_grup3[$i]["id"]."' ".($array3_grup3[$i]["userID"]!=null ? "checked" : "")."/><span class='checkmark'></span></div>";
			}   
		  ?>    
		  <div class="grup" style="border-top:none;">Estrategia empresarial</div>
		  <?php 			  
			for ($i = 0; $i < count($array3_grup4); $i++) {
				echo "<div class='factor'><span class='subgrup'>" . $array3_grup4[$i]["article_title"] . "</span><label class='container'><input class='check' type='checkbox' id='check_".$array3_grup4[$i]["id"]."' ".($array3_grup4[$i]["userID"]!=null ? "checked" : "")."/><span class='checkmark'></span></div>";
			}   
		  ?>
	  </div>
	  <div class="titular" onClick="visibilitat('canal_4');" id="titular4">Canal · Palancas de competitividad <span id="titular4_span">+</span></div>
	  <div id="canal_4" style="margin-bottom:20px; display:none;">
		  <div class="grup" style="margin-top:10px;">Requerimientos básicos</div>
		  <?php 			  
			for ($i = 0; $i < count($array4_grup1); $i++) {
				echo "<div class='factor'><span class='subgrup'>" . $array4_grup1[$i]["article_title"] . "</span><label class='container'><input class='check' type='checkbox' id='check_".$array4_grup1[$i]["id"]."' ".($array4_grup1[$i]["userID"]!=null ? "checked" : "")."/><span class='checkmark'></span></div>";
			} 
		  ?>
		  <div class="grup" style="border-top:none;">Impulsores de la eficiencia</div>
		  <?php 			  
			for ($i = 0; $i < count($array4_grup2); $i++) {
				echo "<div class='factor'><span class='subgrup'>" . $array4_grup2[$i]["article_title"] . "</span><label class='container'><input class='check' type='checkbox' id='check_".$array4_grup2[$i]["id"]."' ".($array4_grup2[$i]["userID"]!=null ? "checked" : "")."/><span class='checkmark'></span></div>";
			}  
		  ?>  
		  <div class="grup" style="border-top:none;">Impulsores de la innovación</div>
		  <?php 			  
			for ($i = 0; $i < count($array4_grup3); $i++) {
				echo "<div class='factor'><span class='subgrup'>" . $array4_grup3[$i]["article_title"] . "</span><label class='container'><input class='check' type='checkbox' id='check_".$array4_grup3[$i]["id"]."' ".($array4_grup3[$i]["userID"]!=null ? "checked" : "")."/><span class='checkmark'></span></div>";
			}   
		  ?>   
		  <div class="grup" style="border-top:none;">Determinantes de sostenibilidad ambiental</div>
		  <?php 			  
			for ($i = 0; $i < count($array4_grup4); $i++) {			
				echo "<div class='factor'><span class='subgrup'>" . $array4_grup4[$i]["article_title"] . "</span><label class='container'><input class='check' type='checkbox' id='check_".$array4_grup4[$i]["id"]."' ".($array4_grup4[$i]["userID"]!=null ? "checked" : "")."/><span class='checkmark'></span></div>";
			}   
		  ?>   
		  <div class="grup" style="border-top:none;">Determinantes de sostenibilidad social</div>
		  <?php 			  
			for ($i = 0; $i < count($array4_grup5); $i++) {
				echo "<div class='factor'><span class='subgrup'>" . $array4_grup5[$i]["article_title"] . "</span><label class='container'><input class='check' type='checkbox' id='check_".$array4_grup5[$i]["id"]."' ".($array4_grup5[$i]["userID"]!=null ? "checked" : "")."/><span class='checkmark'></span></div>";
			}   
		  ?>
	  </div>
		<div class="condicions">
		  	<span>Idioma de preferencia&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
		  	<div class="radio-item">
				<input type="radio" id="ritema" name="idioma" value="2" <?php if ($idioma==2) echo "checked"; ?>>
				<label for="ritema">Castellano &nbsp;&nbsp;&nbsp;&nbsp;</label>
			</div>

			<div class="radio-item">
				<input type="radio" id="ritemb" name="idioma" value="1" <?php if ($idioma==1) echo "checked"; ?>>
				<label for="ritemb">Catalán</label>
			</div>
		</div>
	  <p class="condicions">
		  <!--<input type="checkbox" class="check" name="condicions" id="condicions" value="accepto" onChange="javascript:canvia_boto();" /><span class='checkmark'></span> He leído y acepto la <a href="http://impulsabalears.org/pdf/politica_seguretat/Pol%C3%ADtica%20de%20privacidad_es.pdf" target="_blank" style="color:#ffa101; text-decoration:none;">&nbsp;pol&iacute;tica de privacidad</a>-->
		  <label class='container' style="margin-right:0px;"><input class='check' type='checkbox' id="condicions" name="condicions" onChange="javascript:canvia_boto();"/><span class='checkmark' style="top:-2px; left:5px;"></span>He leído y acepto la <a href="https://impulsa-balears.rwdesarrollos.es/ca/area-privada/politica-privacitat" target="_blank" style="color:#ffa101; text-decoration:none;">&nbsp;pol&iacute;tica de privacidad</a>
		  <label for="condicions_text" id="obri_popup"></label>
	  </p>
	  <br/>
	  <br/>
	  <br/>
	  <p style="margin-right: 15px;float: right;">
			<!--<input type="button" class="cancela width-10" value="Darse de baja" id="baja" onclick="baja();"/>-->
		  	<input type="button" class="btn width-10 deshabilitat" value="Enviar" disabled="true" id="enviar" onclick="validacio_formulari();"/>
	  </p><br/><br/><br/>
	   <input class="modal-state" id="condicions_text" type="checkbox" />
	   <div class="modal" style="z-index:1000" id="modal_popup">
		  <label class="modal__bg" for="condicions_text" style="border:0px;"></label>
		  <div class="modal__inner">
			<label class="modal__close" for="condicions_text" style="border:0" id="modal_close" onClick="top.location.href='http://www.impulsabalears.org/index.php/recursos/i-monitores/i-global';"></label>
			<h3 style="color:#ffa101; font-weight: 300;">IMPULSA BALEARS</h3>
			<p>Muchas gracias por suscribirte al sistema de alertas de i|global. </p>
		  </div>
		</div>
   </body>
</html>