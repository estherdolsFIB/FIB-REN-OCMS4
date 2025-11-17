<?php
$tab =  $_GET['tab'];
//require_once('config.php');
/*$conexion = mysql_connect(DB_HOST, DB_USER, DB_PASSWORD);
mysql_select_db(DB_DATABASE);*/

function eliminar_accents($string) { 
	return str_replace( array('á','à','é','è','í','ï','ó','ò','ú','ü'), array('a','a','e','e','i','i','o','o','u','u'), $string); 
}

$array_id=array('0','1','2','3','4','5','6','7','8','9','10','11','12','13','14','15','16','17','18','19','20','21','22');
$array_id_sectors=array('4','6','23','24','25','26','5','7','8','9','10','11','12','13','14','15','16','17','18','19','20','21','22');
$array_nom_sectors=array('AGRICULTURA, GANADERÍA, SILVICULTURA Y PESCA','INDUSTRIA','Industria extractiva','Industria manufacturera','Suministro energético','Suministro de agua, saneamiento y reciclaje','CONSTRUCCIÓN','SERVICIOS','Comercio y reparaciones','Transporte y almacenaje','Alojamiento y restauración','Información y comunicaciones','Act. financieras y de seguros','Act. inmobiliarias','Act. profesionales, científicas y técnicas','Act. administrativas y auxiliares','Adm. pública, defensa y seguridad social','Educación','Sanidad y servicios sociales','Act. artísticas, recreativas y de entretenimiento','Otros servicios','Act. de los hogares (servicios domésticos y autoproducción)','Act. de organizaciones y organismos extraterritoriales');
if(empty($tab)){

	$tab = 'laboral';
}else{
	$tab = $_GET['tab'];
}

?>

<!DOCTYPE html>
<html lang="en" class="no-js">
	<head>
	<meta name="viewport" content="initial-scale=1.0, user-scalable=no" />
    <meta http-equiv="content-type" content="text/html; charset=UTF-8"/>
    <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" />
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
    
    <script type="text/javascript">
	   function valueselect(sel) {
	   		
		  //var value = sel.options[sel.selectedIndex].value;
		  var value = sel;
		  window.location.href = "desajust_ca_2024.php?tab="+value;
	   }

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
    <link rel="stylesheet" type="text/css" href="../css/component.css" />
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
	<body>
    <!--<div style="position:absolute; top:20px; left:50px;z-index:1000;">
               <b style="font-weight:bold"> Desajust laboral:</b> <input onClick="javascript:valueselect('laboral')" type="radio" name="size" value="laboral" id="laboral" <?php if ($tab=='laboral' || empty($tab)){ echo 'checked'; }?>  /><label for="small">Total</label>
    </div>   
    <div style="position:absolute; top:20px; right:40px;z-index:1000;">
        <b style="font-weight:bold">Desajust en qualificacions: </b>
        <input onClick="javascript:valueselect('total')" type="radio" name="size" value="total" id="total" <?php if ($tab == 'total'){ echo 'checked';}?> /><label for="medium">Total</label>
        &nbsp;&nbsp;&nbsp;&nbsp;<input onClick="javascript:valueselect('sobre')" type="radio" name="size" value="sobre" id="sobre" <?php if ($tab == 'sobre'){ echo 'checked';}?> /><label for="large">Sobrequalificaci&oacute;</label>
        &nbsp;&nbsp;&nbsp;&nbsp;<input onClick="javascript:valueselect('infra')" type="radio" name="size" value="infra" id="infra" <?php if ($tab == 'infra'){ echo 'checked';}?> /><label for="large">Infraqualificaci&oacute;</label>
    </div>
    <div style="height:1px; border-bottom:1px dashed #ccc; position:absolute; left:50px; top:50px; margin-right:50px; z-index:1000; width:94%"></div>

    
    <div id="map"></div>-->
	<div style="font-weight: 600 !important;">Indicador de desajust laboral</div>
