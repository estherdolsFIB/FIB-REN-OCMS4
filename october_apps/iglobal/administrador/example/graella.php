<?php
session_start();

if(!$_SESSION['email'])
{

    header("Location: ../login/login.php");//redirect to login page to secure the welcome page without login access.
}

?>
<?php
$valor = $_POST["valors"];

if(isset($_FILES['image'])){
		$errors= array();
		//$file_name = $_FILES['image']['name'];
		$file_name = $valor;
		$file_size =$_FILES['image']['size'];
		$file_tmp =$_FILES['image']['tmp_name'];
		$file_type=$_FILES['image']['type'];   
		$file_ext=strtolower(end(explode('.',$_FILES['image']['name'])));
		
		$expensions= array("jpeg","jpg","png"); 		
		if(in_array($file_ext,$expensions)=== false){
			$errors[]="extension not allowed, please choose a JPEG or PNG file.";
		}
		if($file_size > 2097152){
		$errors[]='File size must be excately 2 MB';
		}				
		if(empty($errors)==true){
			move_uploaded_file($file_tmp,"img/".$file_name);
			echo "Success";
		}else{
			print_r($errors);
		}
	}



?>
<!doctype html>
<html>
<head>
  <title>Graella - Impulsa Balears</title>
  <meta charset="UTF-8">
  <link rel="stylesheet" type="text/css" href="gridster/jquery.gridster.min.css">
  <link rel="stylesheet" href="gridster/style.css">
  <!--<link href="gridster/css" rel="stylesheet" type="text/css">-->
  <script src="http://code.jquery.com/jquery-1.9.0.min.js"></script>
    <style type="text/css">
  
	li{
		border-bottom:1px solid #bdbdbd;
	}
	td{
		background: #ededed;
		width:50px;
		height:50px;
	}
/*custom font for text*/
@import url(http://fonts.googleapis.com/css?family=Raleway);
/*CSS file for fontawesome - an iconfont we will be using. This CSS file imported contains the font-face declaration. More info: http://fortawesome.github.io/Font-Awesome/ */
@import url(http://thecodeplayer.com/uploads/fonts/fontawesome/css/font-awesome.min.css);

/*Basic reset*/
* {margin: 0; padding: 0;}

body {
	background: #fff;
	font-family: "Raleway",Helvetica, arial, verdana;
}


.file-upload {
  position: relative;
  overflow: hidden;
  margin: 0px; 
  padding:10px;
  font-size:12px;
  border-radius:0px;
  border:0px;
  }

.file-upload input.file-input {
  position: absolute;
  top: 0;
  right: 0;
  margin: 0;
  padding: 0;
  font-size: 20px;
  cursor: pointer;
  opacity: 0;
  background-color:#efefef;
  filter: alpha(opacity=0); 
  
  }
  
  .btn {
  background: #ffa101;
  background-image: -webkit-linear-gradient(top, #ffa101, #ffa101);
  background-image: -moz-linear-gradient(top, #ffa101, #ffa101);
  background-image: -ms-linear-gradient(top, #ffa101, #ffa101);
  background-image: -o-linear-gradient(top, #ffa101, #ffa101);
  background-image: linear-gradient(to bottom, #ffa101, #ffa101);
  -webkit-border-radius: 5;
  -moz-border-radius: 5;
  border-radius: 5px;
  font-family: Arial;
  color: #ffffff;
  font-size: 12px;
  padding: 10px 20px 10px 20px;
  text-decoration: none;
  float:right;
  margin:10px;
}

.btn:hover {
  background: #444444;
  background-image: -webkit-linear-gradient(top, #444444, #444444);
  background-image: -moz-linear-gradient(top, #444444, #444444);
  background-image: -ms-linear-gradient(top, #444444, #444444);
  background-image: -o-linear-gradient(top, #444444, #444444);
  background-image: linear-gradient(to bottom, #444444, #444444);
  text-decoration: none;
}

   
.styled-select select {
   background: #ccc;
   border: none;
   font-size: 14px;
   height: 29px;
   padding: 10px;
   margin:10px; /* If you add too much padding here, the options won't show in IE */
   width: 230px;
}

.container {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translateX(-50%) translateY(-50%);
	line-height:36px;
	font-size:20px
}

#target {
	
		height:880px;
		width:1110px;
		position: fixed;
		top: 50%;
		left: 50%;
		-webkit-transform: translate(-50%, -50%);
		transform: translate(-50%, -50%);
		
	}
a{color:#444;
text-decoration:none;
}
a:hover{
text-decoration:underline;
}

#marcador_0 .gs-resize-handle, .gs-w.dragging .gs-resize-handle{
display:none;
}

#tecla_0 .gs-resize-handle, .gs-w.dragging .gs-resize-handle{
display:none;
}
#tecla_1 .gs-resize-handle, .gs-w.dragging .gs-resize-handle{
display:none;
}
#tecla_2 .gs-resize-handle, .gs-w.dragging .gs-resize-handle{
display:none;
}

#accelerador_0 .gs-resize-handle, .gs-w.dragging .gs-resize-handle{
display:none;
}

#accelerador_1 .gs-resize-handle, .gs-w.dragging .gs-resize-handle{
display:none;
}

#accelerador_2 .gs-resize-handle, .gs-w.dragging .gs-resize-handle{
display:none;
}

#accelerador_3 .gs-resize-handle, .gs-w.dragging .gs-resize-handle{
display:none;
}

#capsalera .gs-resize-handle, .gs-w.dragging .gs-resize-handle{
display:none;
}

ul#menu {

	float:left;
}

ul#menu li {
    display: inline;
}

