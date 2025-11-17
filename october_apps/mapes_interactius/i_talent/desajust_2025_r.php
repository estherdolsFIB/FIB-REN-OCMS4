<?php
$tab =  $_GET['tab'];
//require_once('config.php');
/*$conexion = mysql_connect(DB_HOST, DB_USER, DB_PASSWORD);
mysql_select_db(DB_DATABASE);*/
if(empty($tab)){

	$tab = 'laboral';
}else{
	$tab = $_GET['tab'];
}

?>

<!doctype html>
<html>
<head>
<meta charset="utf-8">
<link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" />
<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.4.2/jquery.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<script src="//code.jquery.com/ui/1.11.0/jquery-ui.js"></script>
<script type="text/javascript">
    $(document).ready(function() {

//When page loads...
$(".tab_content").hide(); //Hide all content
$("ul.tabs li:first").addClass("active").show(); //Activate first tab
$(".tab_content:first").show(); //Show first tab content

//On Click Event
$("ul.tabs li").click(function() {

    $("ul.tabs li").removeClass("active"); //Remove any "active" class
    $(this).addClass("active"); //Add "active" class to selected tab
    $(".tab_content").hide(); //Hide all tab content

    var activeTab = $(this).find("a").attr("href"); //Find the href attribute value to
            //identify the active tab + content
    $(activeTab).fadeIn(); //Fade in the active ID content
    return false;
});
});
</script>
<title>Documento sin título</title>
<style type="text/css">
	body{
		font-family: Inter,Arial,sans-serif;
		font-size: 18px !important;
		font-weight:bold;
		color:#eee;
	}
ul.tabs {
	margin: 0;
	padding: 0;
	float: left;
	list-style: none;
	height: 42px; /*--Set height of tabs--*/
	border: none;
	width: 100%;
}
ul.tabs li {
	float: left;
	margin: 0;
	height: 35px; /*--Subtract 1px from the height of the unordered list--*/
	line-height: 35px; /*--Vertically aligns the text within the tab--*/
	border-left: none;
	text-align: center;
	border-radius: 50px;
	margin-bottom: -1px; /*--Pull the list item down 1px--*/
	overflow: hidden;
	position: relative;
	width: 120px;
	margin-right: 10px;
	opacity: 0.5;
}
ul.tabs li a {
	text-decoration: none;
	color: #fff;
	display: block;
	font-size: 16px;
	font-weight: 500;
	padding: 0 20px;
	border: 0px solid #fff; /*--Gives the bevel look with a 1px white border inside the list item--*/
	outline: none;
}
html ul.tabs li.active, html ul.tabs li.active a  { /*--Makes sure that the active tab does not
        listen to the hover properties--*/
	/**background: #fff;*/
	opacity: 1 !important;
	border-bottom: 1px solid #fff; /*--Makes the active tab look like it's connected with
        its content--*/
}
</style>
<link rel="stylesheet" href="../css/cartodb_desajust.css" />
		<style type="text/css">
		.cartodb-popup.v2:before {
		display:none;
		}
		.cartodb-searchbox:before {
		box-shadow: none;
		-webkit-box-shadow: none;
		-moz-box-shadow: none;
		}
		body{
			font-family: Inter,Arial,sans-serif;
		/*font-size:13px;*/
		}
		a{
		text-decoration:none;
		}
		a:hover{
			text-decoration:underline;
		}
		
		#informacio {
   /*font-size: 13px;*/
	font-family: Inter,Arial,sans-serif;
	text-align:center;
}

	

.apa-filtre{
  margin: 4px;
  overflow: hidden;
  float: left;
}

.apa-color{
    
  background-color: #DFA788;
  border-radius: 25px;
}

.eje-color{
    background-color: #959796;
    border-radius: 25px;
}

.apa-filtre label {
  float: left; line-height: 2.5em;
  width: 11em; height: 2.5em;
}

.apa-filtre label span {
  text-align: center;
  display: block;
}

