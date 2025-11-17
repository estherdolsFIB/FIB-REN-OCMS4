<?php 
$filtre = -1;
if (!empty($_GET["filtre"])) $filtre = $_GET["filtre"];
?>

<!DOCTYPE html>
<html lang="en" class="no-js">
	<head>		
		<meta name="viewport" content="initial-scale=1.0, user-scalable=no" />
		<meta http-equiv="content-type" content="text/html; charset=UTF-8"/>
		<link href='https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap' rel='stylesheet' type='text/css'>
		<link rel="stylesheet" type="text/css" href="../css/component.css" />
		<link rel="stylesheet" href="../css/cartodb.css" />  <!-- include cartodb.js CSS library -->
		<link rel="stylesheet" href="//libs.cartocdn.com/cartodb.js/v3/themes/css/cartodb.css" />
		<!-- include cartodb.js library -->
		<script src="//libs.cartocdn.com/cartodb.js/v3/cartodb.js"></script>
		<script src="//code.jquery.com/jquery-2.1.1.min.js"></script>
		<script src="//cdn.datatables.net/1.10.1/js/jquery.dataTables.js"></script>
		<script src="//ajax.googleapis.com/ajax/libs/jqueryui/1.11.0/jquery-ui.min.js"></script>
		<style type="text/css">
		.cartodb-popup.v2:before {
		display:none;
		}
		.cartodb-searchbox:before {
		box-shadow: none;
		-webkit-box-shadow: none;
		-moz-box-shadow: none;
		}
		div.cartodb-legend-stack {
			box-shadow:none;
			border:1px solid #444;
			width:250px;
			bottom: 20px;
			right: 13px;
		}
		div.cartodb-legend.choropleth ul{
		min-width:100px;
		}

		/*CARTODB CLICK POPUP*/
		div.cartodb-popup-content-wrapper h4{
			font-family: Inter,Arial,sans-serif;
			font-size: 11px;
			font-weight: normal;
			color:#ffa101;
		}
		div.cartodb-popup-content-wrapper p{
			font-family: Inter,Arial,sans-serif;
			font-size: 12px;
			font-weight: normal;
			color:#444;
		}
		div.cartodb-popup.v2 a.cartodb-popup-close-button:before, div.cartodb-popup.v2 a.cartodb-popup-close-button:after {
			background: #ffa101;
		}


		/*CARTODB HOVER POPUP*/
		div.dark h4{
			font-family: Inter,Arial,sans-serif;
			font-size: 11px;
			font-weight: normal;
			margin-bottom:0px;
			padding-bottom: 0px;
		}
		div.dark p{
			margin-top:0px;
			font-family: Inter,Arial,sans-serif;
			font-size: 12px;
			font-weight: normal;
		}
			
			/* set styles to the div element with id= box */
      #box{
        position: absolute;
        top: 200px;
        left: 20px;
        width: 200px;
        height: 170px;
        opacity: 0.9;
        padding: 5px 10px 5px 10px;
        border-radius: 25px;
        background-color: #FFF;
        color: #fdb462;

      }
      /* set styles to the <h4> tag of the element with id= box */
      #box h4{
        font-style: italic;
      }
      /* set styles to the <p> tag of the element with id= box */
      #box p{
        text-align: center;
        font-size: 18px;
        color:red;

      }
			.bullet {
				border-radius: 0px !important;
				width: 12px !important;
				height: 12px !important;
				border: 0px !important;
			}
		.cartodb-logo{
			display:none!important;
		}
			
			div.cartodb-legend ul li {
				font-weight: normal !important;
				text-transform: none !important;
				font-size: 12px !important;
				font-family:  Inter,Arial,sans-serif !important;
			}
			
			.chosen-container .chosen-drop {
				border-bottom: 0;
				border-top: 1px solid #aaa;
				top: auto;
				bottom: 40px;
			}
		</style>
		
		<script type="text/javascript">
			$('document').ready(function () {
				var mapa_per_defecte = undefined;
				var valor = "-1";
				var map = new L.Map('map', {
					zoomControl: true,
					scrollWheelZoom:false,
					center: [50,27],
					zoom: 4
				});
				
				var options = {
								 legends: true,
								 zoomControl: true,
								 cartodb_logo:false,
								 scrollwheel: false
							}

				L.tileLayer('../../img/fons_blanc.jpg', {
					attribution: 'Impulsa Baleras'
				}).addTo(map);

				cartodb.createLayer(map, 'https://impulsa.carto.com/api/v2/viz/378d2287-293d-457c-956a-8f51a3b8e969/viz.json', {https: true})
					.addTo(map)
					.on('done', function (layer) {
					mapa_per_defecte = layer;
					<?php if ($filtre == -1) { ?>	
					layer.setQuery('SELECT ict_2021.*,RANK() OVER (ORDER BY ict) AS ordre FROM ict_2021 WHERE ict IS NOT NULL');
					<?php } elseif ($filtre ==1) { ?>
					layer.setQuery('SELECT *,RANK() OVER (ORDER BY ict) AS ordre FROM ict_2021 WHERE f_ue27 = 1 AND ict IS NOT NULL');
					<?php } elseif ($filtre ==2) { ?>
					layer.setQuery('SELECT *,RANK() OVER (ORDER BY ict) AS ordre FROM ict_2021 WHERE f_esp = 1 AND ict IS NOT NULL');
					<?php } elseif ($filtre ==3) { ?>
					layer.setQuery('SELECT *,RANK() OVER (ORDER BY ict) AS ordre FROM ict_2021 WHERE f_int_tur = 1 AND ict IS NOT NULL');
					<?php } elseif ($filtre ==4) { ?>
					layer.setQuery('SELECT *,RANK() OVER (ORDER BY ict) AS ordre FROM ict_2021 WHERE f_places = 1 AND ict IS NOT NULL');
					<?php } elseif ($filtre ==5) { ?>
					layer.setQuery('SELECT *,RANK() OVER (ORDER BY ict) AS ordre FROM ict_2021 WHERE f_conect = 1 AND ict IS NOT NULL');
					<?php } ?>
					layer.setInteraction(true);
					var sublayer = layer.getSubLayer(0);
					sublayer.setInteractivity('nom_cast, ict,ordre');
					// 1- Define tootltip with createLayer
					var tooltip = layer.leafletMap.viz.addOverlay({
						type: 'tooltip',
						layer: sublayer,
						template: <?php if ($filtre==-1){ ?> $('#tooltip_template_general').html() <?php }else { ?> $('#tooltip_template').html() <?php } ?>,
						width: 600,
						position: 'bottom|right',
						fields: [{ nom_cast: 'nom_cast',ict: 'ict',ordre: 'ordre' }]
					  });				  //2- Add tooltip to map object
					  $('body').append(tooltip.render().el);
				});
				

				$('#mapControl select').change(function () {
					//redrawCartoLayer();
					document.location.href="mapes_ICT.php?idioma=<?php echo $_GET["idioma"]; ?>&filtre="+document.getElementById("filtre").value;
				});
				/*function redrawCartoLayer() {
					if (mapa_per_defecte !== undefined) {
						var baseQuery = 'SELECT * FROM ict_2018 WHERE (1 = 1)';
						var units = $('select[name="filtre"]').val();
						if (units != '') {
							var subQuery = '';
							switch (units) {
								case "1":
									subQuery = "f_ue28 = 1";
									break;
								case "2":
									subQuery = "f_esp = 1";
									break;
								case "3":
									subQuery = "f_int_tur = 1";
									break;
								case "4":
									subQuery = "f_palces = 1";
									break;
								case "5":
									subQuery = "f_conect = 1";
									break;
								case "-1":
									subQuery ="1=1";
									break;
							}

							baseQuery = baseQuery + " AND (" + subQuery + ')';
						}
						mapa_per_defecte.setQuery(baseQuery);
					}
				}*/
				
			});
		</script>
	</head>
	<body>
	   <script type="tooltip/html" id="tooltip_template_general">
	   		<div class="cartodb-tooltip-content-wrapper dark">
				<div class="cartodb-tooltip-content">
					<h4>REGIÓN / REGIÓ</h4>
					<p>{{nom_cast}}</p>
					<h4 style="text-transform:none;">i|ICT</h4>
					<p>{{ict}}<span style="font-size:8px">/315</span></p>
		   </div>
	  </script>
	   <script type="tooltip/html" id="tooltip_template">
	   		<div class="cartodb-tooltip-content-wrapper dark">
				<div class="cartodb-tooltip-content">
					<h4>REGIÓN / REGIÓ</h4>
					<p>{{nom_cast}}</p>
					<h4 style="text-transform:none;">i|ICT</h4>
					<p>{{ict}}<span style="font-size:8px">/315</span></p>
					<h4>Orden en el set competitivo / Ordre en el set competitiu</h4>
					<p>{{ordre}}<?php if ($filtre==1) echo "<span style='font-size:8px'>/207</span>"; elseif ($filtre==2) echo "<span style='font-size:8px'>/17</span>"; elseif ($filtre>=3 and $filtre<=5) echo "<span style='font-size:8px'>/25</span>"; ?></p>
		   		</div>
		   </div>
	  </script>
     <div id="map" style="z-index: -10"></div>
    <div style="z-index: 999; margin-top: 990px; font-family: Inter,Arial,sans-serif; font-size: 14px;">
		<br/>
		<form id="mapControl" class="col-3" action="">
        <div class="form-group">
            <label for="filtre" style="font-weight: 600; color:#333; font-size: 14px;"><?php if($_GET["idioma"]=="es") echo "Elige un set competitivo para Balears:"; else echo "Tria un set competitiu per les Balears:";  ?></label><br/>
			<p style="font-size: 5px;">&nbsp;</p>
			<select class="form-control" id="filtre" name="filtre" style="font-family: Inter,Arial,sans-serif; font-size: 14px; padding: 5px; border-radius: 5px; border-color: #ccc;">
				<option value="-1"><?php if($_GET["idioma"]=="es") echo "Selecciona un set competitivo"; else echo "Selecciona un set competititu";  ?></option>
				<option value disabled>&nbsp;&nbsp;&nbsp;</option>
				<option value style="color:#ffa101; font-weight: 700;" disabled><?php if($_GET["idioma"]=="es") echo "De tipo territorial:"; else echo "De tipus territorial:";  ?></option>
				<option value="1" <?php if ($filtre==1) echo "selected"; ?>>UE-27</option>
				<option value style="font-size: 12px;" disabled><?php if($_GET["idioma"]=="es") echo "[207 regiones]"; else echo "[207 regions]";  ?></option>
				<option value disabled>&nbsp;&nbsp;&nbsp;</option>
				<option value="2" <?php if ($filtre==2) echo "selected"; ?>><?php if($_GET["idioma"]=="es") echo "España"; else echo "Espanya";  ?></option>
				<option value style="font-size: 12px;" disabled><?php if($_GET["idioma"]=="es") echo "[17 regiones]"; else echo "[17 regions]";  ?></option>
				<option value disabled>&nbsp;&nbsp;&nbsp;</option>

				<option value style="color:#ffa101; font-weight: 700;" disabled><?php if($_GET["idioma"]=="es") echo "De tipo turístico:"; else echo "De tipus turístic:";  ?></option>
				<option value="3" <?php if ($filtre==3) echo "selected"; ?> ><?php if($_GET["idioma"]=="es") echo "Intensidad turística"; else echo "Intensitat turística";  ?></option>
				<option value style="font-size: 12px;" disabled><?php if($_GET["idioma"]=="es") echo "[Top-25 regiones · Plazas alojamiento/100.000 hab]"; else echo "[Top-25 regions · Places allotjament/100.000 hab]";  ?></option>
				<option value disabled>&nbsp;&nbsp;&nbsp;</option>
				<option value="4" <?php if ($filtre==4) echo "selected"; ?>><?php if($_GET["idioma"]=="es") echo "Oferta de alojamiento"; else echo "Oferta d'allotjament";  ?></option>
				<option value style="font-size: 12px;" disabled><?php if($_GET["idioma"]=="es") echo "[Top-25 regiones · Plazas disponibles]"; else echo "[Top-25 regions · Places disponibles]";  ?></option>
				<option value disabled>&nbsp;&nbsp;&nbsp;</option>
				<option value="5" <?php if ($filtre==5) echo "selected"; ?> ><?php if($_GET["idioma"]=="es") echo "Conectividad con mercados emisores"; else echo "Connectivitat amb mercats emissors";  ?></option>
				<option value style="font-size: 12px;" disabled><?php if($_GET["idioma"]=="es") echo "[Top-25 regiones · Recepción de vuelos procedentes de Alemania, Reino Unido, España, Italia, Holanda, Francia y Suiza]"; else echo "[Top-25 regions · Recepció de vols procedents d'Alemanya, Regne Unit, Espanya, Itàlia, Holanda, França i Suïssa]";  ?></option>
			</select>
		</div>
		</div>
    </form>
	</div>
	</body>
</html>