ul#menu li a {
    background-color: #444;
    color: white;
	font-size:13px;
    padding: 10px 10px;
	padding-top:20px;
    text-decoration: none;

}

ul#menu li a:hover {
    background-color: #ffa101;
}
.gridster .gs-w {
    background: #444;
    color: #fff;
    cursor: pointer;
	font-weight:normal;
}

  </style>
  <script type="text/javascript">
function SetCard(sel) {
  
    document.getElementById("msg").innerHTML="Nom de l'arxiu: "+sel.value;
}	
			
</script> 

</head>

<body>


<center><div id="accordian" style=" position:absolute; top:5px; margin-top:0px; left:20px;">
	<ul id="menu">
    			<li onClick="javascript:window.location.href='example_02_change_theme.php'"><a href="#" style="background-color:#ccc;" id="tornar">Tornar</a></li>
				<li class="add-button-capsalera"><a href="#">Cap</a></li>
                <li class="add-button-peu"><a href="#">Peu</a></li>
				
	
				<li class="add-button-marcador_cercle"><a href="#">Cercle</a></li>
                <li class="add-button-tecla"><a href="#">Tecla</a></li>
				<li class="add-button-taula"><a href="#">Text/taula</a></li>
                <li class="add-button-accelerador"><a href="#">Accelerador</a></li>
                <li class="add-button-accelerador-selector"><a href="#">Acc. selector</a></li>
				<li class="add-button-linies"><a href="#">Comparador</a></li>
				<li class="add-button-formatge"><a href="#">Distribuci&oacute; combinat</a></li>
                <li class="add-button-donut"><a href="#">Distribuci&oacute;</a></li>
                <li class="add-button-combinat"><a href="#">G. b&agrave;sics</a></li>
                <!--<li class="add-button-candeles"><a href="#">Candeles</a></li>
                <li class="add-button-rosa"><a href="#">Rosa</a></li>
                <li class="add-button-dispersio"><a href="#">Dispersi&oacute;</a></li>
                <li class="add-button-collocacio"><a href="#">Fixa</a></li>-->
				<li class="add-button-municipis"><a href="#">Mapa</a></li>

			
	
		
		<li id="marcar" >
			<a href="#" id="validar" style="background-color:#ccc">Validar</a>
			
		</li>

	</ul>
    <br><br>
    

</div>
</center>


<!-- prefix free to deal with vendor prefixes -->
<script src="http://thecodeplayer.com/uploads/js/prefixfree-1.0.7.js" type="text/javascript"></script>

<!-- jQuery -->
<script src="http://thecodeplayer.com/uploads/js/jquery-1.7.1.min.js" type="text/javascript"></script>
<div id="target">
  <div id="pantalla" class="gridster" style="width:1100px; height:1500px; margin-top:-76px">
    <ul>
    	
      <!--<li data-row="1" data-col="1" data-sizex="1" data-sizey="1"><div class="add-button" style="style:width:100%; height:100%"></div></li>-->
    </ul>
  </div>
  
  <div>
  <table cellpadding="0" cellspacing="5" style="margin-left:5px; position:absolute; top:-75px; z-index:-1">
  <tr>
  <td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>
  </tr>
  <tr>
  <td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>
  </tr>
  <tr>
  <td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>
  </tr>
  <tr>
  <td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>
  </tr>
  <tr>
  <td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>
  </tr>
  <tr>
  <td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>
  </tr>
  <tr>
  <td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>
  </tr>
  <tr>
  <td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>
  </tr>
  <tr>
  <td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>
  </tr>
  <tr>
  <td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>
  </tr>
  <tr>
  <td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>
  </tr>
  <tr>
  <td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>
  </tr>
  <tr>
  <td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>
  </tr>
  <tr>
  <td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>
  </tr>
  <tr>
  <td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>
  </tr>
  <tr>
  <td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>
  </tr>
  </table>
  </div>
  

    <!--<script type="text/javascript" src="gridster/jquery-1.7.2.min.js"></script>-->