.apa-filtre label input {
  position: absolute;
  display: none;
  color: #fff !important;
}
/* selects all of the text within the input element and changes the color of the text */
.apa-filtre label input + span{color: #fff;}

/* This will declare how a selected input will look giving generic properties */
.apa-filtre input:checked + span {
    color: #ffffff;
}
	
.eje-color input:checked + span{background-color: #444;}	
	
	.apa-color input:checked + span{background-color: #cd5b1c;}	
</style>
</head>
<body style="width: 100%;">
<p style="color:#444;">Indicador de desajuste laboral</p>
<ul class="tabs" style="z-index:99;">
	<li style="background-color: #444; width:200px;" id="tabLaboral"><a href="#tab0">Total</a></li>
</ul><br/><br/>
<p style="color:#444;">Indicador de desajuste en cualificaciones</p>
<ul class="tabs">
	<li style="background-color: #cd5b1c; width:200px;" id="tabCualiTotal"><a href="#tab1">Total</a></li>
	<li style="background-color: #cd5b1c; width:200px;" id="tabInfra"><a href="#tab2">Infracualificación</a></li>
	<li style="background-color: #cd5b1c; width:200px;" id="tabSobre"><a href="#tab3">Sobrecualificación</a></li>
</ul>

   <div class="tab_container">
       <div class="tab_content" id="tab0">
           <!--Content-->
		   <iframe width="100%" height="1050px" src="mapes_r/talent_desajust_laboral.html" frameborder="0" scrolling="no"></iframe>
		   <!-- LLEGENDA -->
		   <div class="cartodb-legend-stack" style="display: block; right:0px;">
				<div class="cartodb-legend wrapper" style="display: block;">
					<div class="cartodb-legend choropleth">	
						<div class="legend-title">Indicador de desajuste laboral</div>
							<ul>
								<li class="min">+</li>
								<li class="max">-</li>
								<li class="graph count_315">
									<div class="colors">
									<div class="quartile" style="background-color:#444"></div>
										<div class="quartile" style="background-color:#7c7c7c"></div>
										<div class="quartile" style="background-color:#ebba43"></div>
										<div class="quartile" style="background-color:#dc911b"></div>
										<div class="quartile" style="background-color:#cd5b1c"></div>
									</div>        
								</li>
							</ul>
						<br>
						<center>
							Espa&ntilde;a: 112,0% | UE-27: 104,3%
						</center>
					</div>
				</div>
			</div>
       </div>
       <div class="tab_content" id="tab1">
           <!--Content-->
		   <iframe width="100%" height="1050px" src="mapes_r/talent_desajust_qualificacions_total.html" frameborder="0" scrolling="no" allowfullscreen="false"></iframe>
		   <!-- LLEGENDA -->
		   <div class="cartodb-legend-stack" style="display: block; right:0px;">
				<div class="cartodb-legend wrapper" style="display: block;">
					<div class="cartodb-legend choropleth">	
						<div class="legend-title">Indicador de desajuste en cualificaciones</div>
							<ul>
								<li class="min">+</li>
								<li class="max">-</li>
								<li class="graph count_315">
									<div class="colors">
									<div class="quartile" style="background-color:#444"></div>
										<div class="quartile" style="background-color:#7c7c7c"></div>
										<div class="quartile" style="background-color:#ebba43"></div>
										<div class="quartile" style="background-color:#dc911b"></div>
										<div class="quartile" style="background-color:#cd5b1c"></div>
									</div>        
								</li>
							</ul>
						<br>
						<center>
							Espa&ntilde;a: 45,4% | UE-27: 36,9%
						</center>
					</div>
				</div>
			</div>
       </div>
       <div class="tab_content" id="tab2">
           <!--Content-->
		   <iframe width="100%" height="1050px" src="mapes_r/talent_desajust_qualificacions_infra.html" frameborder="0" scrolling="no" allowfullscreen="false"></iframe>
		   <!-- LLEGENDA -->
		   <div class="cartodb-legend-stack" style="display: block; right:0px;">
				<div class="cartodb-legend wrapper" style="display: block;">
					<div class="cartodb-legend choropleth">	
						<div class="legend-title">Indicador de desajuste en cualificaciones</div>
							<ul>
								<li class="min">+</li>
								<li class="max">-</li>
								<li class="graph count_315">
									<div class="colors">
									<div class="quartile" style="background-color:#444"></div>
										<div class="quartile" style="background-color:#7c7c7c"></div>
										<div class="quartile" style="background-color:#ebba43"></div>
										<div class="quartile" style="background-color:#dc911b"></div>
										<div class="quartile" style="background-color:#cd5b1c"></div>
									</div>        
								</li>
							</ul>
						<br>
						<center>
							Espa&ntilde;a: 25,9% | UE-27: 24,9%
						</center>
					</div>
				</div>
			</div>
       </div>
       <div class="tab_content" id="tab3">
           <!--Content-->
		   <iframe width="100%" height="1050px" src="mapes_r/talent_desajust_qualificacions_sobre.html" frameborder="0" scrolling="no" allowfullscreen="false"></iframe>
		   <!-- LLEGENDA -->
		   <div class="cartodb-legend-stack" style="display: block; right:0px;">
				<div class="cartodb-legend wrapper" style="display: block;">
					<div class="cartodb-legend choropleth">	
						<div class="legend-title">Indicador de desajuste en cualificaciones</div>
							<ul>
								<li class="min">+</li>
								<li class="max">-</li>
								<li class="graph count_315">
									<div class="colors">
									<div class="quartile" style="background-color:#444"></div>
										<div class="quartile" style="background-color:#7c7c7c"></div>
										<div class="quartile" style="background-color:#ebba43"></div>
										<div class="quartile" style="background-color:#dc911b"></div>
										<div class="quartile" style="background-color:#cd5b1c"></div>
									</div>        
								</li>
							</ul>
						<br>
						<center>
							Espa&ntilde;a: 19,5% | UE-27: 12,1%
						</center>
					</div>
				</div>
			</div>
       </div>
       
   </div>
   
</body>
</html>
