<?php
$sector =  $_GET['sector'];
$id =  $_GET['id'];
//require_once('config.php');
/*$conexion = mysql_connect(DB_HOST, DB_USER, DB_PASSWORD);
mysql_select_db(DB_DATABASE);*/

function eliminar_accents($string) { 
	return str_replace( array('á','à','é','è','í','ï','ó','ò','ú','ü'), array('a','a','e','e','i','i','o','o','u','u'), $string); 
}

$array_id=array('0','1','2','3','4','5','6','7','8','9','10','11');
$array_id_sector=array('4','6','24','5','7','8','11','12','13','14','16','19');
$array_id_esp=array('ind_esp_agr','ind_esp_ind','ind_esp_ind_man','ind_esp_con','ind_esp_ser','ind_esp_com','ind_esp_inf','ind_esp_act_fin','ind_esp_act_imm','ind_esp_act_pro','ind_esp_adm','ind_esp_art');
$array_id_pes=array('pes_agr','pes_ind','pes_ind_man','pes_con','pes_ser','pes_com','pes_inf','pes_act_fin','pes_imm','pes_act_pro','pes_adm','pes_art');
$array_nom_sectors=array('AGRICULTURA, GANADERÍA, SILVICULTURA Y PESCA','INDUSTRIA','Industria manufacturera','CONSTRUCCIÓN','SERVICIOS','Comercio, transporte, alojamiento y restauración','Información y comunicaciones','Act. financieras y de seguros','Act. inmobiliarias','Act. profesionales, científicas y técnicas; Act. administrativas y auxiliares','Adm. pública, defensa y seguridad social; Educación; Sanidad y servicios sociales','Act. artísticas, recreativas y de entretenimiento; Otros servicios; Act. de los hogares (servicios domésticos y autoproducción); Act. de organizaciones y organismos extraterritoriales');

$array_id_bolla=array(1,22,3,6,23,7,10,11,12,13,15,18);
if(empty($id)){

	$id = '0';
}else{
	$id = $_GET['id'];
}

if($sector==4){
	$id=0;
}else if($sector==6){
	$id=1;
}else if($sector==24){
	$id=2;
}else if($sector==5){
	$id=3;
}else if($sector==7){
	$id=4;
}else if($sector==8 || $sector==9 || $sector==10){
	$id=5;
}else if($sector==11){
	$id=6;
}else if($sector==12){
	$id=7;
}else if($sector==13){
	$id=8;
}else if($sector==14 || $sector==15){
	$id=9;
}else if($sector==16 || $sector==17 || $sector==18){
	$id=10;
}else if($sector>=19 && $sector<24){
	$id=11;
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
	   		
		  var value = sel.options[sel.selectedIndex].value;
		  //var value = sel;
		  window.location.href = "interregional_europa_2024.php?id="+value;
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
		/*font-size:14px;*/
		}
		a{
		text-decoration:none;
		}
		a:hover{
			text-decoration:underline;
		}
		
		
			
		</style>

    <link rel="stylesheet" href="../css/datatables.css" />
  <script src="https://cdn.datatables.net/1.10.5/js/jquery.dataTables.min.js"></script>


  <style type="text/css">
    /*table style from http://codepen.io/mastastealth/pen/BHJLb*/
    table { 
      color: #333;
      font-family: Inter,Arial,sans-serif;
      font-size: 14px;
      width: 100%;
      /* Table reset stuff */
      border-collapse: collapse; border-spacing: 0; 
    }
   
    tr:not(:last-child) {
		background: #fff; text-align: left; border-bottom:1px solid #444; padding:8px; width:80%;
	}
	tr td:last-child {
    	background: #fff; text-align: right; padding:8px; width:19%;
	}
	
	#cartodb_table_pes tr:last-child{
		border-bottom:none;
	}
	  /* Close Button */

[class*='close-'] {
  color: #555;
	font-size: 13px;
  position: absolute;
  right: 26px;
  text-decoration: none;
  top: 27px;
  padding-left: 2px;
  padding-right: 2px;
  padding-top: 0px;
}

.close-classic:after {
  content: 'X'; /* ANSI X letter */
}

.close-thin:after {
  content: '×'; /* UTF-8 symbol */
}

.close-thik:after {
  content: '✖';  /*UTF-8 symbol */
  font-weight: bold;
}