<script src="gridster/jquery.gridster.js" type="text/javascript" charset="utf-8"></script>


    <script type="text/javascript">

      var gridster;

      $(function(){

        var log = document.getElementById('log');

        gridster = $(".gridster ul").gridster({
          widget_base_dimensions: [50, 50],
          widget_margins: [5, 5],
          
		  max_cols: 20,
          resize: {
            enabled: true,
			max_size: [20, 18]
          }
        }).data('gridster');


      });
	  
	  var comptador_files, comptador_columnes;
	  var comptador;
	  //Eliminar element
	  $(document).on( "dblclick", ".gridster .delete-button", function() {
		  var gridster = $(".gridster ul").gridster().data('gridster');
		  gridster.remove_widget($(this).parent());
	  });
	  
	  //Afegir gràfica de linies
	  $(document).on("click", "#accordian .add-button-linies", function() {
		  var gridster = $(".gridster ul").gridster().data('gridster');     
		    var num_linies = document.querySelectorAll('[id^=linies]').length/2;
	  	  gridster.add_widget('<li class="gs_w" id="linies_'+num_linies+'"><div class="delete-button container" style="width:100%"><center><span id="linies_text_'+num_linies+'">Gr&agrave;fic comparador '+num_linies+'</span></center></div></li>', 8, 4);
	  });
	  
	  	//Afegir accelerador
	  $(document).on("click", "#accordian .add-button-accelerador", function() {
		  var gridster = $(".gridster ul").gridster().data('gridster');     
		  var num_acc = document.querySelectorAll('[id^=accelerador]').length/2;
	  	  gridster.add_widget('<li class="" id="accelerador_'+num_acc+'"><div class="delete-button container" style="width:100%"><center><span id="accelerador_text_'+num_acc+'">Gr&agrave;fic accelerador '+num_acc+'</span></center></div></li>', 6, 4);
	  });
	  
	  	//Afegir accelerador amb selector
	  $(document).on("click", "#accordian .add-button-accelerador-selector", function() {
		  var gridster = $(".gridster ul").gridster().data('gridster');     
		  var num_acc = document.querySelectorAll('[id^=accelerador]').length/2;
	  	  gridster.add_widget('<li class="" id="accelerador_'+num_acc+'"><div class="delete-button container" style="width:100%"><center><span id="accelerador_text_'+num_acc+'">Gr&agrave;fic accelerador '+num_acc+'</span></center></div></li>', 6, 5);
	  });
	  
	  //Afegir gràfic de formatge
	  $(document).on("click", "#accordian .add-button-formatge", function() {
		  var gridster = $(".gridster ul").gridster().data('gridster');   
		  var num_formatge = document.querySelectorAll('[id^=formatge]').length/2;   
	  	  gridster.add_widget('<li class="gs_w" id="formatge_'+num_formatge+'"><div class="delete-button container" style="width:100%"><center><span id="formatge_text_'+num_formatge+'">Gr&agrave;fic de formatge '+num_formatge+'</span></center></div></li>', 6, 4);
	  });
	  
	  //Afegir gràfic donut
	  $(document).on("click", "#accordian .add-button-donut", function() {
		  var gridster = $(".gridster ul").gridster().data('gridster');   
		  var num_donut = document.querySelectorAll('[id^=donut]').length/2;   
	  	  gridster.add_widget('<li class="gs_w" id="donut_'+num_donut+'"><div class="delete-button container" style="width:100%"><center><span id="donut_text_'+num_donut+'">Gr&agrave;fic donut '+num_donut+'</span></center></div></li>', 6, 4);
	  });
	  
	  //Afegir gràfic combinat
	  $(document).on("click", "#accordian .add-button-combinat", function() {
		  var gridster = $(".gridster ul").gridster().data('gridster');   
		  var num_combinat = document.querySelectorAll('[id^=combinat]').length/2;   
	  	  gridster.add_widget('<li class="gs_w" id="combinat_'+num_combinat+'"><div class="delete-button container" style="width:100%"><center><span id="combinat_text_'+num_combinat+'">Gr&agrave;fic l&iacute;nia/Barra/Col '+num_combinat+'</span></center></div></li>', 6, 4);
	  });
	  
	  //Afegir gràfic de candeles
	  $(document).on("click", "#accordian .add-button-candeles", function() {
		  var gridster = $(".gridster ul").gridster().data('gridster');   
		  var num_candeles = document.querySelectorAll('[id^=candeles]').length/2;   
	  	  gridster.add_widget('<li class="gs_w" id="candeles_'+num_candeles+'"><div class="delete-button container" style="width:100%"><center><span id="candeles_text_'+num_candeles+'">Gr&agrave;fic de candeles '+num_candeles+'</span></center></div></li>', 6, 4);
	  });
	  
	  //Afegir gràfic de rosa
	  $(document).on("click", "#accordian .add-button-rosa", function() {
		  var gridster = $(".gridster ul").gridster().data('gridster');   
		  var num_rosa = document.querySelectorAll('[id^=rosa]').length/2;   
	  	  gridster.add_widget('<li class="gs_w" id="rosa_'+num_rosa+'"><div class="delete-button container" style="width:100%"><center><span id="rosa_text_'+num_rosa+'">Gr&agrave;fic de rosa '+num_rosa+'</span></center></div></li>', 6, 4);
	  });
	  
	  //Afegir gràfic de dispersió
	  $(document).on("click", "#accordian .add-button-dispersio", function() {
		  var gridster = $(".gridster ul").gridster().data('gridster');   
		  var num_dispersio = document.querySelectorAll('[id^=dispersio]').length/2;   
	  	  gridster.add_widget('<li class="gs_w" id="dispersio_'+num_dispersio+'"><div class="delete-button container" style="width:100%"><center><span id="dispersio_text_'+num_dispersio+'">Gr&agrave;fic de dispersi&oacute; '+num_dispersio+'</span></center></div></li>', 6, 4);
	  });
	  
	  //Afegir gràfic de col·locació fixa
	  $(document).on("click", "#accordian .add-button-collocacio", function() {
		  var gridster = $(".gridster ul").gridster().data('gridster');   
		  var num_collocacio = document.querySelectorAll('[id^=collocacio]').length/2;   
	  	  gridster.add_widget('<li class="gs_w" id="collocacio_'+num_collocacio+'"><div class="delete-button container" style="width:100%"><center><span id="collocacio_text_'+num_collocacio+'">Gr&agrave;fic de col&middot;locaci&oacute; fixa '+num_collocacio+'</span></center></div></li>', 6, 4);
	  });
	  
	  //Afegir mapa de municipis
	  $(document).on("click", "#accordian .add-button-municipis", function() {
		  var gridster = $(".gridster ul").gridster().data('gridster');   
		  var num_municipis = document.querySelectorAll('[id^=mapa_municipis]').length;   
	  	  gridster.add_widget('<li class="gs_w" id="mapa_municipis_'+num_municipis+'"><div class="delete-button container" style="width:100%"><center><span id="municipis_text_'+num_municipis+'">Mapa de municipis '+num_municipis+'</span></center></div></li>', 6, 4);
	  });
	  	  
	  //Afegir peu
	  $(document).on("click", "#accordian .add-button-peu", function() {
		  var gridster = $(".gridster ul").gridster().data('gridster');      
	  	  gridster.add_widget('<li class="gs_w" id="peu"><div class="delete-button container"><center><span id="peu_text">Peu</span></center></div></li>', 20, 1);
		  $('#peu').attr('data-row','16');
		  $('#peu').attr('data-col','1'); 
	  });
	  
	  //Afegir capçalera
	  $(document).on("click", "#accordian .add-button-capsalera", function() {
		  var gridster = $(".gridster ul").gridster().data('gridster');      
	  	  gridster.add_widget('<li class="gs_w" id="capsalera"><div class="delete-button container"><center>Cap&ccedil;alera</center></div></li>', 20, 1);
		  //$('#capsalera').attr('data-row','1');
		  //$('#capsalera').attr('data-col','1'); 
	  });
	  
	   //Afegir cercle valor
	  $(document).on("click", "#accordian .add-button-marcador_cercle", function() {
		  var gridster = $(".gridster ul").gridster().data('gridster');  
		  var num_marcador = document.querySelectorAll('[id^=marcador]').length/2;    
	  	  gridster.add_widget('<li class="gs_w" id="marcador_'+num_marcador+'"><div class="delete-button container"><center><span id="marcador_text_'+num_marcador+'">Cercle valor '+num_marcador+'</span></center></div></li>', 4, 4);
	  });
	  
	  //Afegir tecla valor
	  $(document).on("click", "#accordian .add-button-tecla", function() {
		  var gridster = $(".gridster ul").gridster().data('gridster');  
		  var num_tecla = document.querySelectorAll('[id^=tecla]').length/2;    
	  	  gridster.add_widget('<li class="gs_w" id="tecla_'+num_tecla+'"><div class="delete-button container"><center><span id="tecla_text_'+num_tecla+'">Tecla valor '+num_tecla+'</span></center></div></li>', 4, 2);
	  });
	  
	  //Afegir taula
	  $(document).on("click", "#accordian .add-button-taula", function() {
		  var gridster = $(".gridster ul").gridster().data('gridster');    
		  var num_taula = document.querySelectorAll('[id^=taula]').length/2;  
	  	  gridster.add_widget('<li class="gs_w" id="taula_'+num_taula+'"><div class="delete-button container"><center><span id="taula_text_'+num_taula+'">Taula/Text '+num_taula+'</span></center></div></li>', 4, 4);
	  });

