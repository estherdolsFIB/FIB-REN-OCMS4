<?php 
$idioma = $_GET['idioma'];
$var_idioma = ($idioma=='ca' ? '_ca' : '');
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
	height: 32px; /*--Set height of tabs--*/
	border: none;
	width: 100%;
}
ul.tabs li {
	float: left;
	margin: 0;
	padding: 0;
	height: 31px; /*--Subtract 1px from the height of the unordered list--*/
	line-height: 31px; /*--Vertically aligns the text within the tab--*/
	border-right: 1px solid #999;
	border-left: none;
	margin-bottom: -1px; /*--Pull the list item down 1px--*/
	overflow: hidden;
	position: relative;
}
ul.tabs li a {
	text-decoration: none;
	color: #939598;
	display: block;
	font-size: 1.2em;
	padding: 0 20px;
	border: 1px solid #fff; /*--Gives the bevel look with a 1px white border inside the list item--*/
	outline: none;
}
html ul.tabs li.active, html ul.tabs li.active a  { /*--Makes sure that the active tab does not
        listen to the hover properties--*/
	/**background: #fff;*/
	color: #ffa101 !important;
	border-bottom: 1px solid #fff; /*--Makes the active tab look like it's connected with
        its content--*/
}
</style>
<script type="text/javascript">
	/*per col·locar el popup devora el ratolí*/
	$(document).ready(function(){
	  /*$(document).mousemove(function(e){
			var y = e.pageY-30;
			var x = e.pageX+50;
			if (x>800){
				x=e.pageX-300;
			}
			if (y>500){
				y = e.pagey-300;
			}
			$('.info').css('top', y).css('left', x);

	  });*/
	
		$( ".central" ).mouseover(function() {
			 $( "#hover_central" ).show();
		}).mouseout(function() {
			 $( "#hover_central" ).hide();
		});
	});
</script>
</head>

<body style="width: 100%;">
    <ul class="tabs">
        <li><a href="#tab1">BALEARS</a></li>
        <li><a href="#tab2">Mallorca</a></li>
        <li><a href="#tab3">Menorca</a></li>
        <li><a href="#tab4">Eivissa</a></li>
        <li><a href="#tab5">Formentera</a></li>
   </ul>
   
   <div class="tab_container">
       <div class="tab_content" id="tab1">
           <!--Content-->
		   <iframe width="100%" style="margin-top:10px;" height="900px" src="index<?php echo $var_idioma; ?>.php?cluster=&illa=balears" frameborder="0" scrolling="no" allowfullscreen="allowfullscreen"></iframe>
       </div>
       <div class="tab_content" id="tab2">
          <!--Content-->
		  <iframe width="100%" style="margin-top:10px;" height="900px" src="index<?php echo $var_idioma; ?>.php?cluster=&illa=mallorca" frameborder="0" scrolling="no" allowfullscreen="allowfullscreen"></iframe>
       </div>
       <div class="tab_content" id="tab3">
          <!--Content-->
		  <iframe width="100%" style="margin-top:10px;" height="900px" src="index<?php echo $var_idioma; ?>.php?cluster=&illa=menorca" frameborder="0" scrolling="no" allowfullscreen="allowfullscreen"></iframe>
       </div>
       <div class="tab_content" id="tab4">
          <!--Content-->
		  <iframe width="100%" style="margin-top:10px;" height="900px" src="index<?php echo $var_idioma; ?>.php?cluster=&illa=eivissa" frameborder="0" scrolling="no" allowfullscreen="allowfullscreen"></iframe>
       </div>
       <div class="tab_content" id="tab5">
          <!--Content-->
		  <iframe width="100%" style="margin-top:10px;" height="900px" src="index<?php echo $var_idioma; ?>_f.php?cluster=&illa=formentera" frameborder="0" scrolling="no" allowfullscreen="allowfullscreen"></iframe>
       </div>
   </div>
</body>
</html>