#informacio {
   /*font-size: 13px;*/
	font-family: Inter,Arial,sans-serif;
	box-shadow: 0px 0px 4px 4px #ccc;
}

  </style>

  <script type="text/javascript">
  
	  var id_capa
	  var ind_esp_capa;
	  var pes_capa;

  </script>
    
</head>
	<body>
    <div id="selector" style="z-index:1000; position:absolute; top:0px; right:10px; width:380px">
    <form id="form1" name="form1" style="margin:10px;"><label>Sector: </label> 
        <select id="enterprisebox" onChange="javascript:valueselect(this)" style="width:100%; font-family: Inter,Arial,sans-serif;" >
        <option id="0">Seleccione uno</option>
        <?php
        for($i=0;$i<count($array_id); $i++){

            
            if($id==$array_id[$i]){
                echo "<option value='".$array_id[$i]."' selected>".$array_nom_sectors[$i]."</option>";
            }else{
				echo "<option value='".$array_id[$i]."'>".$array_nom_sectors[$i]."</option>";
			}
   		 }
            
        ?>
        </select>
    </form>
	</div>

    
    <div id="map"></div>
 
    
    <!-- include cartodb.js library -->
    <script src="../js/cartodb.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
    <script>
	
	
	function addCursorInteraction(layer) {
        var hovers = [];
        layer.bind('featureOver', function(e, latlon, pxPos, data, layer) {
          hovers[layer] = 1;
          if(_.any(hovers)) {
            $('#map').css('cursor', 'pointer');
          }
        });
        layer.bind('featureOut', function(m, layer) {
          hovers[layer] = 0;
          if(!_.any(hovers)) {
            $('#map').css('cursor', 'auto');
          }
        });
      }
		//$('#informacio').datatable();
	  
		var id_capa;
		var VAB;
      function main() {

        var map = new L.Map('map', {
           shareable: false,
            title: false,
            description: true,
            search: true,
            tiles_loader: true,
			cartodb_logo:false,
			scrollwheel:true,
			fullscreen:true,
			legend:false,
            center: [58,27],
            zoom: 4,
			scrollWheelZoom:false,
			doubleClickZoom: true
        });

        var sql = new cartodb.SQL({ user: 'impulsa', format: 'geojson' });
        var polygon;
		
        function showFeature(cartodb_id) {
			<?php
				
					echo 'sql.execute("select * from interregional_europa_2024 where cartodb_id = {{cartodb_id}}", {cartodb_id: cartodb_id} ).done(function(geojson) {';
				
			?>
          
            if (polygon) {
              map.removeLayer(polygon);
            }
            polygon = L.geoJson(geojson, { 
              style: {
                color: "#000",
                fillColor: "#fff",
                weight: 2,
				cursor:'default',
                opacity: 0.15
              }
            }).addTo(map);
          });
        }

        L.tileLayer('', {
          attribution: 'Stamen'
        }).addTo(map);
		
<?php
		
		echo 'cartodb.createLayer(map, \'';
		
		if($id==0){
		//Agricultura
		echo "https://impulsa.carto.com/api/v2/viz/baf925c0-8d8a-4ef0-8ee9-12cafc3ad9c3/viz.json";
		
		}else if($id==1){
		//Industria
		echo "https://impulsa.carto.com/api/v2/viz/c04de697-e523-4ec5-a3fa-ac08be195c55/viz.json";
		
		}else if($id==2){
		//Industria manufacturera
		echo "https://impulsa.carto.com/api/v2/viz/9f389f6e-afeb-4ac0-94e7-0cf06c4958b5/viz.json";
		
		}else if($id==3){
		//Construcció
		echo "https://impulsa.carto.com/api/v2/viz/09114c08-c82b-401d-ad7e-ac70b2f02e95/viz.json";
		
		}else if($id==4){
		//Serveis
		echo "https://impulsa.carto.com/api/v2/viz/bafea6a4-3dc2-4e6f-b085-c4b1ae57ba64/viz.json";
		
		}else if($id==5){
		//Comercio y reparaciones
		echo "https://impulsa.carto.com/api/v2/viz/e033c99b-654f-4d9b-8652-39052e1f170e/viz.json";
		
		}else if($id==6){
		//Informacion y comunicaciones
		echo "https://impulsa.carto.com/api/v2/viz/5c75836f-1897-4818-ab59-b5f3e4ec9007/viz.json";
		
		}else if($id==7){
		//Act financieras
		echo "https://impulsa.carto.com/api/v2/viz/aa857616-cda9-4ce5-a2cd-305118864043/viz.json";

		}else if($id==8){
		//Act inmobiliarias
		echo "https://impulsa.carto.com/api/v2/viz/f6b48ad3-6d49-43f9-a2d3-045f83aee3b9/viz.json";
		
		}else if($id==9){
		//Act profesionales
		echo "https://impulsa.carto.com/api/v2/viz/faaba6db-f2f6-4899-bfa6-78f04641cea7/viz.json";
		
		}else if($id==10){
		//Act administrativas
		echo "https://impulsa.carto.com/api/v2/viz/48a55af1-7850-42ce-874e-3a87216a2275/viz.json";
		
		}else if($id==11){
		//Act artisticas
		echo "https://impulsa.carto.com/api/v2/viz/33acbb53-c56d-42f0-920b-38491fb9c20f/viz.json";
		
		}
		
		echo '\', { infowindow: true, https:true })';
		
	