<div id="filtre_apas" style="padding-top: 0px !important; z-index:1000">
	<div class="apa-filtre eje-color">
		<label>
			<input type="checkbox" name="apas_list" value="laboral" onClick="javascript:valueselect('laboral')" <?php if ($tab=='laboral' || empty($tab)){ echo 'checked'; }?>>
			<span>Total</span>
		</label>
	</div>           
 </div><br/><br/><br/>
<div style="font-weight: 600 !important;">Indicador de desajust en qualificacions</div>
<div id="filtre_axes" style="padding-top: 0px !important; z-index:1000">
	<div class="apa-filtre apa-color">
		<label>
			<input type="checkbox" name="apas_list" value="total" onClick="javascript:valueselect('total')" <?php if ($tab == 'total'){ echo 'checked';}?>>
			<span>Total</span>
		</label>
	</div>      
	<div class="apa-filtre apa-color">
		<label>
			<input type="checkbox" name="apas_list" value="infra" onClick="javascript:valueselect('infra')" <?php if ($tab == 'infra'){ echo 'checked';}?> >
			<span>Infraqualificació</span>
		</label>
	</div> 
	<div class="apa-filtre apa-color">
		<label>
			<input type="checkbox" name="apas_list" value="sobre" onClick="javascript:valueselect('sobre')" <?php if ($tab == 'sobre'){ echo 'checked';}?> >
			<span>Sobrequalificació</span>
		</label>
	</div>      
</div>
<div id="map" style="margin-top:160px;"></div>
    
    <!-- include cartodb.js library -->
    <script src="../js/cartodb.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
    <script>
		var id_capa;
      function main() {

        var map = new L.Map('map', {
			shareable: false,
            title: false,
            description: true,
            search: false,
            tiles_loader: true,
			zoomControl: true,
			cartodb_logo:false,
			scrollwheel:false,
			fullscreen:true,
            center: [50,27],
            zoom: 4
        });

        var sql = new cartodb.SQL({ user: 'impulsa', format: 'geojson' });
        var polygon;
		
        function showFeature(cartodb_id) {
			<?php
				if($tab=='laboral'){
					echo 'sql.execute("select * from desajust_laboral_2024 where cartodb_id = {{cartodb_id}}", {cartodb_id: cartodb_id} ).done(function(geojson) {';
				}else{
					echo 'sql.execute("select * from desajust_qualificacions_2024 where cartodb_id = {{cartodb_id}}", {cartodb_id: cartodb_id} ).done(function(geojson) {';
				}
			?>
          
            if (polygon) {
              map.removeLayer(polygon);
            }
            polygon = L.geoJson(geojson, { 
              style: {
                color: "#000",
                fillColor: "#fff",
                weight: 2,
                opacity: 0.15
              }
            }).addTo(map);
          });
        }

        L.tileLayer('', {
          attribution: 'Stamen'
        }).addTo(map);
<?php
	if($tab=='laboral'){
		echo 'cartodb.createLayer(map, \'https://impulsa.carto.com/api/v2/viz/7795ae1d-9a13-42f2-bad3-cbad1566418e/viz.json\', { infowindow: true, https: true })';
	}else if($tab=='total'){
		echo 'cartodb.createLayer(map, \'https://impulsa.carto.com/api/v2/viz/3cbb8256-6f61-4dc2-b868-0fbe44044976/viz.json\', { infowindow: true, https: true })';
	}else if($tab=='sobre'){
		echo 'cartodb.createLayer(map, \'https://impulsa.carto.com/api/v2/viz/e657a512-be87-4bd7-83b8-0781ffeff384/viz.json\', { infowindow: true, https: true })';
	}else if($tab=='infra'){
		echo 'cartodb.createLayer(map, \'https://impulsa.carto.com/api/v2/viz/859efc43-8a06-4466-8fc3-44a0bf39cb3a/viz.json\', { infowindow: true, https: true })';
	}