/*jQuery time*/
$(document).ready(function(){
	$("#accordian li").click(function(){
	
		//slide up all the link lists
		$("#accordian ul ul").slideUp();
		//slide down the link list below the h3 clicked - only if its closed
		if(!$(this).next().is(":visible"))
		{
			$(this).next().slideDown();
		}
	})
})

function popupCenter(url, title, w, h) {
	var left = (screen.width/2)-(w/2);
	var top = (screen.height/2)-(h/2);
	return window.open(url, title, 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=no, copyhistory=no, width='+(w+20)+', height='+h+', top='+top+', left='+left);
} 
    </script>


<script type="text/javascript" src="js/html2canvas.js"></script>
<script type="text/javascript" src="js/jquery.plugin.html2canvas.js"></script>

</div>
<form method="POST" enctype="multipart/form-data" action="save.php" id="myForm" target="_blank">
	<input type="hidden" name="img_val" id="img_val" value="" />
</form>
<!--
<div style="position:absolute; right:20px; top:0px"><input class="file-upload" type="submit" value="Imatge >>" onClick="capture();"/></div>
<div style="position:absolute; left:20px; top:0px"><input class="file-upload" type="submit" value="<< Tornar" onClick="javascript:window.location.href='example_02_change_theme.php'" /></div>-->
					
<script type="text/javascript">
	function capture() {
		$('#target').html2canvas({
			onrendered: function (canvas) {
                //Set hidden field's value to image data (base-64 string)
				$('#img_val').val(canvas.toDataURL("image/png"));
                //Submit the form manually
				document.getElementById("myForm").submit();
			}
		});
	}
	
var url;
    

$("#marcar")
  .click(function() {
 <?php 
 	for($i=0;$i<4;$i++){
		
 	echo '
	var posicio_x_linies_'.$i.' = 	$(\'#linies_'.$i.'\').attr(\'data-col\')-1;  
	var posicio_y_linies_'.$i.' = 	$(\'#linies_'.$i.'\').attr(\'data-row\')-1; 
	var files_linies_'.$i.' = 		$(\'#linies_'.$i.'\').attr(\'data-sizey\'); 
	var columnes_linies_'.$i.' = 		$(\'#linies_'.$i.'\').attr(\'data-sizex\');  
	$("#linies_text_'.$i.'").html("Gr&agrave;fic de l&iacute;nies '.$i.'<br> <span style=\'font-size:13px\'>posici&oacute; x: "+posicio_x_linies_'.$i.' + \' - posici&oacute; y: \' + posicio_y_linies_'.$i.' + \' - files: \' + files_linies_'.$i.' + \' - columnes: \' + columnes_linies_'.$i.' + \'</span>\');
	var posicio_x_accelerador_'.$i.' = 	$(\'#accelerador_'.$i.'\').attr(\'data-col\')-1;  
	var posicio_y_accelerador_'.$i.' = 	$(\'#accelerador_'.$i.'\').attr(\'data-row\')-1; 
	var files_accelerador_'.$i.' = 		$(\'#accelerador_'.$i.'\').attr(\'data-sizey\'); 
	var columnes_accelerador_'.$i.' = 		$(\'#accelerador_'.$i.'\').attr(\'data-sizex\');  
	$("#accelerador_text_'.$i.'").html("Gr&agrave;fic accelerador '.$i.'<br> <span style=\'font-size:13px\'>posici&oacute; x: "+posicio_x_accelerador_'.$i.' + \' - posici&oacute; y: \' + posicio_y_accelerador_'.$i.' + \' - files: \' + files_accelerador_'.$i.' + \' - columnes: \' + columnes_accelerador_'.$i.' + \'</span>\');
	var posicio_x_formatge_'.$i.' = 	$(\'#formatge_'.$i.'\').attr(\'data-col\')-1;  
	var posicio_y_formatge_'.$i.' = 	$(\'#formatge_'.$i.'\').attr(\'data-row\')-1; 
	var files_formatge_'.$i.' = 		$(\'#formatge_'.$i.'\').attr(\'data-sizey\'); 
	var columnes_formatge_'.$i.' = 	$(\'#formatge_'.$i.'\').attr(\'data-sizex\');  
	$("#formatge_text_'.$i.'").html("Gr&agrave;fic formatge '.$i.'<br> <span style=\'font-size:13px\'>posici&oacute; x: "+posicio_x_formatge_'.$i.' + \' - posici&oacute; y: \' + posicio_y_formatge_'.$i.' + \' - files: \' + files_formatge_'.$i.' + \' - columnes: \' + columnes_formatge_'.$i.' + \'</span>\');
	
	var posicio_x_donut_'.$i.' = 	$(\'#donut_'.$i.'\').attr(\'data-col\')-1;  
	var posicio_y_donut_'.$i.' = 	$(\'#donut_'.$i.'\').attr(\'data-row\')-1; 
	var files_donut_'.$i.' = 		$(\'#donut_'.$i.'\').attr(\'data-sizey\'); 
	var columnes_donut_'.$i.' = 	$(\'#donut_'.$i.'\').attr(\'data-sizex\');  
	$("#donut_text_'.$i.'").html("Gr&agrave;fic donut '.$i.'<br> <span style=\'font-size:13px\'>posici&oacute; x: "+posicio_x_donut_'.$i.' + \' - posici&oacute; y: \' + posicio_y_donut_'.$i.' + \' - files: \' + files_donut_'.$i.' + \' - columnes: \' + columnes_donut_'.$i.' + \'</span>\');
	
	var posicio_x_combinat_'.$i.' = 	$(\'#combinat_'.$i.'\').attr(\'data-col\')-1;  
	var posicio_y_combinat_'.$i.' = 	$(\'#combinat_'.$i.'\').attr(\'data-row\')-1; 
	var files_combinat_'.$i.' = 		$(\'#combinat_'.$i.'\').attr(\'data-sizey\'); 
	var columnes_combinat_'.$i.' = 	$(\'#combinat_'.$i.'\').attr(\'data-sizex\');  
	$("#combinat_text_'.$i.'").html("Gr&agrave;fic L&iacute;nia/Barra/Col '.$i.'<br> <span style=\'font-size:13px\'>posici&oacute; x: "+posicio_x_combinat_'.$i.' + \' - posici&oacute; y: \' + posicio_y_combinat_'.$i.' + \' - files: \' + files_combinat_'.$i.' + \' - columnes: \' + columnes_combinat_'.$i.' + \'</span>\');
	
	var posicio_x_candeles_'.$i.' = 	$(\'#candeles_'.$i.'\').attr(\'data-col\')-1;  
	var posicio_y_candeles_'.$i.' = 	$(\'#candeles_'.$i.'\').attr(\'data-row\')-1; 
	var files_candeles_'.$i.' = 		$(\'#candeles_'.$i.'\').attr(\'data-sizey\'); 
	var columnes_candeles_'.$i.' = 	$(\'#candeles_'.$i.'\').attr(\'data-sizex\');  
	$("#candeles_text_'.$i.'").html("Gr&agrave;fic de candeles '.$i.'<br> <span style=\'font-size:13px\'>posici&oacute; x: "+posicio_x_candeles_'.$i.' + \' - posici&oacute; y: \' + posicio_y_candeles_'.$i.' + \' - files: \' + files_candeles_'.$i.' + \' - columnes: \' + columnes_candeles_'.$i.' + \'</span>\');
	
	var posicio_x_rosa_'.$i.' = 	$(\'#rosa_'.$i.'\').attr(\'data-col\')-1;  
	var posicio_y_rosa_'.$i.' = 	$(\'#rosa_'.$i.'\').attr(\'data-row\')-1; 
	var files_rosa_'.$i.' = 		$(\'#rosa_'.$i.'\').attr(\'data-sizey\'); 
	var columnes_rosa_'.$i.' = 	$(\'#rosa_'.$i.'\').attr(\'data-sizex\');  
	$("#rosa_text_'.$i.'").html("Gr&agrave;fic de rosa '.$i.'<br> <span style=\'font-size:13px\'>posici&oacute; x: "+posicio_x_rosa_'.$i.' + \' - posici&oacute; y: \' + posicio_y_rosa_'.$i.' + \' - files: \' + files_rosa_'.$i.' + \' - columnes: \' + columnes_rosa_'.$i.' + \'</span>\');
	
	var posicio_x_dispersio_'.$i.' = 	$(\'#dispersio_'.$i.'\').attr(\'data-col\')-1;  
	var posicio_y_dispersio_'.$i.' = 	$(\'#dispersio_'.$i.'\').attr(\'data-row\')-1; 
	var files_dispersio_'.$i.' = 		$(\'#dispersio_'.$i.'\').attr(\'data-sizey\'); 
	var columnes_dispersio_'.$i.' = 	$(\'#dispersio_'.$i.'\').attr(\'data-sizex\');  
	$("#dispersio_text_'.$i.'").html("Gr&agrave;fic de dispersi&oacute; '.$i.'<br> <span style=\'font-size:13px\'>posici&oacute; x: "+posicio_x_dispersio_'.$i.' + \' - posici&oacute; y: \' + posicio_y_dispersio_'.$i.' + \' - files: \' + files_dispersio_'.$i.' + \' - columnes: \' + columnes_dispersio_'.$i.' + \'</span>\');
	
	var posicio_x_collocacio_'.$i.' = 	$(\'#collocacio_'.$i.'\').attr(\'data-col\')-1;  
	var posicio_y_collocacio_'.$i.' = 	$(\'#collocacio_'.$i.'\').attr(\'data-row\')-1; 
	var files_collocacio_'.$i.' = 		$(\'#collocacio_'.$i.'\').attr(\'data-sizey\'); 
	var columnes_collocacio_'.$i.' = 	$(\'#collocacio_'.$i.'\').attr(\'data-sizex\');  
	$("#collocacio_text_'.$i.'").html("Gr&agrave;fic de col&middot;locaci&oacute; fixa '.$i.'<br> <span style=\'font-size:13px\'>posici&oacute; x: "+posicio_x_collocacio_'.$i.' + \' - posici&oacute; y: \' + posicio_y_collocacio_'.$i.' + \' - files: \' + files_collocacio_'.$i.' + \' - columnes: \' + columnes_collocacio_'.$i.' + \'</span>\');
	
	var posicio_x_municipis_'.$i.' = 	$(\'#mapa_municipis_'.$i.'\').attr(\'data-col\')-1;  
	var posicio_y_municipis_'.$i.' = 	$(\'#mapa_municipis_'.$i.'\').attr(\'data-row\')-1; 
	var files_municipis_'.$i.' = 		$(\'#mapa_municipis_'.$i.'\').attr(\'data-sizey\'); 
	var columnes_municipis_'.$i.' = 	$(\'#mapa_municipis_'.$i.'\').attr(\'data-sizex\');  
	$("#municipis_text_'.$i.'").html("Mapa '.$i.'<br> <span style=\'font-size:13px\'>posici&oacute; x: "+posicio_x_municipis_'.$i.' + \' - posici&oacute; y: \' + posicio_y_municipis_'.$i.' + \' - files: \' + files_municipis_'.$i.' + \' - columnes: \' + columnes_municipis_'.$i.' + \'</span>\');
	
	var posicio_x_marcador_'.$i.' = 	$(\'#marcador_'.$i.'\').attr(\'data-col\')-1;  
	var posicio_y_marcador_'.$i.' = 	$(\'#marcador_'.$i.'\').attr(\'data-row\')-1; 
	var files_marcador_'.$i.' = 		$(\'#marcador_'.$i.'\').attr(\'data-sizey\'); 
	var columnes_marcador_'.$i.' = 	$(\'#marcador_'.$i.'\').attr(\'data-sizex\');  
	$("#marcador_text_'.$i.'").html("Cercle valor '.$i.'<br> <span style=\'font-size:13px\'>posici&oacute; x: "+posicio_x_marcador_'.$i.' + \' - posici&oacute; y: \' + posicio_y_marcador_'.$i.' + \' - files: \' + files_marcador_'.$i.' + \' - columnes: \' + columnes_marcador_'.$i.' + \'</span>\');
	var posicio_x_tecla_'.$i.' = 	$(\'#tecla_'.$i.'\').attr(\'data-col\')-1;  
	var posicio_y_tecla_'.$i.' = 	$(\'#tecla_'.$i.'\').attr(\'data-row\')-1; 
	var files_tecla_'.$i.' = 		$(\'#tecla_'.$i.'\').attr(\'data-sizey\'); 
	var columnes_tecla_'.$i.' = 	$(\'#tecla_'.$i.'\').attr(\'data-sizex\');  
	$("#tecla_text_'.$i.'").html("Tecla valor '.$i.'<br> <span style=\'font-size:13px\'>posici&oacute; x: "+posicio_x_tecla_'.$i.' + \' - posici&oacute; y: \' + posicio_y_tecla_'.$i.' + \' - files: \' + files_tecla_'.$i.' + \' - columnes: \' + columnes_tecla_'.$i.' + \'</span>\');
	var posicio_x_taula_'.$i.' = 	$(\'#taula_'.$i.'\').attr(\'data-col\')-1;  
	var posicio_y_taula_'.$i.' = 	$(\'#taula_'.$i.'\').attr(\'data-row\')-1; 
	var files_taula_'.$i.' = 		$(\'#taula_'.$i.'\').attr(\'data-sizey\'); 
	var columnes_taula_'.$i.' = 	$(\'#taula_'.$i.'\').attr(\'data-sizex\');  
	$("#taula_text_'.$i.'").html("Taula '.$i.'<br> <span style=\'font-size:13px\'>posici&oacute; x: "+posicio_x_taula_'.$i.' + \' - posici&oacute; y: \' + posicio_y_taula_'.$i.' + \' - files: \' + files_taula_'.$i.' + \' - columnes: \' + columnes_taula_'.$i.' + \'</span>\');
	
	
	';
	}
	
	echo '
	var posicio_x_peu = 	$(\'#peu\').attr(\'data-col\')-1;  
	var posicio_y_peu = 	$(\'#peu\').attr(\'data-row\')-1; 
	var files_peu = 		$(\'#peu\').attr(\'data-sizey\'); 
	var columnes_peu = 	$(\'#peu\').attr(\'data-sizex\');  
	$("#peu_text").html("Peu<br> <span style=\'font-size:13px\'>posici&oacute; x: "+posicio_x_peu + \' - posici&oacute; y: \' + posicio_y_peu + \' - files: \' + files_peu + \' - columnes: \' + columnes_peu + \'</span>\');';
	
	echo '
	var files_capsalera = 		$(\'#capsalera\').attr(\'data-sizey\'); 
	var columnes_capsalera = 	$(\'#capsalera\').attr(\'data-sizex\'); ';
	echo 'url="http://www.impulsabalears.org/imonitor/example/example_02_change_theme.php?action=form&enviar_dash=ok";';
	//echo 'window.location.href=url';	
	

	echo 'var variables_url, total_files, total_columnes;';
	$text_variables;
	for($i=0;$i<4;$i++){
	
	$text_variables .='"&posicio_x_linies_'.$i.'="+posicio_x_linies_'.$i.'+"&posicio_y_linies_'.$i.'="+posicio_y_linies_'.$i.'+"&files_linies_'.$i.'="+files_linies_'.$i.'+"&columnes_linies_'.$i.'="+columnes_linies_'.$i.'+"&posicio_x_accelerador_'.$i.'="+posicio_x_accelerador_'.$i.'+"&posicio_y_accelerador_'.$i.'="+posicio_y_accelerador_'.$i.'+"&files_accelerador_'.$i.'="+files_accelerador_'.$i.'+"&columnes_accelerador_'.$i.'="+columnes_accelerador_'.$i.'+"&posicio_x_formatge_'.$i.'="+posicio_x_formatge_'.$i.'+"&posicio_y_formatge_'.$i.'="+posicio_y_formatge_'.$i.'+"&files_formatge_'.$i.'="+files_formatge_'.$i.'+"&columnes_formatge_'.$i.'="+columnes_formatge_'.$i.'+"&posicio_x_donut_'.$i.'="+posicio_x_donut_'.$i.'+"&posicio_y_donut_'.$i.'="+posicio_y_donut_'.$i.'+"&files_donut_'.$i.'="+files_donut_'.$i.'+"&columnes_donut_'.$i.'="+columnes_donut_'.$i.'+"&posicio_x_combinat_'.$i.'="+posicio_x_combinat_'.$i.'+"&posicio_y_combinat_'.$i.'="+posicio_y_combinat_'.$i.'+"&files_combinat_'.$i.'="+files_combinat_'.$i.'+"&columnes_combinat_'.$i.'="+columnes_combinat_'.$i.'+"&posicio_x_candeles_'.$i.'="+posicio_x_candeles_'.$i.'+"&posicio_y_candeles_'.$i.'="+posicio_y_candeles_'.$i.'+"&files_candeles_'.$i.'="+files_candeles_'.$i.'+"&columnes_candeles_'.$i.'="+columnes_candeles_'.$i.'+"&posicio_x_rosa_'.$i.'="+posicio_x_rosa_'.$i.'+"&posicio_y_rosa_'.$i.'="+posicio_y_rosa_'.$i.'+"&files_rosa_'.$i.'="+files_rosa_'.$i.'+"&columnes_rosa_'.$i.'="+columnes_rosa_'.$i.'+"&posicio_x_dispersio_'.$i.'="+posicio_x_dispersio_'.$i.'+"&posicio_y_dispersio_'.$i.'="+posicio_y_dispersio_'.$i.'+"&files_dispersio_'.$i.'="+files_dispersio_'.$i.'+"&columnes_dispersio_'.$i.'="+columnes_dispersio_'.$i.'+"&posicio_x_collocacio_'.$i.'="+posicio_x_collocacio_'.$i.'+"&posicio_y_collocacio_'.$i.'="+posicio_y_collocacio_'.$i.'+"&files_collocacio_'.$i.'="+files_collocacio_'.$i.'+"&columnes_collocacio_'.$i.'="+columnes_collocacio_'.$i.'+"&posicio_x_municipis_'.$i.'="+posicio_x_municipis_'.$i.'+"&posicio_y_municipis_'.$i.'="+posicio_y_municipis_'.$i.'+"&files_municipis_'.$i.'="+files_municipis_'.$i.'+"&columnes_municipis_'.$i.'="+columnes_municipis_'.$i.'+"&posicio_x_marcador_'.$i.'="+posicio_x_marcador_'.$i.'+"&posicio_y_marcador_'.$i.'="+posicio_y_marcador_'.$i.'+"&files_marcador_'.$i.'="+files_marcador_'.$i.'+"&columnes_marcador_'.$i.'="+columnes_marcador_'.$i.'+"&posicio_x_tecla_'.$i.'="+posicio_x_tecla_'.$i.'+"&posicio_y_tecla_'.$i.'="+posicio_y_tecla_'.$i.'+"&files_tecla_'.$i.'="+files_tecla_'.$i.'+"&columnes_tecla_'.$i.'="+columnes_tecla_'.$i.'+"&posicio_x_taula_'.$i.'="+posicio_x_taula_'.$i.'+"&posicio_y_taula_'.$i.'="+posicio_y_taula_'.$i.'+"&files_taula_'.$i.'="+files_taula_'.$i.'+"&columnes_taula_'.$i.'="+columnes_taula_'.$i.'+';

	echo 'var total_files_'.$i.' = 0;';
	echo ' if ( files_linies_'.$i.' != undefined ){ total_files_'.$i.' = total_files_'.$i.' + (Number(files_linies_'.$i.')*Number(columnes_linies_'.$i.'))} if ( files_accelerador_'.$i.' != undefined ){ total_files_'.$i.' = total_files_'.$i.' + (Number(files_accelerador_'.$i.')*Number(columnes_accelerador_'.$i.'))} if ( files_formatge_'.$i.' != undefined ){ total_files_'.$i.' = total_files_'.$i.' + (Number(files_formatge_'.$i.')*Number(columnes_formatge_'.$i.'))} if ( files_donut_'.$i.' != undefined ){ total_files_'.$i.' = total_files_'.$i.' + (Number(files_donut_'.$i.')*Number(columnes_donut_'.$i.'))} if ( files_combinat_'.$i.' != undefined ){ total_files_'.$i.' = total_files_'.$i.' + (Number(files_combinat_'.$i.')*Number(columnes_combinat_'.$i.'))} if ( files_candeles_'.$i.' != undefined ){ total_files_'.$i.' = total_files_'.$i.' + (Number(files_candeles_'.$i.')*Number(columnes_candeles_'.$i.'))} if ( files_rosa_'.$i.' != undefined ){ total_files_'.$i.' = total_files_'.$i.' + (Number(files_rosa_'.$i.')*Number(columnes_rosa_'.$i.'))} if ( files_dispersio_'.$i.' != undefined ){ total_files_'.$i.' = total_files_'.$i.' + (Number(files_dispersio_'.$i.')*Number(columnes_dispersio_'.$i.'))} if ( files_collocacio_'.$i.' != undefined ){ total_files_'.$i.' = total_files_'.$i.' + (Number(files_collocacio_'.$i.')*Number(columnes_collocacio_'.$i.'))} if ( files_municipis_'.$i.' != undefined ){ total_files_'.$i.' = total_files_'.$i.' + (Number(files_municipis_'.$i.')*Number(columnes_municipis_'.$i.'))} if ( files_marcador_'.$i.' != undefined ){ total_files_'.$i.' = total_files_'.$i.' + (Number(files_marcador_'.$i.')*Number(columnes_marcador_'.$i.'))} if ( files_tecla_'.$i.' != undefined ){ total_files_'.$i.' = total_files_'.$i.' + (Number(files_tecla_'.$i.')*Number(columnes_tecla_'.$i.'))} if ( files_taula_'.$i.' != undefined ){ total_files_'.$i.' = total_files_'.$i.' + (Number(files_taula_'.$i.')*Number(columnes_taula_'.$i.')) }';
	
	
	
	
	}
	$array_antic = array('undefined','NaN');
	$array_nou = array('','');

	$text_variables = str_replace($array_antic, $array_nou, $text_variables);
	echo 'variables_url ='.substr($text_variables,0,-1).';';
	echo 'var total_graella = Number(total_files_0) + Number(total_files_1) + Number(total_files_2) + Number(total_files_3);';
	echo 'var total_peu = Number(files_peu)*Number(columnes_peu);';
	//echo 'alert("Graella: "+total_graella+" Peu: "+total_peu);';
	echo 'if((total_graella==260 && total_peu==40) || (total_graella==280 && total_peu==20)){
			window.location.href=url+variables_url;
		}else{
			alert(total_files_0 + "///"+total_files_1+"///"+total_files_2+"///"+total_files_3);
			alert("ATENCIÓ! La graella no està ben configurada.");
		}';
	//echo 'alert(url+variables_url);';
	//echo 'window.location.href=url+variables_url';
?>

  });
 
 $('li').click(function(e){

    // Cancel the default action
    e.preventDefault();
});

$("#validar").hover(function(){
    $(this).css("background-color", "#ffa101");
    }, function(){
    $(this).css("background-color", "#ccc");
});
$("#tornar").hover(function(){
    $(this).css("background-color", "#ffa101");
    }, function(){
    $(this).css("background-color", "#ccc");
});


</script>


</body>
</html>