?>
        
         .addTo(map)
         .on('done', function(layer) {

          layer.setInteraction(true);
		  layer.getSubLayer(0).setInteraction(true);
          //addCursorInteraction(layer);
	
		layer.on('featureClick', function(e, pos, latlng, data) {
		
					 var username = "impulsa"
					  var table = "interregional_europa_2024";
					  var page_len = 10;
					  //var vizjson = "https://impulsa.cartodb.com/api/v2/viz/5b969c76-9376-11e5-86c0-0e31c9be1b51/viz.json";
				
				
				
					  var headers = ['nom_cast','<?php echo $array_id_esp[$id]; ?>_2'];
					  var headers_pes = ['nom_cast','<?php echo $array_id_pes[$id]; ?>_2'];
					  var types = [];
					  var cur_off = 0;
					  var skips = ['the_geom', 'the_geom_webmercator', 'created_at', 'updated_at','cartodb_id','nuts','id','nom_cast'];
					  var rows_tot = 0;
				
					  //cartodb.createVis("map", vizjson)
				
					  var sql = cartodb.SQL({ user: username });
	  
					showFeature(data.cartodb_id);
					id_capa = data.cartodb_id;
					ind_esp_capa = data.<?php echo $array_id_esp[$id]; ?>_final.replace(".",",");
					pes_capa = data.<?php echo $array_id_pes[$id]; ?>_final.replace(".",",");
					VAB = data.<?php echo $array_id_pes[$id]; ?>_final.replace(".",",") + '%';
			
					document.getElementById("titol").innerHTML = data.nom_cast;
					document.getElementById("id_capa").innerHTML = data.cartodb_id;
					document.getElementById("indice").innerHTML = data.<?php echo $array_id_esp[$id]; ?>_final;
					
					document.getElementById("VAB").innerHTML = VAB;//VAB.replace('a','').replace('n.d.','0').toString().replace('.',',') + "%";
					document.getElementById("pes_capa").innerHTML = data.<?php echo $array_id_pes[$id]; ?>;
					document.getElementById("ind_esp_capa").innerHTML = data.<?php echo $array_id_esp[$id]; ?>;
					
					document.getElementById("informacio").style.display = 'block';
				
					
					if(data.nom_cast == 'Balears'){
						
						document.getElementById("enllas1").style.display = 'block';
					}else{
						document.getElementById("enllas1").style.display = 'none';
					}
					
					 function fillTaulaSup(remove){
					 	var indice_sup =  $('#ind_esp_capa').text().replace(',','.');
						var id_capa_cartodb_sup =  $('#id_capa').text().replace(',','.');
						 //REPLACE(REPLACE(REPLACE(ind_esp_act_pro_1,'.',','),'a',''),'n,d,','n.d.') 
					   // sql.execute("SELECT "+headers.join()+" FROM interregional_europa_2016 LIMIT "+page_len+" OFFSET "+cur_off).done(function(data) {
					  
						  sql.execute("SELECT nom_cast, REPLACE(CAST(ROUND(<?php echo $array_id_esp[$id]; ?>::numeric,3) as VARCHAR(6)),'.',',') AS <?php echo $array_id_esp[$id]; ?>_2 FROM interregional_europa_2024 WHERE <?php echo $array_id_esp[$id]; ?> > "+indice_sup+" AND cartodb_id <> "+id_capa_cartodb_sup+" ORDER BY <?php echo $array_id_esp[$id]; ?> ASC LIMIT 2").done(function(data) {
							if(remove){
							  $("#cartodb_table").find("tr:gt(0)").remove();
							}
							data.rows.map(function(r) {
								var n = $('<tr></tr>');
								for (h in headers){
								  n.append($('<td></td>').text(r[headers[h]]));
								}
							
								$('#cartodb_table').prepend(n);
							});
						});
					  }
					  
					  function fillTaulaSupPes(remove){
					 	var pes_sup =  $('#pes_capa').text().replace(',','.');
						var id_capa_cartodb_pes_sup =  $('#id_capa').text().replace(',','.');
						
					   // sql.execute("SELECT "+headers.join()+" FROM interregional_europa_2016 LIMIT "+page_len+" OFFSET "+cur_off).done(function(data) {
						  sql.execute("SELECT nom_cast, CONCAT(REPLACE(CAST(ROUND(<?php echo $array_id_pes[$id]; ?>::numeric,2) as VARCHAR(6)),'.',','),'%') AS <?php echo $array_id_pes[$id]; ?>_2 FROM interregional_europa_2024 WHERE <?php echo $array_id_pes[$id]; ?> > "+pes_sup+" AND cartodb_id <> "+id_capa_cartodb_pes_sup+" ORDER BY <?php echo $array_id_pes[$id]; ?> ASC LIMIT 2").done(function(data) {
							if(remove){
							  $("#cartodb_table_pes").find("tr:gt(0)").remove();
							}
							data.rows.map(function(r) {
								var n = $('<tr></tr>');
								for (h in headers){
								  n.append($('<td></td>').text(r[headers_pes[h]]));
								}
								
								$('#cartodb_table_pes').prepend(n);
							});
						});
					  }
					  
					  function fillRegio(remove){
								
						var id_capa_cartodb =  $('#id_capa').text().replace(',','.');
							
					   // sql.execute("SELECT "+headers.join()+" FROM interregional_europa_2016 LIMIT "+page_len+" OFFSET "+cur_off).done(function(data) {
						  sql.execute("SELECT nom_cast, REPLACE(CAST(ROUND(<?php echo $array_id_esp[$id]; ?>::numeric,3) as VARCHAR(6)),'.',',') AS <?php echo $array_id_esp[$id]; ?>_2 FROM interregional_europa_2024 WHERE cartodb_id = "+id_capa_cartodb).done(function(data) {
							if(remove){
							  $("#cartodb_table").find("tr:gt(0)").remove();
							}
							data.rows.map(function(r) {
								var n = $('<tr></tr>');
								for (h in headers){
								  n.append($('<td style="color:#ffa101"></td>').text(r[headers[h]]));
								}
								$('#cartodb_table').append(n);
							});
						});
					  }
					  
					  function fillRegioPes(remove){
								
						var id_capa_cartodb_pes =  $('#id_capa').text().replace(',','.');
							
					   // sql.execute("SELECT "+headers.join()+" FROM interregional_europa_2016 LIMIT "+page_len+" OFFSET "+cur_off).done(function(data) {
						  sql.execute("SELECT nom_cast, CONCAT(REPLACE(CAST(ROUND(<?php echo $array_id_pes[$id]; ?>::numeric,2) as VARCHAR(6)),'.',','),'%') AS <?php echo $array_id_pes[$id]; ?>_2 FROM interregional_europa_2024 WHERE cartodb_id = "+id_capa_cartodb_pes).done(function(data) {
							if(remove){
							  $("#cartodb_table_pes").find("tr:gt(0)").remove();
							}
							data.rows.map(function(r) {
								var n = $('<tr></tr>');
								for (h in headers){
								  n.append($('<td style="color:#ffa101"></td>').text(r[headers_pes[h]]));
								}
								$('#cartodb_table_pes').append(n);
							});
						});
					  }
					  
					  function fillTaulaInf(remove){
					  	var indice_inf =  $('#ind_esp_capa').text().replace(',','.');
						var id_capa_cartodb_inf =  $('#id_capa').text().replace(',','.');
						
					   // sql.execute("SELECT "+headers.join()+" FROM interregional_europa_2016 LIMIT "+page_len+" OFFSET "+cur_off).done(function(data) {
						  sql.execute("SELECT nom_cast, REPLACE(CAST(ROUND(<?php echo $array_id_esp[$id]; ?>::numeric,3) as VARCHAR(6)),'.',',') AS <?php echo $array_id_esp[$id]; ?>_2 FROM interregional_europa_2024 WHERE <?php echo $array_id_esp[$id]; ?> < "+indice_inf+" AND cartodb_id <> "+id_capa_cartodb_inf+" ORDER BY <?php echo $array_id_esp[$id]; ?> DESC LIMIT 2").done(function(data) {
							if(remove){
							  $("#cartodb_table").find("tr:gt(0)").remove();
							}
							data.rows.map(function(r) {
								var n = $('<tr></tr>');
								for (h in headers){
								  n.append($('<td></td>').text(r[headers[h]]));
								  
								}
								
								$('#cartodb_table').append(n);
							});
						});
					  }
			
					function ordre_execucio_ind() {
						  /*fillTaulaSup(false);
						  fillRegio(false);
						  fillTaulaInf(false);*/
						$.when($.when(fillTaulaSup(false)).then(fillRegio(false))).then(fillTaulaInf(false));
					  }
		
					  //sql.execute("SELECT count(*) c FROM "+table+"").done(function(data) {
					  sql.execute("SELECT count(*) c FROM "+table+"").done(function(data) {
						rows_tot = data.rows[0].c;
						//sql.execute("SELECT * FROM "+table+" LIMIT 0").done(function(data) {
						sql.execute("SELECT * FROM "+table+" LIMIT 0").done(function(data) {
							var n = $('<tr></tr>');
							for (i in data.fields){
							  if (skips.indexOf(i) == -1){
								//headers.push(i);
					
								types.push(data.fields[i].type);
								n.append($('<th></th>').text(i));
							  }
							}
						   // $('#cartodb_table').append(n);
						   $("#cartodb_table").empty();
							ordre_execucio_ind();
							
						});
					  });
					  
					  
					  function fillTaulaInfPes(remove){
					  	var pes_inf =  $('#pes_capa').text().replace(',','.');
						var id_capa_cartodb_pes_inf =  $('#id_capa').text().replace(',','.');
						
					   // sql.execute("SELECT "+headers.join()+" FROM interregional_europa_2016 LIMIT "+page_len+" OFFSET "+cur_off).done(function(data) {
						  sql.execute("SELECT nom_cast, CONCAT(REPLACE(CAST(ROUND(<?php echo $array_id_pes[$id]; ?>::numeric,2) as VARCHAR(6)),'.',','),'%') AS <?php echo $array_id_pes[$id]; ?>_2 FROM interregional_europa_2024 WHERE <?php echo $array_id_pes[$id]; ?> < "+pes_inf+" AND cartodb_id <> "+id_capa_cartodb_pes_inf+" ORDER BY <?php echo $array_id_pes[$id]; ?> DESC LIMIT 2").done(function(data) {
							if(remove){
							  $("#cartodb_table_pes").find("tr:gt(0)").remove();
							}
							data.rows.map(function(r) {
								var n = $('<tr></tr>');
								for (h in headers_pes){
							
								  n.append($('<td></td>').text(r[headers_pes[h]]));
								  
								}
								
								$('#cartodb_table_pes').append(n);
							});
						});
					  }
				
					  function ordre_execucio_pes() {
						 /* fillTaulaSupPes(false);
						  fillRegioPes(false);
						  fillTaulaInfPes(false);*/
						  $.when($.when(fillTaulaSupPes(false)).then(fillRegioPes(false))).then(fillTaulaInfPes(false));
					  }
		
					  //sql.execute("SELECT count(*) c FROM "+table+"").done(function(data) {
					  sql.execute("SELECT count(*) c FROM "+table+"").done(function(data) {
						rows_tot = data.rows[0].c;
						//sql.execute("SELECT * FROM "+table+" LIMIT 0").done(function(data) {
						sql.execute("SELECT * FROM "+table+" LIMIT 0").done(function(data) {
							var n = $('<tr></tr>');
							for (i in data.fields){
							  if (skips.indexOf(i) == -1){
								//headers.push(i);
					
								types.push(data.fields[i].type);
								n.append($('<th></th>').text(i));
							  }
							}
						   // $('#cartodb_table').append(n);
						   $("#cartodb_table_pes").empty();
							ordre_execucio_pes();
							
						});
					  });
							
							
		});
          

        }).on('error', function() {
          cartodb.log.log("Ha ocurrido un error.");
        });
      }

      // you could use $(window).load(main);
      window.onload = main;
	  
    </script>
    
    <div id="informacio" style="width:360px; border:1px solid #ccc; padding:20px; position:absolute; top:80px; right:20px; display:none; background-color:#ffffff; z-index:1000">
		<div style="width:100%;  padding:10px; color:#444; font-weight:bold">
			<button class="close-thik" onClick="document.getElementById('informacio').style.display='none';"></button>
			<center><span id="titol" style="font-size:15px; font-weight:bold;"></span><span id="id_capa" style=" display:none"></span><span id="pes_capa" style=" display:none"></span><span id="ind_esp_capa" style=" display:none"></span></center>
		</div>         
		<div style="width:100%; background-color:#fff; padding:10px; border-bottom:1px solid #444; float:left;">
			<span style="float:left; margin-right:15px">&Iacute;ndice de especializaci&oacute;n</span>
			<span style="float:right;" id="indice"></span>
		</div>

			<div style="width:100%; background-color:#fff; padding:8px; float:left;">
				<span style="float:left; ">%VAB regional</span>
				<span style="float:right;" id="VAB"></span>
			</div>

		<div style="width:100%;  padding:8px; padding-top:20px; color:#444; font-weight:bold">
			<div>&nbsp; <br></div>

			<center><span>Regiones con especializaci&oacute;n similar</span></center>
			<div style=" height:5px">&nbsp; <br></div>
		</div>


		<table id="cartodb_table" cellspacing="0" width="100%"></table>

		<div style="width:100%; padding:10px; color:#444; font-weight:bold;">
			<center><span>Regiones con peso sobre su estructura productiva similar</span></center>
		</div>

		<table id="cartodb_table_pes" cellspacing="0" width="100%"></table>
		<div id="enllas1" style=" margin-top:0px;"> 
			<!--<div style="width:100%; background-color:#ffa101; padding:10px; float:left;" id="enllas1">
			<span style="float:left; color:#fff"><a href="http://www.impulsabalears.org/index.php/recursos/i-herramientas/i-especializaci%C3%B3n/resultados-infografias?infografia=72&bolla=<?php echo ($array_id_bolla[$id]); ?>" target="_parent" style="color:#fff">&iquest;Deseas profundizar en la estructura productiva de Balears?</a>
			</span>

			</div>
			<div style="width:100%; background-color:#ffa101; padding:10px; float:left; margin-top:2px">
				<span style=" color:#fff">&iquest;Deseas localizar la actividad de este sector en Balears?</span><br><br>
				<span style="float:left; color:#fff"><a href="http://www.impulsabalears.org/index.php/mapas-interactivos-y-especializacion-islas?sector=<?php echo ($array_id_sector[$id]); ?>" target="_parent" style="color:#fff">&bull; Por isla</a>
				</span>
				<br>
				<span style="float:left; color:#fff"><a href="http://www.impulsabalears.org/index.php/recursos/i-herramientas/i-especializaci%C3%B3n/mapas-interactivos-i-especializacion?sector=<?php echo ($array_id_sector[$id]); ?>" target="_parent" style="color:#fff">&bull; Por municipio</a>
				</span>
			</div>-->
		</div>

		
		<div style="width:100%; color:#444; font-size:11px;">
			<br/><span>* Datos relativos al ejercicio 2021</span>
		</div>
