<?php 
   include("config.php");
   
   $mitja = $_GET["mitja"];
   $any = $_GET["any"];
   $tab = $_GET["tab"];
   $topic = $_GET["topic"];

   $mysqli->query("SET NAMES utf8");	

   $i=0;
   ?>
<!doctype html>
<html>
   <head>
      <meta charset="utf-8">
      <title>Documento sin título</title>
      <link href="/t3-assets/css/css-af205-04697.css" rel="stylesheet" type="text/css" media="all" attribs="[]" />
      <link href="/t3-assets/css/css-a4a86-24301.css" rel="stylesheet" type="text/css" media="all" attribs="[]" />
      <style type="text/css">
         .seogltip {
         background: #444444 !important;
         border: 0px solid #FFA101 !important;
         padding:10px 15px !important;
         width: 300px !important;
         max-width: 300px !important;
         display:none;
         color: #FFFFFF !important;
         text-align:left !important;
         font-size: 12px !important;
         -moz-box-shadow:0 0 0px #000 !important;
         -webkit-box-shadow:0 0 0px #000 !important;
         -moz-border-radius: 0px;
         border-radius: 0px;
         z-index: 65635;
         }
         abbr
         {
         border-bottom: 1px dotted;
         }
         .plg_fa_karmany span{float: right; margin-bottom:15px; color:#ffffff}
         .plg_fa_karmany_titulo{margin-right: 3px;}
         .plg_fa_karmany_mas{margin-right: 2px;}
         .plg_fa_karmany_mas a{background: url(http://www.impulsabalears.org/plugins/content/articlepxfontsize_j16/articlepxfontsize_j16/mas04.png) no-repeat left top !important;height: 20px;width: 20px;display: block;text-decoration: none;}
         .plg_fa_karmany_mas a:hover{background: url(http://www.impulsabalears.org/plugins/content/articlepxfontsize_j16/articlepxfontsize_j16/mas04.png) no-repeat left -23px !important;}
         .plg_fa_karmany_mas a:active{background: url(http://www.impulsabalears.org/plugins/content/articlepxfontsize_j16/articlepxfontsize_j16/mas04.png) no-repeat left -46px !important;}
         .plg_fa_karmany_menos a{background: url(http://www.impulsabalears.org/plugins/content/articlepxfontsize_j16/articlepxfontsize_j16/menos04.png) no-repeat left top !important;height: 20px;width: 20px;display: block;text-decoration: none;}
         .plg_fa_karmany_menos a:hover{background: url(http://www.impulsabalears.org/plugins/content/articlepxfontsize_j16/articlepxfontsize_j16/menos04.png) no-repeat left -23px !important;}
         .plg_fa_karmany_menos a:active{background: url(http://www.impulsabalears.org/plugins/content/articlepxfontsize_j16/articlepxfontsize_j16/menos04.png) no-repeat left -46px !important;}
         .plg_fa_karmany_igual{margin-right: 2px;}
         .plg_fa_karmany_igual a{background: url(http://www.impulsabalears.org/plugins/content/articlepxfontsize_j16/articlepxfontsize_j16/igual04.png) no-repeat left top !important;height: 20px;width: 20px;display: block;text-decoration: none;}
         .plg_fa_karmany_igual a:hover{background: url(http://www.impulsabalears.org/plugins/content/articlepxfontsize_j16/articlepxfontsize_j16/igual04.png) no-repeat left -23px !important;}
         .plg_fa_karmany_igual a:active{background: url(http://www.impulsabalears.org/plugins/content/articlepxfontsize_j16/articlepxfontsize_j16/igual04.png) no-repeat left -46px !important;}
         .karmany_clearboth{clear: both;}
         .plg_fa_karmany_visual{margin: -5px 3px 0px 5px;}
         .plg_fa_karmany_visual a{background: url(http://www.impulsabalears.org/plugins/content/articlepxfontsize_j16/articlepxfontsize_j16/visual01.png) no-repeat left top !important;height: 30px;width: 30px;display: block;text-decoration: none;}
         .plg_fa_karmany_visual a:hover{background: url(http://www.impulsabalears.org/plugins/content/articlepxfontsize_j16/articlepxfontsize_j16/visual01.png) no-repeat left -33px !important;}
         .plg_fa_karmany_visual a:active{background: url(http://www.impulsabalears.org/plugins/content/articlepxfontsize_j16/articlepxfontsize_j16/visual01.png) no-repeat left -66px !important;}
         .nn_tooltips.popover {max-width: 400px;z-index: 10000;border-color: #ffa100;background-color: #ffa100;color: #ffffff;} .nn_tooltips.popover.top .arrow {border-top-color: #ffa100;} .nn_tooltips.popover.top .arrow:after {border-top-color: #ffa100;}
         /* TopCloud250 Starts */
         a.cloud_TC279:link{text-decoration:none !important;color:#FFA101 !important;}
         a.cloud_TC279:visited{text-decoration:none !important;color:#FFFFFF !important;} 
         a.cloud_TC279:hover{text-decoration:none !important;color:#DDDDDD !important;background:#444444 !important;} 
         a.cloud_TC279:active{text-decoration:none !important;color:#FFA101 !important;background:#444444 !important;} 
         #holder_TC279{width:100%;margin-top:5px;margin-bottom:5px;margin-top:5px;background-color:transparent;}
         /* TopCloud250 Ends */
         .twitter-timeline {
         background:#444444;
         border-color:none;
         }
         ul .timeline-Tweet-actions{
         display:none;
         }
         body{margin-bottom:65px!important;font-size:16px !important;} 
         .mod_fixedhtmltoolbar{position:fixed;right:0;bottom:-5px;width:100%;z-index:9999; margin-right:20px} 
         .mod_fixedhtmltoolbar_inner{height:100%;width:100%;background:#ffa101;border-top:1px dashed #cccccc; border-left:1px dashed #cccccc;border-right:1px dashed #cccccc;color:#202020}
         .mod_fixedhtmltoolbar_content{text-align:center;width:100%;margin-top:10px;padding-bottom:10px;margin-bottom:5px}
         .mod_fixedhtmltoolbar_content a:hover{background:none!important}
         .mod_fixedhtmltoolbar_content img{margin-right:20px}
         body{margin-bottom:65px!important} 
         .mod_fixedhtmltoolbar{position:fixed;right:0;bottom:-5px;width:100%;z-index:9999; margin-right:20px} 
         .mod_fixedhtmltoolbar_inner{height:100%;width:100%;background:#ffffff;border-top:1px dashed #cccccc; border-left:1px dashed #cccccc;border-right:1px dashed #cccccc;color:#202020}
         .mod_fixedhtmltoolbar_content{text-align:center;width:100%;margin-top:10px;padding-bottom:10px;margin-bottom:5px}
         .mod_fixedhtmltoolbar_content a:hover{background:none!important}
         .mod_fixedhtmltoolbar_content img{margin-right:20px}
      </style>
      <script src="/t3-assets/js/js-ed6b1-95872.js" type="text/javascript"></script>
      <script src="//static.addtoany.com/menu/page.js" type="text/javascript" async="async"></script>
      <script src="/t3-assets/js/js-9d47e-15363.js" type="text/javascript"></script>
      <script src="/media/modals/js/script.min.js?v=9.8.2" type="text/javascript"></script>
      <script src="/plugins/system/jcemediabox/js/jcemediabox.js?0c56fee23edfcb9fbdfe257623c5280e" type="text/javascript"></script>
      <script src="/t3-assets/js/js-59718-87630.js" type="text/javascript"></script>
      <script src="/plugins/system/t3/base-bs3/js/script.js" type="text/javascript"></script>
      <script src="/t3-assets/js/js-4de4b-87630.js" type="text/javascript"></script>
      <script src="/templates/purity_iii/js/script.js" type="text/javascript"></script>
      <script src="/t3-assets/js/js-1ed05-95872.js" type="text/javascript"></script>
	  <script type="application/javascript" src="http://code.jquery.com/jquery-1.7.2.min.js"></script>
	  <script src="custom.js" type="application/javascript"></script>
      <link rel="stylesheet" type="text/css" href="//fonts.googleapis.com/css?family=Raleway" />
      <style type="text/css">
         /*.sortable {width:100%; border-left:1px dashed #ffa101; border-top:1px solid #999999; border-bottom:none; margin:0 auto 15px}
         .sortable th { text-align:left; color:#444; background-color:#ffa101; font-weight:bold; border:1px solid #fff;}
         .sortable th h3 {font-size:14wn; padding:6px 8px 8px}
         .sortable td {padding:4px 6px 6px; border-bottom:1px dashed #ffa101; border-left:1px dashed #ffa101; border-right:1px dashed #ffa101}
         .sortable .head h3 {background:url(images/sort.gif) 12px center no-repeat; cursor:pointer; padding-left:18px}
         .sortable .desc, .sortable .asc {background:#ffa101}
         .sortable .desc h3 {background:url(images/desc.gif) 7px center no-repeat; cursor:pointer; padding-left:18px}
         .sortable .asc h3 {background:url(images/asc.gif) 7px  center no-repeat; cursor:pointer; padding-left:18px}
         .sortable .head:hover, .sortable .desc:hover, .sortable .asc:hover {color:#999}
         .sortable .evenrow td {background:#fff}
         .sortable .oddrow td {background:#eee}
         .sortable td.evenselected {background:#ddd}
         .sortable td.oddselected {background:#eee}
         #controls_sortable {width:100%; margin:0 auto; height:20px}
         #perpage_sortable {float:left; width:40%}*/
         #perpage_sortable select {float:right; font-size:14px; position:absolute; top:59px; right:70px; width:240px; height:25px}
         /*#perpage_sortable span {float: inherit; margin:2px 0 0 5px}
         #navigation_sortable {float:left; width:40%; text-align:center}
         #navigation_sortable img {cursor:pointer}
         #text_sortable {float:left; width:20%; text-align:right; margin-top:2px}*/
         table#table { 
         margin: 0 auto;
         border-collapse: collapse; 
         background: #fff; color: #fff;
         text-rendering: optimizeLegibility;
         border-radius: 5px; 
         border-bottom: 1px dashed #ffa101; 
         }
         table#table caption { 
         font-size: 2rem; color: #444;
         margin: 1rem;
         background-size: contain;
         background-repeat: no-repeat;
         background-position: center left, center right; 
         }
         table#table thead th:not(:first-child) { font-weight: 600; cursor:pointer }
         table#table thead th, table#table tbody td { 
         padding: .8rem; font-size: 1.4rem;
         }
         table#table tbody {
         height:500px;
         overflow:auto;
         }
         table#table tbody td { 
         padding: .8rem; font-size: 1.4rem;
         color: #444; background: #fff; 
         border-top: 1px dashed #ffa101;
         }
         table#table tbody tr:not(:last-child) { 
         border-top: 1px dashed #ffa101;
         border-bottom: 1px dashed #fff;  
         }
         @media screen and (max-width: 640px) {
         table#table{ width:100%;}
         table#table:first-child{ border-top:0px solid #fff}
         table#table caption { background-image: none; }
         table#table thead { display: none; }
         table#table tbody td { 
         display: block; padding: .6rem; 
         }
         table#table tbody tr { 
         background: #e8e8e8; color: #fff;
         border-radius: 0px;
         border-top:0px;
         border-bottom:1px dashed #ffa101;
         }
         table#table tbody tr:not(:last-child) { 
         border-top: 1px dashed #ffa101;
         border-bottom: 1px dashed #ffa101;
         }
         table#table tbody tr td:first-child { 
         background: #e8e8e8; color: #fff;
         border-radius: 0px;
         border-top:0px;	
         }
         table#table tbody tr td { 
         background: #fff; color: #444;
         font-weight:bold;
         border-radius: 0px;
         border-top:0px dashed #ccc;
         }
         table#table tbody td:before { 
         content: attr(data-th); 
         font-weight: bold;
         display: inline-block;
         width: 100%;  
         }
         }
      </style>
      <style>
         .graph {
         width: 100%; /* width and height are arbitrary, just make sure the #bar styles are changed accordingly */
         height: 30px;
         border: 0px solid #888; 
         background: rgb(168,168,168);
         background: -moz-linear-gradient(top, rgba(168,168,168,1) 0%, rgba(204,204,204,1) 23%);
         background: -webkit-gradient(linear, left top, left bottom, color-stop(0%,rgba(168,168,168,1)), color-stop(23%,rgba(204,204,204,1)));
         background: -webkit-linear-gradient(top, rgba(168,168,168,1) 0%,rgba(204,204,204,1) 23%);
         background: -o-linear-gradient(top, rgba(168,168,168,1) 0%,rgba(204,204,204,1) 23%);
         background: -ms-linear-gradient(top, rgba(168,168,168,1) 0%,rgba(204,204,204,1) 23%);
         filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#a8a8a8', endColorstr='#cccccc',GradientType=0 );
         background: linear-gradient(top, rgba(168,168,168,1) 0%,rgba(204,204,204,1) 23%);
         position: relative;
         }
         #barra_taronja {
         height: 30px; /* Not 30px because the 1px top-border brings it up to 30px to match #graph */
         background: #ffa101;  
         }
         #barra_taronja p { position: absolute; text-align: left; width: 100%; margin: 0; line-height: 30px; padding-left:5px; color:#fff}
         #barra_taronja_fluix {
         height: 30px; /* Not 30px because the 1px top-border brings it up to 30px to match #graph */
         background: #ffdea7; 
         }
         #barra_taronja_fluix p { position: absolute; text-align: left; width: 100%; margin: 0; line-height: 30px; padding-left:5px; }
         #barra_negra {
         height: 28px; /* Not 30px because the 1px top-border brings it up to 30px to match #graph */
         background: #ffdea7; 
         }
         #barra_negra p {position: absolute; text-align: left; width: 100%; margin: 0; line-height: 30px; padding-left:5px; }
         #barra_grisa {
         height: 28px; /* Not 30px because the 1px top-border brings it up to 30px to match #graph */
         background: #ffdea7; 
         }
         #barra_grisa p {position: absolute; text-align: left; width: 100%; margin: 0; line-height: 30px; padding-left:5px;}
         @media screen and (max-width: 640px) {
         .graph {
         width: 100%; /* width and height are arbitrary, just make sure the #bar styles are changed accordingly */
         height: 30px;
         border: 0px solid #888; 
         background: rgb(168,168,168);
         background: -moz-linear-gradient(top, rgba(168,168,168,1) 0%, rgba(204,204,204,1) 23%);
         background: -webkit-gradient(linear, left top, left bottom, color-stop(0%,rgba(168,168,168,1)), color-stop(23%,rgba(204,204,204,1)));
         background: -webkit-linear-gradient(top, rgba(168,168,168,1) 0%,rgba(204,204,204,1) 23%);
         background: -o-linear-gradient(top, rgba(168,168,168,1) 0%,rgba(204,204,204,1) 23%);
         background: -ms-linear-gradient(top, rgba(168,168,168,1) 0%,rgba(204,204,204,1) 23%);
         filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#a8a8a8', endColorstr='#cccccc',GradientType=0 );
         background: linear-gradient(top, rgba(168,168,168,1) 0%,rgba(204,204,204,1) 23%);
         position: relative;
         }
         #barra_taronja {
         height: 30px; /* Not 30px because the 1px top-border brings it up to 30px to match #graph */
         background: #ffa101;  
         }
         }
         .t3-megamenu .mega-nav > li a, .t3-megamenu .dropdown-menu .mega-nav .level2 > li a{
         color:#cccccc;
         }
         /*.dropdown ul li div{
         display:none;
         }
         .t3-megamenu.animate.elastic .mega > .mega-dropdown-menu ul li div{
         margin-top:-500px;
         display:none;
         }*/
         .timeline-Header{
         display:none;
         }
         .copyrightyannt{
         display: none;
         }
         .fa{
         display: inline-block;
         font-family: FontAwesome;
         font-style: normal;
         font-weight: normal;
         line-height: 1;
         -webkit-font-smoothing: antialiased;
         -moz-osx-font-smoothing: grayscale;	
         }
         .fa-navicon:before, .fa-reorder:before, .fa-bars:before {
         content: "\f0c9";
         }
         .flexslider ul {
         list-style: none;
         padding-left: 0px;
         margin-bottom:30px;
         }
         .flexslider ul li img {
         width:100%;
         }
         #flatcal_minical .flatcal_todaycell a {
         color: #fff!important;
         padding: 3px;
         border: 1px solid #ffa101;
         background-color: #ffa101;
         border-radius: 20px;
         }
         #flatcal_minical .flatcal_busylink:link, #flatcal_minical .flatcal_busylink:visited {
         color: #ffa101;
         text-decoration: none;
         }
         #Mod769, #Mod770 {
         margin-top:37px;
         border:0px;
         }
         #camera_wrap_903, #camera_wrap_902{
         border: 1px solid #ccc;
         }
         }
         .html5-video-player {
         background-color: #fff;
         }
         .camera_caption_title{
         font-size:13px;
         }
         .camera_caption_desc{
         font-size:12px;
         }
		  
		  
		  .btn {
			  display: inline-block;
			  vertical-align: top;
			  font-family: "Raleway";
			  font-size: 12px;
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
			  text-transform:uppercase;
			}
			.btn:hover {
			  background: #444444;
			  color:#fff;
			}

      </style>
	   <script type="text/javascript">
	   		function redirect() {
				var mitja = document.getElementById("mitja").value;
				var any = document.getElementById("any").value;
				var topic = document.getElementById("topic").value;
				var tab = document.getElementsByClassName("active")[1].id;
				document.location.href='/imedia/radio.php?mitja='+mitja+'&any='+any+'&tab='+tab+'&topic='+topic;
			}
		   	function filtrar_me(tipo){
				var mitja = "";
				var any = "";
				var topic = "";
				<?php if ($mitja!="-1") {?>
					mitja=".<?php echo $mitja; ?>";
				<?php } ?>
				<?php if ($any!=0) {?>
					any=".c<?php echo $any; ?>";
				<?php } ?>
				<?php if ($topic!=-1) {?>
					topic=".t<?php echo $topic; ?>";
				<?php } ?>
				
				/*filtres creuats*/
				<?php if ($any!=0 || $mitja!=-1 || $topic !=-1) {?>
					var elements_mostrar = 4;
					var filtre_combinat =tipo;
					if (any!="")
						filtre_combinat+=any;
					if (mitja!="")
						filtre_combinat+=mitja;
					if (topic!="")
						filtre_combinat+=topic;
					var combinat = document.querySelectorAll(filtre_combinat);
					return combinat;
				<?php } ?>
				
			}
		   	window.onload = function() {
				var elements_mostrar = 10;
				/*identificam tots els divs de mencions i els ocultam*/
				var mencions = document.getElementsByClassName("menciones");
				if (mencions.length < elements_mostrar) document.getElementById("divm_mes").style.display="none";
				for (var i = 0; i<mencions.length; i++) {
					mencions[i].id="divm_"+i;
					/*if (i>elements_mostrar-1)*/ mencions[i].style.display="none";
				}
				
				/*identificam tots els divs de entrevistes i els ocultam*/
				var entrevistes = document.getElementsByClassName("entrevistas");
				if (entrevistes.length < elements_mostrar) document.getElementById("dive_mes").style.display="none";
				for (var i = 0; i<entrevistes.length; i++) {
					entrevistes[i].id="dive_"+i;
					/*if (i>elements_mostrar-1)*/ entrevistes[i].style.display="none";
				}
				/*****/
				
				<?php if($any == 0 && $mitja == -1 && $topic == -1) {?>
					for (var i = 0; i<((elements_mostrar<mencions.length)?elements_mostrar:mencions.length); i++) {
						mencions[i].style.display='block';
					}
					if (mencions.length<=elements_mostrar) $("#divm_mes").hide();
				
					for (var j = 0; j<((elements_mostrar<entrevistes.length)?elements_mostrar:entrevistes.length); j++) {
						entrevistes[j].style.display='block';
					}
					if (entrevistes.length<=elements_mostrar) $("#dive_mes").hide();
				<?php }else{?>
					var combinat = filtrar_me(".menciones");
					for (var i = 0; i< ((elements_mostrar<combinat.length)?elements_mostrar:combinat.length); i++) {
							combinat[i].style.display='block';
					}
					if (combinat.length<=elements_mostrar) $("#divm_mes").hide();
				
					var combinate = filtrar_me(".entrevistas");
					for (var i = 0; i< ((elements_mostrar<combinate.length)?elements_mostrar:combinate.length); i++) {
							combinate[i].style.display='block';
					}
					if (combinate.length<=elements_mostrar) $("#dive_mes").hide();
				<?php } ?>
				// post our message to the parent
				/*Afegir Identificadors als div que venen de l'article menciones per tal de poder ananr amagantlos*/
				sendHeight("<?php echo $tab; ?>");
			};
		   
		   function loadcontent_mencions(p){
				$("#carregam_mes").remove();
				var elements_mostrar=10;
				var num = ((p - 1) * 10);
				var pag = p + 1;
				var num_ini = num;
				var mencions = Array();
			   <?php if($any == 0 && $mitja == -1 && $topic == -1) {?>
			   		mencions = document.getElementsByClassName("menciones");
			   <?php }else {?>
			   		mencions = filtrar_me(".menciones");
		   	   <?php } ?>
				//var loop = if(mencions.length < num + elements_mostrar) mencions.length else num+elements_mostrar; 
				var loop = num+elements_mostrar;
				if(mencions.length < num + elements_mostrar) loop = mencions.length;
			    var cont = 0;
				for (var i = 0; i < mencions.length; i++) {
					if (mencions[i].style.display="none"){ cont=i; break;}
				}
			   	for (var j=cont; j< loop; j++) {
					mencions[j].style.display="block";
					num++;
				}
			   //alert(num + "////" + mencions.length);
				if(num<mencions.length){
					/*$("#divm_mes").append('<div id="divm_mes" style="text-align:center;">' +
								'<a href="#" id="carregam_mes" class="btn" onclick="loadcontent_mencions('+ pag +')">Cargar más ...</a>' +
								'</div>');*/
					$("#divm_mes").append('<div id="divm_mes" style="text-align:center;">' +
										 'img src="/images/newsletter/fons_mes.gif" id="carregam_mes" onclick="loadcontent_mencions(' + pag + ')"/>' +
										 '</li>');
				}
			   	sendHeight("tab1");
				return false;
			}
		   
		    function loadcontent_entrevistes(p){
				$("#carregae_mes").remove();
				var elements_mostrar=10;
				var num = ((p - 1) * 10);
				var pag = p + 1;
				var num_ini = num;
				var entrevistes = Array();
			   <?php if($any == 0 && $mitja == -1 && $topic == -1) {?>
			   		entrevistes = document.getElementsByClassName("entrevistas");
			   <?php }else {?>
			   		entrevistes = filtrar_me(".entrevistas");
		   	   <?php } ?>
				//var loop = if(mencions.length < num + elements_mostrar) mencions.length else num+elements_mostrar; 
				var loop = num+elements_mostrar;
				if(entrevistes.length < num + elements_mostrar) loop = entrevistes.length;
			    var cont = 0;
				for (var i = 0; i < entrevistes.length; i++) {
					if (entrevistes[i].style.display="none"){ cont=i; break;}
				}
			   	for (var j=cont; j< loop; j++) {
					entrevistes[j].style.display="block";
					num++;
				}
			   //alert(num + "////" + mencions.length);
				if(num<entrevistes.length){
					/*$("#dive_mes").append('<div id="dive_mes" style="text-align:center;">' +
								'<a href="#" id="carregae_mes" class="btn" onclick="loadcontent_entrevistes('+ pag +')">Cargar más ...</a>' +
								'</li>');*/
					$("#dive_mes").append('<div id="dive_mes" style="text-align:center;">' +
										 'img src="/images/newsletter/fons_mes.gif" id="carregae_mes" onclick="loadcontent_entrevistes(' + pag + ')"/>' +
										 '</div>');
				}
			   	sendHeight("tab0");
				return false;
			}
		   
		   	function clearFilters() {
				document.getElementById("any").value="0";
				document.getElementById("topic").value="-1";
				document.getElementById("mitja").value="-1";
				redirect();
			}
	   </script>
   </head>
   <body>
      <table style="width:1200px;">
      <tr>
         <td style="width:850px;">
            <ul class="nav nav-tabs">
               <li <?php if ($tab=="tab0") {echo 'class="active"';} ?>><a href="#tab0" data-toggle="tab" onClick="javascript:sendHeight('tab0');">Entrevistas</a></li>
			   <li <?php if ($tab=="tab1") {echo 'class="active"';} ?>><a href="#tab1" data-toggle="tab" onClick="javascript:sendHeight('tab1')">Menciones</a></li>
            </ul>
            <!-- Tab panes -->
            <div class="tab-content">
               <div id="tab0" class="tab-pane <?php if ($tab=="tab0") {echo 'active';} ?>">
                  <br /><br />
				  <?php 
				   $sql_entrevistes= $mysqli -> query("select impulsa_content.id, impulsa_content.title, impulsa_content.alias, impulsa_content.introtext from impulsa_content where impulsa_content.id = 530");
				   $entrevistes = mysqli_fetch_assoc($sql_entrevistes);
				   echo $entrevistes["introtext"];
				   ?>
				   <br /><br />
				   <!--<div id="dive_mes" style="text-align: center;"><a id="carregae_mes" href="#" class="btn" onClick="loadcontent_entrevistes(2)">Cargar más...</a></div>-->
				   <div id="dive_mes" style="text-align: center;"><img id="carregae_mes" src="/images/newsletter/fons_mes.gif" onclick="loadcontent_entrevistes(2)"/></div>
               </div>
			   <div id="tab1" class="tab-pane <?php if ($tab=="tab1") {echo 'active';} ?>">
                  <br /><br />
				  <?php 
				   $sql_mencions= $mysqli -> query("select impulsa_content.id, impulsa_content.title, impulsa_content.alias, impulsa_content.introtext from impulsa_content where impulsa_content.id = 529");
				   $mencions = mysqli_fetch_assoc($sql_mencions);
				   echo $mencions["introtext"];
				   ?>
				   <br /><br />
				   <!--<div id="divm_mes" style="text-align: center;"><a id="carregam_mes" href="#" class="btn" onClick="loadcontent_mencions(2)">Cargar más...</a></div>-->
				   <div id="divm_mes" style="text-align: center;"><img id="carregam_mes" src="/images/newsletter/fons_mes.gif" onclick="loadcontent_mencions(2)"/></div>
			   </div>
            </div>
         </td>
		  <td style="width: 20px;"></td>
         <td>
			 <table border="0" style="margin-left:50px;margin-top:10px;">
				<tr><td>Año de publicación</td></tr>
				<tr><td>
					<select id="any" style="width: 100%; height: 100%;">
						<option value="0">Todos</option>
						<option value="2018" <?php if ($any==2018) echo "selected"; ?>>2018</option>
						<option value="2017" <?php if ($any==2017) echo "selected"; ?>>2017</option>
						<option value="2016" <?php if ($any==2016) echo "selected"; ?>>2016</option>
						<option value="2015" <?php if ($any==2015) echo "selected"; ?>>2015</option>
					</select>
				</td></tr>
				<tr><td>Palabra clave</td></tr>
				<tr><td>
					<select id="topic" style="width: 100%; height: 100%;">
						<option value="-1">Todos</option>
						<optgroup label="i|iniciativas">
							<option value="0" <?php if ($topic==0) echo "selected"; ?>>Posicionamiento competitivo y factores críticos</option>
							<option value="1" <?php if ($topic==1) echo "selected"; ?>>Estructura productiva y clusterización</option>
							<option value="2" <?php if ($topic==2) echo "selected"; ?>>Dinámica empresarial</option>
							<option value="3" <?php if ($topic==3) echo "selected"; ?>>Capacidad exportadora</option>
							<option value="4" <?php if ($topic==4) echo "selected"; ?>>Activación de palancas estratégicas</option>
						</optgroup>
						<optgroup label="Recursos" >
							<option value="5" <?php if ($topic==5) echo "selected"; ?>>i|ICG</option>
							<option value="6" <?php if ($topic==6) echo "selected"; ?>>i|global</option>
							<option value="7" <?php if ($topic==7) echo "selected"; ?>>i|especialización</option>
							<option value="8" <?php if ($topic==8) echo "selected"; ?>>i|clúster</option>
							<option value="9" <?php if ($topic==9) echo "selected"; ?>>i|exporta</option>
							<option value="10" <?php if ($topic==10) echo "selected"; ?>>i|empresa</option>
							<option value="11" <?php if ($topic==11) echo "selected"; ?>>i|rating</option>
							<option value="12" <?php if ($topic==12) echo "selected"; ?>>i|talento</option>
						</optgroup>
						<optgroup label="Actividades">
							<option value="17" <?php if ($topic==17) echo "selected"; ?>>i|meeting</option>
							<option value="18" <?php if ($topic==18) echo "selected"; ?>>i|conferencia</option>
						</optgroup>
						<optgroup label="Impulsa Balears">
							<option value="13" <?php if ($topic==13) echo "selected"; ?>>Patronato</option>
							<option value="14" <?php if ($topic==14) echo "selected"; ?>>Unidad de inteligencia económica</option>
							<option value="15" <?php if ($topic==15) echo "selected"; ?>>Unidad de estrategia</option>
							<option value="16" <?php if ($topic==16) echo "selected"; ?>>Ágora-Impulsa</option>
						</optgroup>
					</select>
				</td></tr>
				<tr><td>Medio de comunicación</td></tr>
				<tr><td>
					<select id="mitja" style="width: 100%; height: 100%;">
						<option value="-1" <?php if ($mitja=="-1") echo "selected"; ?>>Todos</option>
						<option value="cadenaser" <?php if ($mitja=="cadenaser") echo "selected"; ?>>Cadena Ser</option>
						<option value="cope" <?php if ($mitja=="cope") echo "selected"; ?>>Cope</option>
						<option value="esradio" <?php if($mitja=="esradio") echo "selected"; ?>>EsRadio 97.1</option>
						<option value="ib3" <?php if ($mitja=="ib3") echo "selected"; ?>>IB3 Ràdio</option>
						<option value="ondacero" <?php if ($mitja=="ondacero") echo "selected"; ?>>Onda Cero</option>
						<option value="rne" <?php if($mitja=="rne") echo "Selected"; ?>>RNE</option>
					</select>
				</td></tr>
				<tr><td style="text-align: right;"><input type="button" value="filtrar" class="btn" onclick="javascript:redirect();"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="button" value="Limpiar filtros" class="btn" onclick="javascript:clearFilters();"/></td></tr>
			</table>
		  </td>
      </tr>
   </body>
</html>