?>
        
         .addTo(map)
         .on('done', function(layer) {

          layer.setInteraction(true);
	
		<?php
			if($tab=='laboral'){
				echo ' layer.on(\'featureClick\', function(e, pos, latlng, data) {
            showFeature(data.cartodb_id);
			id_capa = data.cartodb_id;
			nuts = data.nuts.substr(0,2);
			document.getElementById("titol").innerHTML = data.nom_cast;
			if(data.idl_2014 == \'n,d,\'){
				document.getElementById("desajust").innerHTML = data.idl_2014.replace(\'n,d,\',\'n.d.\');
			}else{
				document.getElementById("desajust").innerHTML = data.idl_2014 + \'\';
			}
			document.getElementById("alto1").innerHTML = data.alt_2014 + \'%\';
			document.getElementById("medio1").innerHTML = data.mitja_2014 + \'%\';
			document.getElementById("bajo1").innerHTML = data.baix_2014 + \'%\';
			document.getElementById("informacio").style.display = \'block\';
			
			//if((id_capa < 84 || id_capa > 100 && id_capa != 279 && id_capa != 280 && id_capa != 301)){
			if (nuts!="ES") {
				document.getElementById("informacio").style.display = \'none\';
				
			}
			
			//if((id_capa > 32 && id_capa < 43) || (id_capa > 16 && id_capa < 20) || id_capa == 3 || id_capa == 4 || id_capa == 8 || id_capa == 11 || id_capa == 9){
			if (nuts=="ES") {
				document.getElementById("valors_cc_aa1").style.display = \'block\';
			}else{
				document.getElementById("valors_cc_aa1").style.display = \'none\';
			}
			if(data.nom_cast == \'Balears\'){
				//document.getElementById("enllas").innerHTML = \'<a href="https://impulsabalears.org/index.php/recursos/i-herramientas/i-talento/inadecuaci%C3%B3n" target="_parent" style="color:#fff">&iquest;Deseas profundizar en la capacidad de ajuste del mercado laboral de Balears?</a>\';
				document.getElementById("enllas1").style.display = \'block\';
				document.getElementById("ambborde").style.border = \'none\';
			}else{
				document.getElementById("enllas1").style.display = \'none\';
				document.getElementById("ambborde").style.borderBottom = \'1px dashed #ffa101\';
			}
			
			
			
          });';
			}else if($tab=='total'){
				echo 'layer.on(\'featureClick\', function(e, pos, latlng, data) {
            showFeature(data.cartodb_id);
			id_capa = data.cartodb_id;
			nuts = data.nuts.substr(0,2);
			
			if(data.nuts == "ES53"){
				//document.getElementById("enllas").innerHTML = \'<a href="https://impulsabalears.org/index.php/recursos/i-herramientas/i-talento/inadecuaci%C3%B3n" target="_parent" style="color:#fff">&iquest;Deseas profundizar en la capacidad de ajuste del mercado laboral de Balears?</a>\';
				document.getElementById("enllas1").style.display = \'block\';
				//document.getElementById("informacio").style.display = \'block\';
			}else{
				document.getElementById("enllas1").style.display = \'none\';
				document.getElementById("informacio").style.display = \'none\';
			}
			document.getElementById("titol").innerHTML = data.nom_cast;
			if(data.idl_2014 == \'n,d,\'){
				document.getElementById("desajust").innerHTML = data.total_2014.replace(\'n,d,\',\'n.d.\');
			}else{
				document.getElementById("desajust").innerHTML = data.total_2014 + \'\';
			}
			document.getElementById("alto1").innerHTML = data.alt_2014 + \'\';
			document.getElementById("medio1").innerHTML = data.mitja_2014 + \'\';
			document.getElementById("bajo1").innerHTML = data.baix_2014 + \'\';
			
			
			
			
			//if((id_capa > 84 && id_capa < 101) || id_capa == 279 || id_capa == 280 || id_capa == 301){
			if (nuts == "ES") {
				document.getElementById("valors_cc_aa1").style.display = \'block\';
			}else{
				document.getElementById("valors_cc_aa1").style.display = \'none\';
			}
			
			
			
			
          });';
			}else if($tab=='sobre'){
				echo 'layer.on(\'featureClick\', function(e, pos, latlng, data) {
            showFeature(data.cartodb_id);
			id_capa = data.cartodb_id;
			nuts = data.nuts.substr(0,2);
			
			//if(id_capa == 98){
			if(data.nuts == "ES53"){
				//document.getElementById("enllas").innerHTML = \'<a href="https://impulsabalears.org/index.php/recursos/i-herramientas/i-talento/inadecuaci%C3%B3n" target="_parent" style="color:#fff">&iquest;Deseas profundizar en la capacidad de ajuste del mercado laboral de Balears?</a>\';
				document.getElementById("enllas1").style.display = \'block\';
				//document.getElementById("informacio").style.display = \'block\';
			}else{
				document.getElementById("enllas1").style.display = \'none\';
				document.getElementById("informacio").style.display = \'none\';
			}
			document.getElementById("titol").innerHTML = data.nom_cast;
			if(data.idl_2014 == \'n,d,\'){
				document.getElementById("desajust").innerHTML = data.sobre_2014.replace(\'n,d,\',\'n.d.\');
			}else{
				document.getElementById("desajust").innerHTML = data.sobre_2014 + \'\';
			}
			document.getElementById("alto1").innerHTML = data.alt_2014 + \'\';
			document.getElementById("medio1").innerHTML = data.mitja_2014 + \'\';
			document.getElementById("bajo1").innerHTML = data.baix_2014 + \'\';
			
			
			
			
			//if((id_capa > 84 && id_capa < 101) || id_capa == 279 || id_capa == 280 || id_capa == 301){
			if (nuts == "ES") {
				document.getElementById("valors_cc_aa1").style.display = \'block\';
			}else{
				document.getElementById("valors_cc_aa1").style.display = \'none\';
			}
			
			
			
			
          });';
			}else if($tab=='infra'){
				echo 'layer.on(\'featureClick\', function(e, pos, latlng, data) {
            showFeature(data.cartodb_id);
			id_capa = data.cartodb_id;
			nuts = data.nuts.substr(0,2);
			
			//if(id_capa == 98){
			if(data.nuts == "ES53"){
				//document.getElementById("enllas").innerHTML = \'<a href="https://impulsabalears.org/index.php/recursos/i-herramientas/i-talento/inadecuaci%C3%B3n" target="_parent" style="color:#fff">&iquest;Deseas profundizar en la capacidad de ajuste del mercado laboral de Balears?</a>\';
				document.getElementById("enllas1").style.display = \'block\';
				//document.getElementById("informacio").style.display = \'block\';
			}else{
				document.getElementById("enllas1").style.display = \'none\';
				document.getElementById("informacio").style.display = \'none\';
			}
			document.getElementById("titol").innerHTML = data.nom_cast;
			if(data.idl_2014 == \'n,d,\'){
				document.getElementById("desajust").innerHTML = data.infra_2014.replace(\'n,d,\',\'n.d.\');
			}else{
				document.getElementById("desajust").innerHTML = data.infra_2014 + \'\';
			}
			document.getElementById("alto1").innerHTML = data.alt_2014 + \'\';
			document.getElementById("medio1").innerHTML = data.mitja_2014 + \'\';
			document.getElementById("bajo1").innerHTML = data.baix_2014 + \'\';
			
			
			
			
			//if((id_capa > 84 && id_capa < 101) || id_capa == 279 || id_capa == 280 || id_capa == 301){
			if (nuts == "ES") {
				document.getElementById("valors_cc_aa1").style.display = \'block\';
			}else{
				document.getElementById("valors_cc_aa1").style.display = \'none\';
			}
			
			
			
			
          });';
			}
		?>
          

        }).on('error', function() {
          cartodb.log.log("Ha ocurrido un error.");
        });
      }

      // you could use $(window).load(main);
      window.onload = main;
	  
    </script>
    
    <?php
		if($tab == 'laboral'){
			echo '<div id="informacio" style="width:380px; position:absolute; top:150px; right:5px; display:none;">
              		<div style="width:96%; padding:15px; color:#444; font-weight:bold; background-color:#cd5b1c; color:#fff">
                    	<center><span id="titol"></span></center>
                    </div>
                    
                        
					<div style="width:96%; margin-top:8px; margin-bottom:8px; padding:15px; float:left; background-color:#444; color:#fff">
						<span style="float:left; margin-right:15px">Indicador de desajust laboral</span>
						<span style="float:right;" id="desajust"></span>
					</div>
					<div id="valors_cc_aa1" style="color:#444; margin-top:8px;">
						<div style="width:96%; padding:15px; float:left;background-color:#dedede; ">
							<span style="float:left; ">Segment professional alt</span>
							<span style="float:right;" id="alto1"></span>
						</div>
						<div style="width:96%; padding:15px; float:left;background-color:#dedede; ">
							<span style="float:left; ">Segment professional mitjà</span>
							<span style="float:right;" id="medio1"></span>
						</div>
						
						<div style="width:96%; padding:15px; float:left;background-color:#dedede; " id="ambborde">
							<span style="float:left;" >Segment professional baix</span>
							<span style="float:right;" id="bajo1"></span>
						</div>
					</div>
				</div>';
		}else{
			echo '<div id="informacio" style="width:360px; position:absolute; top:70px; right:5px; display:none">
              		<div style="width:96%;  padding:10px; color:#444; font-weight:bold;">
                    	<center><span id="titol"></span></center>
                    </div>
    
					<div style="width:96%; background-color:#fff; padding:10px; float:left;">
						<span style="float:left; color:#ffa101; width: 250px;text-align: left;">Indicador de desajust en qualificacions</span>
						<span style="float:right;" id="desajust"></span>
					</div>
					
					
					<div style="width:96%; padding:10px; float:left;" id="enllas1">
						<!--<span style="float:left; color:#fff"><a href="https://impulsabalears.org/index.php/recursos/i-herramientas/i-talento/inadecuaci%C3%B3n" target="_parent" style="color:#fff">&iquest;Deseas profundizar en la estructura de cualificaciones de Balears?</a>
						</span>-->
						
					</div>
                        
                        
                       
      				</div>';
		}
	?>
    


<?php if($tab == 'laboral'){?>
        <div class="cartodb-legend-stack" style="display: block;">
        	<div class="cartodb-legend wrapper" style="display: block;">
                <div class="cartodb-legend choropleth">	
                    <div class="legend-title">Indicador de desajust laboral</div>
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
                    
					Espanya: 113,6% | UE-27: 103,6%
                    
                    </center>
                    
        		</div>
   		</div>
	</div>
<?php }else{?>
	<div class="cartodb-legend-stack" style="display: block;">
        	<div class="cartodb-legend wrapper" style="display: block;">
                <div class="cartodb-legend choropleth">	
                    <div class="legend-title">Indicador de desajust en qualificacions</div>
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
                    	<?php
							if($tab=='total'){
								echo 'Espanya: 45,8% | UE-27: 37,3%';
							}else if($tab=='sobre'){
								echo 'Espanya: 19,6% | UE-27: 12,1%';
							}else if($tab=='infra'){
								echo 'Espanya: 26,2% | UE-27: 25,1%';
							}
						?>
                    	
                    
                    </center>
                    
        		</div>
   		</div>
	</div>



<?php } ?>

	</body>
</html>