</div>    



        <div class="cartodb-legend-stack" style="display: block; width: 220px;">
        	<div class="cartodb-legend wrapper" style="display: block; ">
                <div class="cartodb-legend choropleth">	
                    <div class="legend-title">&Iacute;ndice de especializaci&oacute;n</div>
                        <ul>
							<table style="border-collapse: inherit; border-spacing: 0;width: 195px;">
								<tr>
									<td style="text-align: center; width: 20px;">
										<li class="min" style="font-size:30px; position:relative; top:0px; text-align: center">
											-
										</li>
									</td>
									<td>
										<li class="graph count_315">
											<div class="colors">
												<div class="quartile" style="background-color:#444"></div>
												<div class="quartile" style="background-color:#c7c7c7"></div>
												<div class="quartile" style="background-color:#ffdea1"></div>
												<div class="quartile" style="background-color:#ffa101"></div>
												<div class="quartile" style="background-color:#ff6c00"></div>
											</div>        
										</li>
									</td>
									<td style="text-align: center; width: 30px;">
										<li class="min" style="font-size:30px; position:relative; top:0px; text-align: center">
											+
										</li>
									</td>
								</tr>
                        	</table>
                        
                        </ul>
                   
                    
        		</div>
   		</div>
	</div>


	</body>
</html>