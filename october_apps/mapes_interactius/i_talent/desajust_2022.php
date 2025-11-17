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
		  window.location.href = "desajust_2022.php?tab="+value;
	   }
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
	box-shadow: 0px 0px 4px 4px #ccc;
	padding:10px;
	text-align:center;
}
			
		</style>
    
    
</head>
	<body>
    <div style="position:absolute; top:20px; left:50px;z-index:1000;">
               <b style="font-weight:bold"> Desajuste laboral:</b> <input onClick="javascript:valueselect('laboral')" type="radio" name="size" value="laboral" id="laboral" <?php if ($tab=='laboral' || empty($tab)){ echo 'checked'; }?>  /><label for="small">Total</label>
    </div>   
    <div style="position:absolute; top:20px; right:40px;z-index:1000;">
        <b style="font-weight:bold">Desajuste en cualificaciones: </b>
        <input onClick="javascript:valueselect('total')" type="radio" name="size" value="total" id="total" <?php if ($tab == 'total'){ echo 'checked';}?> /><label for="medium">Total</label>
        &nbsp;&nbsp;&nbsp;&nbsp;<input onClick="javascript:valueselect('sobre')" type="radio" name="size" value="sobre" id="sobre" <?php if ($tab == 'sobre'){ echo 'checked';}?> /><label for="large">Sobrecualificaci&oacute;n</label>
        &nbsp;&nbsp;&nbsp;&nbsp;<input onClick="javascript:valueselect('infra')" type="radio" name="size" value="infra" id="infra" <?php if ($tab == 'infra'){ echo 'checked';}?> /><label for="large">Infracualificaci&oacute;n</label>
    </div>
    <div style="height:1px; border-bottom:1px solid #ccc; position:absolute; left:50px; top:50px; margin-right:50px; z-index:1000; width:94%"></div>

    
    <div id="map"></div>
 
    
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
            search: true,
            tiles_loader: true,
			cartodb_logo:false,
			scrollwheel:true,
			scrollWheelZoom:false,
			fullscreen:true,
            center: [58,27],
            zoom: 4
        });

        var sql = new cartodb.SQL({ user: 'impulsa', format: 'geojson' });
        var polygon;
		
        function showFeature(cartodb_id) {
			<?php
				if($tab=='laboral'){
					echo 'sql.execute("select * from desajust_laboral_2021 where cartodb_id = {{cartodb_id}}", {cartodb_id: cartodb_id} ).done(function(geojson) {';
				}else{
					echo 'sql.execute("select * from desajust_qualificacions_2021 where cartodb_id = {{cartodb_id}}", {cartodb_id: cartodb_id} ).done(function(geojson) {';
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
			
			if((id_capa < 84 || id_capa > 100 && id_capa != 279 && id_capa != 280 && id_capa != 301)){
				document.getElementById("informacio").style.display = \'none\';
				
			}
			
			if((id_capa > 84 && id_capa < 101) || id_capa == 279 || id_capa == 280 || id_capa == 301){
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
				document.getElementById("ambborde").style.borderBottom = \'1px solid #ffa101\';
			}
			
			
			
          });';
			}else if($tab=='total'){
				echo 'layer.on(\'featureClick\', function(e, pos, latlng, data) {
            showFeature(data.cartodb_id);
			id_capa = data.cartodb_id;
			
			if(id_capa == 98){
				//document.getElementById("enllas").innerHTML = \'<a href="https://impulsabalears.org/index.php/recursos/i-herramientas/i-talento/inadecuaci%C3%B3n" target="_parent" style="color:#fff">&iquest;Deseas profundizar en la capacidad de ajuste del mercado laboral de Balears?</a>\';
				document.getElementById("enllas1").style.display = \'block\';
				document.getElementById("informacio").style.display = \'block\';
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
			
			
			
			
			if((id_capa > 84 && id_capa < 101) || id_capa == 279 || id_capa == 280 || id_capa == 301){
				document.getElementById("valors_cc_aa1").style.display = \'block\';
			}else{
				document.getElementById("valors_cc_aa1").style.display = \'none\';
			}
			
			
			
			
          });';
			}else if($tab=='sobre'){
				echo 'layer.on(\'featureClick\', function(e, pos, latlng, data) {
            showFeature(data.cartodb_id);
			id_capa = data.cartodb_id;
			
			if(id_capa == 98){
				//document.getElementById("enllas").innerHTML = \'<a href="https://impulsabalears.org/index.php/recursos/i-herramientas/i-talento/inadecuaci%C3%B3n" target="_parent" style="color:#fff">&iquest;Deseas profundizar en la capacidad de ajuste del mercado laboral de Balears?</a>\';
				document.getElementById("enllas1").style.display = \'block\';
				document.getElementById("informacio").style.display = \'block\';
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
			
			
			
			
			if((id_capa > 84 && id_capa < 101) || id_capa == 279 || id_capa == 280 || id_capa == 301){
				document.getElementById("valors_cc_aa1").style.display = \'block\';
			}else{
				document.getElementById("valors_cc_aa1").style.display = \'none\';
			}
			
			
			
			
          });';
			}else if($tab=='infra'){
				echo 'layer.on(\'featureClick\', function(e, pos, latlng, data) {
            showFeature(data.cartodb_id);
			id_capa = data.cartodb_id;
			
			if(id_capa == 98){
				//document.getElementById("enllas").innerHTML = \'<a href="https://impulsabalears.org/index.php/recursos/i-herramientas/i-talento/inadecuaci%C3%B3n" target="_parent" style="color:#fff">&iquest;Deseas profundizar en la capacidad de ajuste del mercado laboral de Balears?</a>\';
				document.getElementById("enllas1").style.display = \'block\';
				document.getElementById("informacio").style.display = \'block\';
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
			
			
			
			
			if((id_capa > 84 && id_capa < 101) || id_capa == 279 || id_capa == 280 || id_capa == 301){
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
			echo '<div id="informacio" style="width:380px; position:absolute; top:110px; right:5px; display:none;">
              		<div style="width:96%; padding:10px; color:#444; font-weight:bold;">
                    	<center><span id="titol"></span></center>
                    </div>
                    
                        
                        <div style="width:96%; background-color:#fff; padding:10px; border-bottom:1px solid #444; float:left;">
                            <span style="float:left; color:#ffa101; margin-right:15px">Indicador de desajuste laboral</span>
                            <span style="float:right;" id="desajust"></span>
                        </div>
                        <div id="valors_cc_aa1">
                            <div style="width:96%; background-color:#fff; padding:10px; border-bottom:1px solid #444; float:left;">
                                <span style="float:left; color:#ffa101">&bull; Segmento profesional alto</span>
                                <span style="float:right;" id="alto1"></span>
                            </div>
                            <div style="width:96%; background-color:#fff; padding:10px; border-bottom:1px solid #444; float:left;">
                                <span style="float:left; color:#ffa101">&bull; Segmento profesional medio</span>
                                <span style="float:right;" id="medio1"></span>
                            </div>
                            
                            <div style="width:96%; background-color:#fff; border-bottom:0px solid #ffa101; padding:10px; float:left;" id="ambborde">
                                <span style="float:left; color:#ffa101" >&bull; Segmento profesional bajo</span>
                                <span style="float:right;" id="bajo1"></span>
                            </div>
                        </div>
                        
                        <div style="width:96%; padding:10px; float:left;" id="enllas1">
                            <!--<span style="float:left; color:#fff"><a href="https://impulsabalears.org/index.php/recursos/i-herramientas/i-talento/escasez" target="_parent" style="color:#fff">&iquest;Deseas profundizar en la capacidad de ajuste del mercado laboral de Balears?</a>
                            </span>-->
                            
                        </div>

				</div>';
		}else{
			echo '<div id="informacio" style="width:360px; position:absolute; top:70px; right:5px; display:none">
              		<div style="width:96%;  padding:10px; color:#444; font-weight:bold;">
                    	<center><span id="titol"></span></center>
                    </div>
    
					<div style="width:96%; background-color:#fff; padding:10px; float:left;">
						<span style="float:left; color:#ffa101; width: 250px;text-align: left;">Indicador de desajuste en cualificaciones</span>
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
                    <div class="legend-title">Indicador de desajuste laboral</div>
                        <ul>
                            <li class="min">+</li>
                            <li class="max">-</li>
                            <li class="graph count_315">
                                <div class="colors">
                                    <div class="quartile" style="background-color:#444"></div>
                                    <div class="quartile" style="background-color:#c7c7c7"></div>
                                    <div class="quartile" style="background-color:#ffdea1"></div>
                                    <div class="quartile" style="background-color:#ffa101"></div>
                                    <div class="quartile" style="background-color:#ff6c00"></div>
                                </div>        
                            </li>
                        
                        
                        </ul>
                    <br>
                    <center>
                    
                    	Espa&ntilde;a: 117,1% | UE-27: 105,1%
                    
                    </center>
                    
        		</div>
   		</div>
	</div>
<?php }else{?>
	<div class="cartodb-legend-stack" style="display: block;">
        	<div class="cartodb-legend wrapper" style="display: block;">
                <div class="cartodb-legend choropleth">	
                    <div class="legend-title">Indicador de desajuste en cualificaciones</div>
                        <ul>
                            <li class="min">+</li>
                            <li class="max">-</li>
                            <li class="graph count_315">
                                <div class="colors">
                                    <div class="quartile" style="background-color:#444"></div>
                                    <div class="quartile" style="background-color:#c7c7c7"></div>
                                    <div class="quartile" style="background-color:#ffdea1"></div>
                                    <div class="quartile" style="background-color:#ffa101"></div>
                                    <div class="quartile" style="background-color:#ff6c00"></div>
                                </div>        
                            </li>
                        
                        
                        </ul>
                    <br>
                    <center>
                    	<?php
							if($tab=='total'){
								echo 'Espa&ntilde;a: 45,9% | UE-27: 37,1%';
							}else if($tab=='sobre'){
								echo 'Espa&ntilde;a: 19,6% | UE-27: 11,9%';
							}else if($tab=='infra'){
								echo 'Espa&ntilde;a: 26,3% | UE-27: 25,1%';
							}
						?>
                    	
                    
                    </center>
                    
        		</div>
   		</div>
	</div>



<?php } ?>

	</body>
</html>