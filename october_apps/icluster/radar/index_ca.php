<?php
	error_reporting(0);
	require_once('../../../config_impulsa/config_recursos.php');
	//Ordenar amb id i TC3
	$ordenacio = ' ORDER BY id ASC, TC3 = 23 DESC, TC3 = 28 DESC, TC3 = 49 DESC, TC3 = 48 DESC, TC3 = 36 DESC, TC3 = 30 DESC, TC3 = 10 DESC, TC3 = 1 DESC, TC3 = 24 DESC, TC3 = 11 DESC, TC3 = 18 DESC, TC3 = 33 DESC, TC3 = 9 DESC, TC3 = 50 DESC, TC3 = 39, TC3 = 31 DESC, TC3 = 16 DESC, TC3 = 14 DESC, TC3 = 15 DESC, TC3 = 51 DESC, TC3 = 45 DESC, TC3 = 12 DESC, TC3 = 6 DESC, TC3 = 19 DESC, TC3 = 41 DESC, TC3 = 13 DESC, TC3 = 47 DESC, TC3 = 38 DESC, TC3 = 37 DESC, TC3 = 7 DESC, TC3 = 46 DESC, TC3 = 34 DESC, TC3 = 22 DESC, TC3 = 5 DESC, TC3 = 42 DESC, TC3 = 2';

$ie = "NULL";
$cluster = "NULL";
if (!empty($_GET['ie'])) $ie=$_GET['ie'];
if (!empty($_GET['cluster']))	$cluster=$_GET['cluster'];		/*variable per saber si ve de fitxa i hem de posar la capçalera*/
$fitxa ="";
if (!empty($_GET["fitxa"])) $fitxa = $_GET["fitxa"];
		

$illa = 'balears';
$illa_ie = '';
if (!empty($_GET['illa']) && $_GET['illa'] != 'balears') $illa = $_GET['illa'];
if ($illa != 'balears') {
	$illa_ie = '_'.$illa;
	$ordenacio = '';
}

    /*$conexion = mysql_connect(DB_HOST, DB_USER, DB_PASSWORD);
    mysql_select_db(DB_DATABASE);*/
	
	function eliminar_accents($string) { 
	return str_replace( array('á','à','é','è','í','ï','ó','ò','ú','ü'), array('a','a','e','e','i','i','o','o','u','u'), $string); 
	}
	
	function cambiar_accents($string) { 
		return str_replace( array('&aacute;','&eacute;','&iacute;','&oacute;','&uacute;','&agrave;','&egrave;','&igrave;','&ograve;','&ugrave;','&iuml;','&uuml;','&Aacute;','&Eacute;','&Iacute;','&Oacute;','&Uacute;','&Aacute;','&Egrave;','&Igrave;','&Ograve;','&Ugrave;','&Iuml;','&Uuml;','&Ccedil;','&ccedil;','&Ntilde;','&ntilde;'), array('á','é','í','ó','ú','à','è','ì','ò','ù','ï','ü','Á','É','Í','Ó','Ú','À','È','Ì','Ò','Ù','Ï','Ü','Ç','ç','Ñ','ñ'), $string); 
	}
	


$seleccio = $mysqli->query('SELECT * FROM taula_industries_emergents'.$illa_ie.'_2020'.$ordenacio);

$array_radi = array();

while($row_radi = mysqli_fetch_assoc($seleccio)){
  $array_radi[] = $row_radi;
  
}

$seleccio_ie = $mysqli->query('SELECT DISTINCT(Id),nom_ind_cat FROM taula_industries_emergents'.$illa_ie.'_2020'.$ordenacio);

$array_ie = array();

while($row_ie = mysqli_fetch_assoc($seleccio_ie)){
  $array_ie[] = $row_ie;
  
}

$seleccio_clust = $mysqli->query('SELECT DISTINCT(TC3),nom_clust_cat FROM taula_industries_emergents'.$illa_ie.'_2020 ORDER BY nom_clust_cat');

$array_clust = array();

while($row_clust = mysqli_fetch_assoc($seleccio_clust)){
  $array_clust[] = $row_clust;
  
}

$seleccio_clusters_llista = $mysqli->query('SELECT DISTINCT(cb.nom_cat) as nom_cat, cb.id_cluster as id, cb.sector as sector FROM taula_clusters_balears_2020 cb RIGHT JOIN taula_industries_emergents'.$illa_ie.'_2020 ie ON cb.id_cluster = ie.TC WHERE cb.sector <> "" AND ie.id < 100 ORDER BY sector ASC, nom_cat ASC');


$array_clusters_llista = array();

while($row_clusters_llista = mysqli_fetch_assoc($seleccio_clusters_llista)){
  $array_clusters_llista[] = $row_clusters_llista;
  
}

$array_clust_fons=array();
for($i=0;$i<count($array_clust);$i++){
	$array_clust_fons[$i] = $array_clust[$i]['TC3'];
	//echo $array_clusters[$i].' - ';
}


$seleccio_ie_2 = $mysqli->query('SELECT DISTINCT(Id), nom_ind_cat, pes_ie_2020,pes_tc_2020,pes_teixit_2020 FROM taula_industries_emergents'.$illa_ie.'_2020'.$ordenacio);

$array_ie_2 = array();

while($row_ie_2 = mysqli_fetch_assoc($seleccio_ie_2)){
  $array_ie_2[] = $row_ie_2;
  
}

$array_clusters=array();
for($i=0;$i<count($array_clust);$i++){
	$array_clusters[$i] = $array_clust[$i]['TC3'];
	//echo $array_clusters[$i].' - ';
}

$seleccio_clust_ie = $mysqli->query('SELECT nom_ind_cat, Id FROM taula_industries_emergents'.$illa_ie.'_2020 WHERE TC = '.$cluster.' AND radi_final > 0'.$ordenacio);

$array_clust_ie = array();

while($row_clust_ie = mysqli_fetch_assoc($seleccio_clust_ie)){
  $array_clust_ie[] = $row_clust_ie;
  
}

$seleccio_dades_cluster = $mysqli->query('SELECT * FROM taula_industries_emergents'.$illa_ie.'_2020 WHERE TC = '.$cluster.' AND radi_final > 0'.$ordenacio);

$array_dades_cluster = array();

while($row_dades_cluster = mysqli_fetch_assoc($seleccio_dades_cluster)){
  $array_dades_cluster[] = $row_dades_cluster;
  
}

$seleccio_dades_ie = $mysqli->query('SELECT * FROM taula_industries_emergents'.$illa_ie.'_2020 WHERE Id = '.$ie.' AND radi_final > 0'.$ordenacio);

$array_dades_ie = array();

while($row_dades_ie = mysqli_fetch_assoc($seleccio_dades_ie)){
  $array_dades_ie[] = $row_dades_ie;
  
}

for($i=0;$i<count($array_dades_cluster);$i++){
	
	//echo $array_dades_cluster[$i]['Id'].' - ';
}


?>

<?php 
	
	if(empty($_GET['valor'])){
		$valor="ind_emergent";
	}else{
		$valor=$_GET['valor'];
	}

?>

<!DOCTYPE html>
<html>
  <head>
    <meta http-equiv="Content-Type" content="text/html;charset=utf-8"/>
  <title>Radar chart</title>
    <script src="//d3js.org/d3.v3.min.js"></script>
	<script type="text/javascript">
		
    //Practically all this code comes from https://github.com/alangrafu/radar-chart-d3
//I only made some additions and aesthetic adjustments to make the chart look better 
//(of course, that is only my point of view)
//Such as a better placement of the titles at each line end, 
//adding numbers that reflect what each circular level stands for
//Not placing the last level and slight differences in color
//
//For a bit of extra information check the blog about it:
////nbremer.blogspot.nl/2013/09/making-d3-radar-chart-look-bit-better.html

var RadarChart = {
  draw: function(id, d, options){
  var cfg = {
	 radius: 5,
	 w: 600,
	 h: 600,
	 factor: 1,
	 factorLegend: .85,
	 levels: 3,
	 maxValue: 0,
	 radians: 2 * Math.PI,
	 opacityArea: 0,
	 ToRight: 5,
	 TranslateX: 15,
	 TranslateY: 80,
	 ExtraWidthX: 100,
	 ExtraWidthY: 100,
	 color: d3.scale.category10()
	};
	
	if('undefined' !== typeof options){
	  for(var i in options){
		if('undefined' !== typeof options[i]){
		  cfg[i] = options[i];
		}
	  }
	}
	cfg.maxValue = Math.max(cfg.maxValue, d3.max(d, function(i){return d3.max(i.map(function(o){return o.value;}))}));
	var allAxis = (d[0].map(function(i, j){return i.axis}));
	var total = allAxis.length;
	var radius = cfg.factor*Math.min(cfg.w/2, cfg.h/2);
	var Format = d3.format('%');
	d3.select(id).select("svg").remove();
	
	var g = d3.select(id)
			.append("svg")
			.attr("width", cfg.w+cfg.ExtraWidthX)
			.attr("height", cfg.h+cfg.ExtraWidthY+100)
			.append("g")
			.attr("transform", "translate(" + cfg.TranslateX + "," + cfg.TranslateY + ")");
			;

	var tooltip;
	var tooltip2;
	
	//Circular segments
	for(var j=0; j<cfg.levels; j++){
	  var levelFactor = cfg.factor*radius*((j+1)/cfg.levels);
	  var cadena;
	  g.selectAll(".levels")
	   .data(allAxis)
	   .enter()
	   .append("svg:line")
	   .attr("id", function(j){return levelFactor; })
	   .attr("x1", function(d, i){return levelFactor*(1-cfg.factor*Math.sin(i*cfg.radians/total));})
	   .attr("y1", function(d, i){return levelFactor*(1-cfg.factor*Math.cos(i*cfg.radians/total));})
	   .attr("x2", function(d, i){return levelFactor*(1-cfg.factor*Math.sin((i+1)*cfg.radians/total));})
	   .attr("y2", function(d, i){return levelFactor*(1-cfg.factor*Math.cos((i+1)*cfg.radians/total));})
	   .attr("class", "line")
	   .on('mouseover', function (d){
					var newX2 =  parseFloat(d3.select(this).attr('x1')) + 70;
					var newY2 = parseFloat(d3.select(this).attr('y1'));
					if(newX2 > 570){
						newX2 =  parseFloat(d3.select(this).attr('x1')) - 350;
						newY2 =  parseFloat(d3.select(this).attr('y1')) - 5;
					}else{
						newX2 =  parseFloat(d3.select(this).attr('x1')) + 200;
						newY2 =  parseFloat(d3.select(this).attr('y1')) - 5;
					}
										
					tooltip2 = d3.select("body").append("div")
                    .attr('pointer-events', 'none')
                    .attr("class", "tooltip")
					.style("z-index", "100")
					.style("left", newX2+"px")
                    .style("top", newY2+"px");
					
					var titol_ie,pes_ie_2020,pes_tc_2020,pes_teixit_2020;
					
					<?php  
						for($i=0;$i<count($array_ie_2);$i++){
							if($i==0){
							echo "if(d3.select(this).attr('id')==".(($i+1)*37.5)."){
						titol_ie ='".str_replace("'","\'",$array_ie_2[$i]['nom_ind_cat'])."';
						pes_ie_2020 = parseFloat(".$array_ie_2[$i]['pes_ie_2020'].").toFixed(2);
						pes_tc_2020 = parseFloat(".$array_ie_2[$i]['pes_tc_2020'].").toFixed(2);
						pes_teixit_2020 = parseFloat(".$array_ie_2[$i]['pes_teixit_2020'].").toFixed(2);
							}";
							}else{
							echo "else if(d3.select(this).attr('id')==".(($i+1)*37.5)."){
						titol_ie ='".str_replace("'","\'",$array_ie_2[$i]['nom_ind_cat'])."';
						pes_ie_2020 = parseFloat(".$array_ie_2[$i]['pes_ie_2020'].").toFixed(2);
						pes_tc_2020 = parseFloat(".$array_ie_2[$i]['pes_tc_2020'].").toFixed(2);
						 pes_teixit_2020 = parseFloat(".$array_ie_2[$i]['pes_teixit_2020'].").toFixed(2);
							}";
							}
						}
					?>
					

					tooltip2.attr('x', newX2)
						.attr('y', newY2)
						.html('<div class="hover"><table style=" min-width:100%"><tr><td style="color:#444; font-weight:bold; font-size:16px; padding:7px;" colspan="2"><center>'+titol_ie+'</center></td></tr><tr><td style="border-bottom:1px solid #444; padding:7px; padding-right:0px; text-align:left; color:#ffa101">% Total indústries emergents</td><td style="border-bottom:1px solid #444; padding:7px; text-align:right; color:#444444">' + pes_ie_2020.replace('.',',') + '%</td></tr><tr><td style="border-bottom:1px solid #444; padding:7px; text-align:left; color:#ffa101">% Cartera de clústers</td><td style="border-bottom:1px solid #444; padding:7px; text-align:right; color:#444444">' + pes_tc_2020.replace('.',',') + '%</td></tr><tr><td style="border-bottom:0px solid #ffa101; padding:7px; text-align:left; color:#ffa101">% Teixit productiu</td><td style="border-bottom:0px solid #ffa101; padding:7px; text-align:right; color:#444444">' + pes_teixit_2020.replace('.',',') + '%</td></tr></table></div>')
						
						.transition(200)
						<?php
							if($ie>0){
								echo ".style('display','none')";
							}else{
								echo ".style('display','block')";
							}
						?>
						
						.style('z-index','1000');
						
					
				  })
		.on('mouseout', function(){
					tooltip2
						.transition(200)
						.style('display','none');
						//console.log(tooltip2);
						
					
				  })
	   //CLUSTER
	   <?php
	   if(empty($cluster) || $cluster=="NULL"){
		   if ($ie=="NULL") $ie=0;
	   	echo '.style("stroke", function(j){if(levelFactor=='.($ie*37.5).'){return "#444444";}else{return "#f1f1f1";}})';
		echo '.style("stroke-width", "10.3px")';
	   }else{
	   	//echo '.style("stroke", function(j){ var cadena = '.'\'buit_'.$cluster.'\'; if(j==cadena || j=='.$cluster.'){return "#ccc";}else{return "#ccc";}})';
		echo '.style("stroke", function(j){if(';
		
		for($i=0;$i<count($array_clust_ie);$i++){
			echo 'levelFactor=='.($array_clust_ie[$i]['Id']*37.5);
			if($i<(count($array_clust_ie)-1)){
				echo ' || ';
			}
		}	
		
		
		
		echo '){return "#444444";}else{return "#f1f1f1";}})';
	
	   }
	   ?>
	  
	   .style("stroke-opacity", "1")
	   .style("stroke-width", "10.3")
	   .attr("transform", "translate(" + (cfg.w/2-levelFactor) + ", " + (cfg.h/2-levelFactor) + ")");
	}

	//Text indicating at what % each level is
	for(var j=0; j<cfg.levels; j++){
	  var levelFactor = cfg.factor*radius*((j+1)/cfg.levels);
	  g.selectAll(".levels")
	   .data([1]) //dummy data
	   .enter()
	   .append("svg:text")
	   .attr("x", function(d){return levelFactor*(1-cfg.factor*Math.sin(0));})
	   .attr("y", function(d){return levelFactor*(1-cfg.factor*Math.cos(0));})
	   .attr("class", "legend")
	   .style("font-family", "sans-serif")
	   .style("font-size", "14px")
	   .attr("transform", "translate(" + (cfg.w/2-levelFactor + cfg.ToRight) + ", " + (cfg.h/2-levelFactor) + ")")
	   .attr("fill", "#737373")
	   .style("display", "none")
	   .text(Format((j+1)*cfg.maxValue/cfg.levels));
	}
	
	series = 0;

	var axis = g.selectAll(".axis")
			.data(allAxis)
			.enter()
			.append("g")
			.attr("class", "axis");

	axis.append("line")
		.data(allAxis)
		.attr("x1", cfg.w/2)
		.attr("y1", cfg.h/2)
		.attr("x2", function(d, i){return cfg.w/2*(1-cfg.factor*Math.sin(i*cfg.radians/total));})
		.attr("y2", function(d, i){return cfg.h/2*(1-cfg.factor*Math.cos(i*cfg.radians/total));})
		.attr("class", "line")
		.style("display",function(i){if(i.toString().indexOf("buit")){return "none";}else{return "block";}})
	  	//.attr("class", function(i){ return "line_"+i;})
	  	//.style("display",function(i){var isnum = /^\d+$/.test(i); if(i.toString().indexOf("buit") && isnum==false){return "block";}else{return "none";}})
		.style("stroke","#cccccc")
		.style("stroke-width", "0.5px");

	axis.append("text")
		.attr("class", "legend")
		.text(function(d){return d})
		.style("font-family", "sans-serif")
		.style("font-size", "11px")
		.attr("text-anchor", "middle")
		.attr("display", "none")
		.attr("dy", "1.5em")
		.attr("transform", function(d, i){return "translate(0, -10)"})
		.attr("x", function(d, i){return cfg.w/2*(1-cfg.factorLegend*Math.sin(i*cfg.radians/total))-80*Math.sin(i*cfg.radians/total);})
		.attr("y", function(d, i){return cfg.h/2*(1-Math.cos(i*cfg.radians/total))-20*Math.cos(i*cfg.radians/total);});

 
	d.forEach(function(y, x){
	  dataValues = [];
	  g.selectAll(".nodes")
		.data(y, function(j, i){
		  dataValues.push([
			cfg.w/2*(1-(parseFloat(Math.max(j.value, 0))/cfg.maxValue)*cfg.factor*Math.sin(i*cfg.radians/total)), 
			cfg.h/2*(1-(parseFloat(Math.max(j.value, 0))/cfg.maxValue)*cfg.factor*Math.cos(i*cfg.radians/total))
		  ]);
		});
	  dataValues.push(dataValues[0]);
	  series++;
	});
	series=0;


	d.forEach(function(y, x){
	  g.selectAll(".nodes")
		.data(y).enter()
		.append("svg:circle")
		.attr("class", "radar-chart-serie"+series)
		//.attr('r', cfg.radius)
		.attr('id', function(j){if(j.radi=="12.35"){return "bolla_1"}else if(j.radi=="20.19"){return "bolla_2"}else if(j.radi=="34.65"){return "bolla_3"}})
		.attr('r', function(j){return j.radi})
		.attr("alt", function(j){return Math.max(j.value, 0)})
		.attr("cx", function(j, i){
		  dataValues.push([
			cfg.w/2*(1-(parseFloat(Math.max(j.value, 0))/cfg.maxValue)*cfg.factor*Math.sin(i*cfg.radians/total)), 
			cfg.h/2*(1-(parseFloat(Math.max(j.value, 0))/cfg.maxValue)*cfg.factor*Math.cos(i*cfg.radians/total))
		]);
		return cfg.w/2*(1-(Math.max(j.value, 0)/cfg.maxValue)*cfg.factor*Math.sin(i*cfg.radians/total));
		})
		.attr("cy", function(j, i){
		  return cfg.h/2*(1-(Math.max(j.value, 0)/cfg.maxValue)*cfg.factor*Math.cos(i*cfg.radians/total));
		})
 
		.attr("data-id", function(j){return j.axis})
		//.style("fill", cfg.color(series)).style("fill-opacity", .9)
		<?php
		if($valor == 'ind_emergent'){
			echo '.style("fill", function(j){ var industria=';
			 if(empty($ie)){ echo 0; }else{ echo $ie; }
			 echo '; if(industria==0){return "#ffa101"}else{ if((Math.max(j.value, 0)=='; 
			 echo $ie/10; 
			 echo ')){return "#ffa101";}else{return "#f1f1f1";}}})';
		}else{
		
			if($cluster>0){
			 
					echo '.style("fill", function(j){if(';
				
					for($i=0;$i<count($array_clust_ie);$i++){
						echo 'd3.select(this).attr(\'alt\')=='.($array_clust_ie[$i]['Id']/10).' && d3.select(this).attr(\'data-id\')=='.$cluster;
						if($i<(count($array_clust_ie)-1)){
							echo ' || ';
						}
					}	
					
					
					
					echo '){return "#ffa101";}else{return "#f1f1f1";}})';
			}else{
				echo '.style("fill", function(j){ var industria=';
			 if(empty($ie)){ echo 0; }else{ echo $ie; }
			 echo '; if(industria==0){return "#ffa101"}else{ if((Math.max(j.value, 0)=='; 
			 echo $ie/10; 
			 echo ')){return "#ffa101";}else{return "#f1f1f1";}}})';
			}
		
		}
		?>
		
		.style("stroke-width", "1px")
		.style("stroke", "#bbb")
		.on('mouseover', function (d){
					console.log(d);
					newX =  parseFloat(d3.select(this).attr('cx')) + 10;
					
					if(newX > 570){
						newX =  parseFloat(d3.select(this).attr('cx')) - 300;
						newY =  parseFloat(d3.select(this).attr('cy')) - 85;
					}else{
						newX =  parseFloat(d3.select(this).attr('cx')) + 40;
						newY =  parseFloat(d3.select(this).attr('cy')) - 85;
					}
					
					tooltip = d3.select("body").append("div")
                    .attr('pointer-events', 'none')
                    .attr("class", "tooltip")
					.style("left", (newX + 20 + "px"))
                    .style("top", (newY+100 +"px"));
					//alert(d3.select(this).attr('data-id'));
					var pes_industria;
					var pes_cluster;
					
					if(d.pes_ind <0.005){
						pes_industria = '< 0,01';
					}else{
						pes_industria = parseFloat(d.pes_ind).toFixed(2).toString().replace('.',',');
					}
					if(d.pes_clust <0.005){
						pes_cluster = '< 0,01';
					}else{
						pes_cluster = parseFloat(d.pes_clust).toFixed(2).toString().replace('.',',');
					}
					tooltip
						.attr('x', newX)
						.attr('y', newY)
						.html('<div class="hover"><table style=" min-width:100%"><tr><td style="color:#444; font-weight:bold; font-size:16px; padding:7px;" colspan="2"><center>' + d.nom_cluster + '</center></td></tr><tr><td style="border-bottom:1px solid #444; padding:7px; text-align:left; color:#ffa101">% Indústria emergent</td><td style="border-bottom:1px solid #444; padding:7px; text-align:right; color:#444444">' + pes_industria + '%</td></tr><tr><td style="border-bottom:0px solid #ffa101; padding:7px; text-align:left; color:#ffa101">% Clúster</td><td style="border-bottom:0px solid #ffa101; padding:7px; text-align:right; color:#444444">' + pes_cluster + '%</td></tr></table></div>')
						.transition(200)
						<?php
							if($ie>0 && $valor=="ind_emergent"){
								echo ".style('display',function(j){ if(d.ie == ".$ie."){return 'block';}else{return 'none';}})";
							}else{
								
								if($cluster>0 && $valor=="cluster"){
									//echo ".style('display', 'none')";
								}else{
									echo ".style('display','block')";
								}
							}
							
						?>
						
						.style('z-index','1000');
						
					z = "polygon."+d3.select(this).attr("class");
					g.selectAll("polygon")
						.transition(200)
						.style("fill-opacity", 0.1); 
					g.selectAll(z)
						.transition(200)
						.style("fill-opacity", .7);
				  })
		.on('mouseout', function(){
					tooltip
						.transition(200)
						.style('display','none');
						
					g.selectAll("polygon")
						.transition(200)
						.style("fill-opacity", cfg.opacityArea);
				  })
				 				  
		/*.append("svg:title")*/
		.text(function(j){return Math.max(j.value, 0)});

	  series++;
	});
	//Tooltip
	
                    
  }
};
</script>
<link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" />
	<style>
		body {
		  overflow: auto;
		  margin: 0;
		  font-size: 15px;
		  font-family: Inter,Arial,sans-serif;
		}
		
		table {
			border-spacing: 0;
		}
		a {
		color:#ffffff;
		text-decoration:none;
		
		}
		a:hover {
		color:#ffffff;
		text-decoration:underline;
		
		}

		#chart {
		  position: absolute;
		  top: <?php if ($fitxa==1) echo "80px"; else echo "20px"; ?>;
		  left: 5px;
		}	
		.llegenda{
		
			border:0px solid #ccc; 
			width:240px; 
			position:absolute; 
			top:<?php if ($fitxa==1) echo "80px"; else echo "0px"; ?>; 
			left:40px;
			padding:10px;
			font-size:13px;
			z-index:0;
		}
		.contingut_clusters{

		 
			border:0px solid #ccc; 
			width:350px; 
			position:absolute; 
			top:<?php if ($fitxa==1) echo "80px"; else echo "25px"; ?>; 
			left:780px;
			padding-left:10px;
			padding-right:10px;
			padding-bottom:10px;
			
			z-index:100;
		}
		
		div.tooltip {
			position: absolute;
			text-align: left;
			width: 280px;
			height: auto;
			padding: 8px;
			font-size:14px;
			
		}
		
		<?php
			if($ie>0){
				
			}else{
			echo "line.line:hover {
				opacity: 1;
					
				}";
			}
		?>
						
	/***** ACTUALITZAR PER QUADRAR FRANJA TARONJA *****/	
	<?php if ($illa=="balears" || $illa=="mallorca") { ?>
		#chart2{
			-ms-transform: rotate(5.0deg); /* IE 9 */
			-webkit-transform: rotate(5.0deg); /* Safari */
			transform: rotate(5.0deg);
		}
	<?php }elseif ($illa=="menorca") { ?>
		#chart2{
			-ms-transform: rotate(6.2deg); /* IE 9 */
			-webkit-transform: rotate(6.2deg); /* Safari */
			transform: rotate(6.2deg);
		}
	<?php }elseif ($illa=="eivissa") { ?>
		#chart2{
			-ms-transform: rotate(7deg); /* IE 9 */
			-webkit-transform: rotate(7deg); /* Safari */
			transform: rotate(7deg);
		}
	<?php }elseif ($illa=="formentera") { ?>
		#chart2{
			-ms-transform: rotate(11.3deg); /* IE 9 */
			-webkit-transform: rotate(11.3deg); /* Safari */
			transform: rotate(11.3deg);
		}
	<?php } ?>
	
	select {
		font-family: Inter,Arial,sans-serif;
	}

	#cap_fitxa{
			width: 1150px; 
			/*padding: 10px;*/
			font-size: 20px !important;
			/*font-weight: lighter;*/
			font-family: Inter,Arial,sans-serif;
			border-bottom: 1px solid #ccc;
			color:#ffa101;
			margin-bottom: 30px;
		}

		.taula_detall{
			width:320px; 
			box-shadow: 0px 0px 4px 4px #ccc;
			padding:15px; 
			position:relative; 
			left:0px; 
			top:10px
			font-size:14px;
		}

		.hover{
			background:#fff; 
			padding:7px; 
			box-shadow: 0px 0px 4px 4px #ccc;
		}
		
	</style>
    <script src="https://code.jquery.com/jquery-3.2.1.min.js" type="text/javascript"></script>
<script type="text/javascript">
	function valueselect(sel) {
		  var value = sel.options[sel.selectedIndex].value;
		  window.location.href = "index_ca.php?valor=ind_emergent&ie="+value+"&illa=<?php echo $illa; ?>";
	   }
	   
	 function valueselect2(sel) {
		  var value = sel.options[sel.selectedIndex].value;
		  window.location.href = "index_ca.php?valor=cluster&cluster="+value+"&illa=<?php echo $illa; ?>";
	   }
	 function check(browser) {
	 	var valor =  document.getElementById(browser).value;
		window.location.href = "index_ca.php?valor="+valor+"&illa=<?php echo $illa; ?>";

	}  
	
	
	//Detectar navegador
	var browser = '';
	var browserVersion = 0;
	
	if (/Opera[\/\s](\d+\.\d+)/.test(navigator.userAgent)) {
		browser = 'Opera';
	} else if (/MSIE (\d+\.\d+);/.test(navigator.userAgent)) {
		browser = 'MSIE';
	} else if (/Navigator[\/\s](\d+\.\d+)/.test(navigator.userAgent)) {
		browser = 'Netscape';
	} else if (/Chrome[\/\s](\d+\.\d+)/.test(navigator.userAgent)) {
		browser = 'Chrome';
	} else if (/Safari[\/\s](\d+\.\d+)/.test(navigator.userAgent)) {
		browser = 'Safari';
		/Version[\/\s](\d+\.\d+)/.test(navigator.userAgent);
		browserVersion = new Number(RegExp.$1);
	} else if (/Firefox[\/\s](\d+\.\d+)/.test(navigator.userAgent)) {
		browser = 'Firefox';
	}
	if(browserVersion === 0){
		browserVersion = parseFloat(new Number(RegExp.$1));
	}

</script>
  </head>
  <body >
	<div id="cap_fitxa" style="display: <?php if ($fitxa==1) echo "block"; else echo "none"; ?>">
		<table style="width: 100%; vertical-align: bottom !important;">
		<tr>
			<td style="width: 40px;"><img src="//impulsabalears.org/images/icones_30_30/i_cluster.png"/></td>
			<td >i|clúster</td>
			<td style="text-align: left;align-self: "><span style="float:right; color:#444; font-size: 16px;">Accedeix al contingut complet <a href="//www.impulsabalears.org/index.php/ca/recursos/i-eines/i-clúster-2021/indústries-emergents" style="color: #ffa101; text-decoration: none;" target="_blank">aquí</a></span></td>
		</tr>
	</table>
	</div>

  <div id="chart2" style="position:absolute; left:20px; top: 100px; <?php if($valor=="ind_emergent"){ echo 'display:none'; }else{ echo 'display:block'; } ?>"></div>
  <div id="contingut_clusters" class="contingut_clusters">

<form>
<input type="radio" id="ind_emergent" onClick="check(this.value)" value="ind_emergent" <?php if($valor=="ind_emergent" || empty($valor)){echo "checked";}?>>Indústries emergents 
<input type="radio" id="cluster" onClick="check(this.value)" style="margin-left:68px;" value="cluster" <?php if($valor=="cluster"){echo "checked";}?>><span style="float:right; margin-right:15px; margin-top:2px">Cl&uacute;sters</span>
<div style="padding-left:0px; padding-right:15px"><hr></div>

</form>
    <?php

	if($valor=="ind_emergent"){
		echo '<form id="form1" name="form1" style="margin:10px; width:330px">
    <select id="enterprisebox" onChange="javascript:valueselect(this)" style=\'width:330px; font-size:14px;\' >
    <option id="0" disabled>Selecciona una indústria emergent</option>
    <option value=\'0\'>RADAR INDÚSTRIES EMERGENTS</option>';
		for($i=0;$i<count($array_ie); $i++){
			
			if($array_ie[$i]['Id'] == $ie){
				echo "<option value='".$array_ie[$i]['Id']."' selected>".$array_ie[$i]['nom_ind_cat']."</option>";
			}else{
				echo "<option value='".$array_ie[$i]['Id']."'>".$array_ie[$i]['nom_ind_cat']."</option>";
			}
			
		}
	echo '</select></form>';
	
	if($ie!=0){
		echo '<div class="taula_detall">
		   <table style="width:100%">
  <tr>
  </tr>
  <tr>
  <td colspan="3" style="color:#444;font-weight:bold; padding:10px; font-size:18px;"><center>'.$array_dades_ie[0]['nom_ind_cat'].'</center></td>
  </tr>
  <tr>
  <td style="color:#444; font-weight:bold; padding:5px; padding-top:25px;">Presència</td><td style="color:#444; font-weight:bold; padding:5px; padding-top:25px;"><center>2020</center></td><td style="color:#444; font-weight:bold; padding:5px; padding-top:25px;"><center>2010</center></td>
  </tr>
  <tr>
  <td style="background:#ffffff; color:#ffa101; padding:7px; border-bottom:1px solid #444"><b>Intensitat en el radar</b></td><td style="background:#fff; color:#444; padding:7px; border-bottom:1px solid #444"><center>'.$array_dades_ie[0]['intensitat_radar_2020'].'/10</center></td><td style="background:#fff; color:#444; padding:7px; border-bottom:1px solid #444"><center>'.$array_dades_ie[0]['intensitat_radar_2010'].'/10</center></td>
  </tr>
  <tr>
  <td style="background:#ffffff; color:#ffa101; padding:7px; border-bottom:1px solid #444"><b>% Cartera de cl&uacute;sters</b></td><td style="background:#fff; color:#444; padding:7px; border-bottom:1px solid #444"><center>'.number_format($array_dades_ie[0]['pes_tc_2020'], 2, ',', ' ').'%</center></td><td style="background:#fff; color:#444; padding:7px; border-bottom:1px solid #444"><center>'.number_format($array_dades_ie[0]['pes_tc_2010'], 2, ',', ' ').'%</center></td>
  </tr>
  <tr>
  <td style="background:#ffffff; color:#ffa101; padding:7px; border-bottom:0px dashed #ffa101"><b>% Teixit productiu</b></td><td style="background:#fff; color:#444; padding:7px; border-bottom:0px dashed #ffa101"><center>'.number_format($array_dades_ie[0]['pes_teixit_2020'], 2, ',', ' ').'%</center></td><td style="background:#fff; color:#444; padding:7px; border-bottom:0px dashed #ffa101"><center>'.number_format($array_dades_ie[0]['pes_teixit_2010'], 2, ',', ' ').'%</center></td>
  </tr>
  <tr>
  <td style="color:#444; font-weight:bold; padding:5px; padding-top:25px;">Composici&oacute;</td><td style="color:#444; font-weight:bold; padding:5px; padding-top:25px;"><center>2020</center></td><td style="color:#444; font-weight:bold; padding:5px; padding-top:25px;"><center>2010</center></td>
  </tr>
  <tr>
  <td style="background:#ffffff; color:#ffa101; padding:7px; border-bottom:1px solid #444"><b>Cl&uacute;sters</b></td><td style="background:#fff; color:#444; padding:7px; border-bottom:1px solid #444"><center>'.$array_dades_ie[0]['composicio_2020'].'</center></td><td style="background:#fff; color:#444; padding:7px; border-bottom:1px solid #444"><center>'.$array_dades_ie[0]['composicio_2010'].'</center></td>
  
  </tr>
  <tr>
  <td colspan="3" style="background:#ffffff; color:#444; padding:7px 5px 5px 5px; font-size:10px">Es mostren els cl&uacute;sters amb major representativitat</td>
  </tr>';
  
  echo '<tr>
  <td style="background:#ffffff; color:#ffa101; padding:7px; "><b>'.$array_dades_ie[0]['cluster1_2020_cat'].'</b></td><td style="background:#fff; color:#444; padding:7px;"><center>';
	  if($array_dades_cluster[0]['pes_cluster1_2020'] > 0 && $array_dades_cluster[0]['pes_cluster1_2020'] < 0.005){
		echo '< 0,01%';
	  }else{
		if($array_dades_cluster[0]['pes_cluster1_2020'] != '0'){
			echo number_format($array_dades_ie[0]['pes_cluster1_2020'], 2, ',', ' ').'%';
		}else{
			echo '-';
		}
	  }
  
  
  echo '</center></td><td style="background:#fff; color:#444; padding:7px;"><center>';
  
  	if($array_dades_cluster[0]['pes_cluster1_2010'] > 0 && $array_dades_cluster[0]['pes_cluster1_2010'] < 0.005){
		echo '< 0,01%';
	  }else{
		if($array_dades_cluster[0]['pes_cluster1_2010'] != '0'){
			echo number_format($array_dades_ie[0]['pes_cluster1_2010'], 2, ',', ' ').'%';
		}else{
			echo '-';
		}
	  }
  
  echo '</center></td>
  </tr>';
  if($array_dades_ie[0]['pes_cluster2_2010']!=''){
  echo '<tr>
  <td style="background:#ffffff; color:#ffa101; padding:7px; "><b>'.$array_dades_ie[0]['cluster2_2020_cat'].'</b></td><td style="background:#fff; color:#444; padding:7px;"><center>';
	  if($array_dades_cluster[0]['pes_cluster2_2020'] > 0 && $array_dades_cluster[0]['pes_cluster2_2020'] < 0.005){
		echo '< 0,01%';
	  }else{
		if($array_dades_cluster[0]['pes_cluster2_2020'] != '0'){
			echo number_format($array_dades_ie[0]['pes_cluster2_2020'], 2, ',', ' ').'%';
		}else{
			echo '-';
		}
	  }
  
  
  echo '</center></td><td style="background:#fff; color:#444; padding:7px;"><center>';
  
  	if($array_dades_cluster[0]['pes_cluster2_2010'] > 0 && $array_dades_cluster[0]['pes_cluster2_2010'] < 0.005){
		echo '< 0,01%';
	  }else{
		if($array_dades_cluster[0]['pes_cluster2_2010'] != '0'){
			echo number_format($array_dades_ie[0]['pes_cluster2_2010'], 2, ',', ' ').'%';
		}else{
			echo '-';
		}
	  }
  
  echo '</center></td>
  </tr>';
  }
  if($array_dades_ie[0]['pes_cluster3_2010']!=''){
  echo '<tr>
  <td style="background:#ffffff; color:#ffa101; padding:7px; "><b>'.$array_dades_ie[0]['cluster3_2020_cat'].'</b></td><td style="background:#fff; color:#444; padding:7px;"><center>';
	  if($array_dades_cluster[0]['pes_cluster3_2020'] > 0 && $array_dades_cluster[0]['pes_cluster3_2020'] < 0.005){
		echo '< 0,01%';
	  }else{
		if($array_dades_cluster[0]['pes_cluster3_2020'] != '0'){
			echo number_format($array_dades_ie[0]['pes_cluster3_2020'], 2, ',', ' ').'%';
		}else{
			echo '-';
		}
	  }
  
  
  echo '</center></td><td style="background:#fff; color:#444; padding:7px;"><center>';
  
  	if($array_dades_cluster[0]['pes_cluster3_2010'] > 0 && $array_dades_cluster[0]['pes_cluster3_2010'] < 0.005){
		echo '< 0,01%';
	  }else{
		if($array_dades_cluster[0]['pes_cluster3_2010'] != '0'){
			echo number_format($array_dades_ie[0]['pes_cluster3_2010'], 2, ',', ' ').'%';
		}else{
			echo '-';
		}
	  }
  
  echo '</center></td>
  </tr>';
  }
  if($array_dades_ie[0]['pes_cluster4_2010']!=''){
  echo '<tr>
  <td style="background:#ffffff; color:#ffa101; padding:7px; "><b>'.$array_dades_ie[0]['cluster4_2020_cat'].'</b></td><td style="background:#fff; color:#444; padding:7px;"><center>';
	  if($array_dades_cluster[0]['pes_cluster4_2020'] > 0 && $array_dades_cluster[0]['pes_cluster4_2020'] < 0.005){
		echo '< 0,01%';
	  }else{
		if($array_dades_cluster[0]['pes_cluster4_2020'] != '0'){
			echo number_format($array_dades_ie[0]['pes_cluster4_2020'], 2, ',', ' ').'%';
		}else{
			echo '-';
		}
	  }
  
  
  echo '</center></td><td style="background:#fff; color:#444; padding:7px;"><center>';
  
  	if($array_dades_cluster[0]['pes_cluster4_2010'] > 0 && $array_dades_cluster[0]['pes_cluster4_2010'] < 0.005){
		echo '< 0,01%';
	  }else{
		if($array_dades_cluster[0]['pes_cluster4_2010'] != '0'){
			echo number_format($array_dades_ie[0]['pes_cluster4_2010'], 2, ',', ' ').'%';
		}else{
			echo '-';
		}
	  }
  
  echo '</center></td>
  </tr>';
  }
  if($array_dades_ie[0]['pes_cluster5_2010']!=''){
  echo '<tr>
  <td style="background:#ffffff; color:#ffa101; padding:7px; "><b>'.$array_dades_ie[0]['cluster5_2020_cat'].'</b></td><td style="background:#fff; color:#444; padding:7px;"><center>';
	  if($array_dades_cluster[0]['pes_cluster5_2020'] > 0 && $array_dades_cluster[0]['pes_cluster5_2020'] < 0.005){
		echo '< 0,01%';
	  }else{
		if($array_dades_cluster[0]['pes_cluster5_2020'] != '0'){
			echo number_format($array_dades_ie[0]['pes_cluster5_2020'], 2, ',', ' ').'%';
		}else{
			echo '-';
		}
	  }
  
  
  echo '</center></td><td style="background:#fff; color:#444; padding:7px;"><center>';
  
  	if($array_dades_cluster[0]['pes_cluster5_2010'] > 0 && $array_dades_cluster[0]['pes_cluster5_2010'] < 0.005){
		echo '< 0,01%';
	  }else{
		if($array_dades_cluster[0]['pes_cluster5_2010'] != '0'){
			echo number_format($array_dades_ie[0]['pes_cluster5_2010'], 2, ',', ' ').'%';
		}else{
			echo '-';
		}
	  }
  
  echo '</center></td>
  </tr>';
  }
  echo '<tr>
  <td style="color:#444; font-weight:bold; padding:5px; padding-top:25px;>Empremta territorial</td><td style="color:#444; font-weight:bold; padding:5px; padding-top:25px;"><center>2020</center></td><td style="color:#444; font-weight:bold; padding:5px; padding-top:25px;"><center>2010</center></td>
  </tr>';
  if ($illa != 'balears'){
	  echo '<tr>
	  <td style="background:#ffffff; color:#ffa101; padding:7px; border-bottom:1px solid #444 "><b>% Ind&uacute;stria emergent balear</b></td><td style="background:#fff; color:#444; padding:7px; border-bottom:1px solid #444"><center>'.number_format($array_dades_ie[0]['pes_ie_bal_2020'], 2, ',', ' ').'%</center></td><td style="background:#fff; color:#444; padding:7px; border-bottom:1px solid #444"><center>'.number_format($array_dades_ie[0]['pes_ie_bal_2010'], 2, ',', ' ').'%</center></td>
	  </tr>';
  }
  echo '<tr>
  <td colspan="3" style="background:#ffffff; color:#ffa101; padding:7px;"><b>&Iacute;ndex d\'especialitzaci&oacute;</b></td>
  </tr>
  <tr>
  <tr>
  <td colspan="3" style="background:#ffffff; color:#444; padding:0px 5px 5px 5px; font-size:10px">La unitat equival a la concentraci&oacute; mitjana de les Balears</td>
  </tr>';
  
	if ($illa=="balears" ||$illa=="mallorca"){
		echo '<tr>
		  <td style="background:#ffffff; color:#ffa101; padding:7px; "><b> Mallorca</b></td><td style="background:#fff; color:#444; padding:7px;"><center>';
		  if($array_dades_ie[0]['ind_esp_ei_2020_mall'] != 0){
				echo number_format($array_dades_ie[0]['ind_esp_ei_2020_mall'], 3, ',', ' ');
		  }else{
			  echo '-';
		  }
		  echo '</center></td><td style="background:#fff; color:#444; padding:7px;"><center>';

		 if($array_dades_ie[0]['ind_esp_ei_2010_mall'] != 0){
				echo number_format($array_dades_ie[0]['ind_esp_ei_2010_mall'], 3, ',', ' ');
		  }else{
			  echo '-';
		  }
		  echo '</center></td>
		  </tr>
		  <tr>
		  <td style="background:#ffffff; color:#ffa101; padding:7px; "><b> Menorca</b></td><td style="background:#fff; color:#444; padding:7px;"><center>';
		  if($array_dades_ie[0]['ind_esp_ei_2020_men'] != 0){
				echo number_format($array_dades_ie[0]['ind_esp_ei_2020_men'], 3, ',', ' ');
		  }else{
			  echo '-';
		  }
		  echo '</center></td><td style="background:#fff; color:#444; padding:7px;"><center>';

		 if($array_dades_ie[0]['ind_esp_ei_2010_men'] != 0){
				echo number_format($array_dades_ie[0]['ind_esp_ei_2010_men'], 3, ',', ' ');
		  }else{
			  echo '-';
		  }

		  echo '</center></td>
		  </tr>
		  <tr>
		  <td style="background:#ffffff; color:#ffa101; padding:7px; "><b> Eivissa</b></td><td style="background:#fff; color:#444; padding:7px;"><center>';
		  if($array_dades_ie[0]['ind_esp_ei_2020_eiv'] != 0){
				echo number_format($array_dades_ie[0]['ind_esp_ei_2020_eiv'], 3, ',', ' ');
		  }else{
			  echo '-';
		  }
		  echo '</center></td><td style="background:#fff; color:#444; padding:7px;"><center>';

		 if($array_dades_ie[0]['ind_esp_ei_2010_eiv'] != 0){
				echo number_format($array_dades_ie[0]['ind_esp_ei_2010_eiv'], 3, ',', ' ');
		  }else{
			  echo '-';
		  }

		  echo '</center></td>
		  </tr>
		  <tr>
		  <td style="background:#ffffff; color:#ffa101; padding:7px; "><b> Formentera</b></td><td style="background:#fff; color:#444; padding:7px;"><center>';
		  if($array_dades_ie[0]['ind_esp_ei_2020_form'] != 0){
				echo number_format($array_dades_ie[0]['ind_esp_ei_2020_form'], 3, ',', ' ');
		  }else{
			  echo '-';
		  }
		  echo '</center></td><td style="background:#fff; color:#444; padding:7px;"><center>';

		 if($array_dades_ie[0]['ind_esp_ei_2010_form'] != 0){
				echo number_format($array_dades_ie[0]['ind_esp_ei_2010_form'], 3, ',', ' ');
		  }else{
			  echo '-';
		  }

		  echo '</center></td>
		  </tr>';
	}elseif ($illa == "menorca") {
		echo '<tr>
		  <td style="background:#ffffff; color:#ffa101; padding:7px; "><b> Menorca</b></td><td style="background:#fff; color:#444; padding:7px;"><center>';
		  if($array_dades_ie[0]['ind_esp_ei_2020_men'] != 0){
				echo number_format($array_dades_ie[0]['ind_esp_ei_2020_men'], 3, ',', ' ');
		  }else{
			  echo '-';
		  }
		  echo '</center></td><td style="background:#fff; color:#444; padding:7px;"><center>';

		 if($array_dades_ie[0]['ind_esp_ei_2010_men'] != 0){
				echo number_format($array_dades_ie[0]['ind_esp_ei_2010_men'], 3, ',', ' ');
		  }else{
			  echo '-';
		  }

		  echo '</center></td>
		  </tr>';		
		echo '<tr>
		  <td style="background:#ffffff; color:#ffa101; padding:7px; "><b> Mallorca</b></td><td style="background:#fff; color:#444; padding:7px;"><center>';
		  if($array_dades_ie[0]['ind_esp_ei_2020_mall'] != 0){
				echo number_format($array_dades_ie[0]['ind_esp_ei_2020_mall'], 3, ',', ' ');
		  }else{
			  echo '-';
		  }
		  echo '</center></td><td style="background:#fff; color:#444; padding:7px;"><center>';

		 if($array_dades_ie[0]['ind_esp_ei_2010_mall'] != 0){
				echo number_format($array_dades_ie[0]['ind_esp_ei_2010_mall'], 3, ',', ' ');
		  }else{
			  echo '-';
		  }
		echo '</center></td>
		  </tr>';
		  echo '<tr>
		  <td style="background:#ffffff; color:#ffa101; padding:7px; "><b> Eivissa</b></td><td style="background:#fff; color:#444; padding:7px;"><center>';
		  if($array_dades_ie[0]['ind_esp_ei_2020_eiv'] != 0){
				echo number_format($array_dades_ie[0]['ind_esp_ei_2020_eiv'], 3, ',', ' ');
		  }else{
			  echo '-';
		  }
		  echo '</center></td><td style="background:#fff; color:#444; padding:7px;"><center>';

		 if($array_dades_ie[0]['ind_esp_ei_2010_eiv'] != 0){
				echo number_format($array_dades_ie[0]['ind_esp_ei_2010_eiv'], 3, ',', ' ');
		  }else{
			  echo '-';
		  }

		  echo '</center></td>
		  </tr>
		  <tr>
		  <td style="background:#ffffff; color:#ffa101; padding:7px; "><b> Formentera</b></td><td style="background:#fff; color:#444; padding:7px;"><center>';
		  if($array_dades_ie[0]['ind_esp_ei_2020_form'] != 0){
				echo number_format($array_dades_ie[0]['ind_esp_ei_2020_form'], 3, ',', ' ');
		  }else{
			  echo '-';
		  }
		  echo '</center></td><td style="background:#fff; color:#444; padding:7px;"><center>';

		 if($array_dades_ie[0]['ind_esp_ei_2010_form'] != 0){
				echo number_format($array_dades_ie[0]['ind_esp_ei_2010_form'], 3, ',', ' ');
		  }else{
			  echo '-';
		  }

		  echo '</center></td>
		  </tr>';
	}elseif ($illa=="eivissa"){

		  echo '</center></td>
		  </tr>';
		  echo '<tr>
		  <td style="background:#ffffff; color:#ffa101; padding:7px; "><b> Eivissa</b></td><td style="background:#fff; color:#444; padding:7px;"><center>';
		  if($array_dades_ie[0]['ind_esp_ei_2020_eiv'] != 0){
				echo number_format($array_dades_ie[0]['ind_esp_ei_2020_eiv'], 3, ',', ' ');
		  }else{
			  echo '-';
		  }
		  echo '</center></td><td style="background:#fff; color:#444; padding:7px;"><center>';

		 if($array_dades_ie[0]['ind_esp_ei_2010_eiv'] != 0){
				echo number_format($array_dades_ie[0]['ind_esp_ei_2010_eiv'], 3, ',', ' ');
		  }else{
			  echo '-';
		  }

		  echo '</center></td>
		  </tr>';
		echo '<tr>
		  <td style="background:#ffffff; color:#ffa101; padding:7px; "><b> Mallorca</b></td><td style="background:#fff; color:#444; padding:7px;"><center>';
		  if($array_dades_ie[0]['ind_esp_ei_2020_mall'] != 0){
				echo number_format($array_dades_ie[0]['ind_esp_ei_2020_mall'], 3, ',', ' ');
		  }else{
			  echo '-';
		  }
		  echo '</center></td><td style="background:#fff; color:#444; padding:7px;"><center>';

		 if($array_dades_ie[0]['ind_esp_ei_2010_mall'] != 0){
				echo number_format($array_dades_ie[0]['ind_esp_ei_2010_mall'], 3, ',', ' ');
		  }else{
			  echo '-';
		  }
		  echo '</center></td>
		  </tr>';
		echo '<tr>
		  <td style="background:#ffffff; color:#ffa101; padding:7px; "><b> Menorca</b></td><td style="background:#fff; color:#444; padding:7px;"><center>';
		  if($array_dades_ie[0]['ind_esp_ei_2020_men'] != 0){
				echo number_format($array_dades_ie[0]['ind_esp_ei_2020_men'], 3, ',', ' ');
		  }else{
			  echo '-';
		  }
		  echo '</center></td><td style="background:#fff; color:#444; padding:7px;"><center>';

		 if($array_dades_ie[0]['ind_esp_ei_2010_men'] != 0){
				echo number_format($array_dades_ie[0]['ind_esp_ei_2010_men'], 3, ',', ' ');
		  }else{
			  echo '-';
		  }
		  echo '<tr>
		  <td style="background:#ffffff; color:#ffa101; padding:7px; "><b> Formentera</b></td><td style="background:#fff; color:#444; padding:7px;"><center>';
		  if($array_dades_ie[0]['ind_esp_ei_2020_form'] != 0){
				echo number_format($array_dades_ie[0]['ind_esp_ei_2020_form'], 3, ',', ' ');
		  }else{
			  echo '-';
		  }
		  echo '</center></td><td style="background:#fff; color:#444; padding:7px;"><center>';

		 if($array_dades_ie[0]['ind_esp_ei_2010_form'] != 0){
				echo number_format($array_dades_ie[0]['ind_esp_ei_2010_form'], 3, ',', ' ');
		  }else{
			  echo '-';
		  }

		  echo '</center></td>
		  </tr>';
		
	}
		
echo '<!--<tr>
  <td colspan="3" style="background:#444; color:#fff; padding:7px"><a href="//www.impulsabalears.org/index.php/ca/recursos/i-eines/i-cl%C3%BAster/cluster-mapping/index.php?illa='.$illa.'" target="'.($fitxa==1 ? "_blank" : "_parent").'">Vols situar els cl&uacute;sters implicats a la cartera de cl&uacute;sters de '.($illa=='balears' ? 'les ' : '').ucfirst($illa).'?</a></td>  
  </tr>-->
  
  </table>
		  
		  </div>
		';
		}

	}else{
		echo '<form id="form1" name="form1" style="margin:10px; width:330px">
    <select id="enterprisebox" onChange="javascript:valueselect2(this)" style=\'width:330px; font-size:14px;\' >
    <option id="0" disabled>Selecciona un cl&uacute;ster</option>
    <option value=\'0\'>RADAR INDÚSTRIES EMERGENTS</option>';
		for($i=0;$i<count($array_clusters_llista); $i++){
			if($array_clusters_llista[$i]['nom_cat'] == 'Pesca i productes de la pesca'){
			echo "<option style='color:#ffa101' disabled></option>";
			echo "<option style='color:#ffa101' disabled><i>Majorit&agrave;riament agr&iacute;coles</i></option>";
		}if($array_clusters_llista[$i]['nom_cat'] == 'Automobil&iacute;stica' || ($illa=='eivissa' && $array_clusters_llista[$i]['nom_cat'] == 'Biofarm&agrave;cia' )){
			echo "<option style='color:#ffa101' disabled></option>";
			echo "<option style='color:#ffa101' disabled><i>Majorit&agrave;riament industrials</i></option>";
		}if($array_clusters_llista[$i]['nom_cat'] == 'Allotjament i turisme'){
			echo "<option style='color:#ffa101' disabled></option>";
			echo "<option style='color:#ffa101' disabled><i>Majorit&agrave;riament de serveis</i></option>";
		}
		if($array_clusters_llista[$i]['id'] == $cluster){
			echo "<option value='".$array_clusters_llista[$i]['id']."' selected>".$array_clusters_llista[$i]['nom_cat']."</option>";
		}else{
			echo "<option value='".$array_clusters_llista[$i]['id']."'>".$array_clusters_llista[$i]['nom_cat']."</option>";
		}
			
		}
	echo '</select></form>';
	
	if($cluster!=0){
	echo '<div class="taula_detall">
	  <table style="width:100%">
	  <tr>
	  </tr>
	  <tr>
	  <td colspan="3" style="color:#444;font-weight:bold; padding:10px; font-size:18px;"><center>'.$array_dades_cluster[0]['nom_clust_cat'].'</center></td>
	  </tr>
	  <tr>
	  <td style="color:#444; font-weight:bold; padding:5px; padding-top:25px;">Participaci&oacute;</td><td style="color:#444; font-weight:bold; padding:5px; padding-top:25px;; width:50px"><center>2020</center></td><td style="color:#444; font-weight:bold; padding:5px; padding-top:25px;;  width:50px"><center>2010</center></td>
	  </tr>
	  <tr>
	  <td style="background:#ffffff; color:#ffa101; padding:7px; border-bottom:1px solid #444"><b>Ind&uacute;stries emergents</b></td><td style="background:#fff; color:#444; padding:7px; border-bottom:1px solid #444"><center>'.$array_dades_cluster[0]['participacio_2020'].'</center></td><td style="background:#fff; color:#444; padding:7px; border-bottom:1px solid #444"><center>'.$array_dades_cluster[0]['participacio_2010'].'</center></td>
	  </tr>
	  <tr>
	  <td style="background:#ffffff; color:#ffa101; padding:7px; border-bottom:1px solid #444"><b>% Indústries emergents</b></td><td style="background:#fff; color:#444; padding:7px; border-bottom:1px solid #444"><center>';
	  
	  if($array_dades_cluster[0]['pes_clust_ie_2020'] != null && $array_dades_cluster[0]['pes_clust_ie_2020'] > 0){
			if($array_dades_cluster[0]['pes_clust_ie_2020'] > 0 && $array_dades_cluster[0]['pes_clust_ie_2020'] < 0.005){
				echo '< 0,01%';
			}else{
				echo number_format($array_dades_cluster[0]['pes_clust_ie_2020'], 2, ',', ' ').'%';
			}
		  
	  }else{
		  echo '-';
	  }
	  
	  echo '</center></td><td style="background:#fff; color:#444; padding:7px; border-bottom:1px solid #444"><center>';
	 
	  if($array_dades_cluster[0]['pes_clust_ie_2010'] != null && $array_dades_cluster[0]['pes_clust_ie_2010'] > 0){
			if($array_dades_cluster[0]['pes_clust_ie_2010'] > 0 && $array_dades_cluster[0]['pes_clust_ie_2010'] < 0.005){
				echo '< 0,01%';
			}else{
				echo number_format($array_dades_cluster[0]['pes_clust_ie_2010'], 2, ',', ' ').'%';
			}
		  
	  }else{
		  echo '-';
	  }	  
	  
	  echo '</center></td>
	  </tr>';
	  
	
	  echo '<tr>
	  <td style="background:#ffffff; color:#ffa101; padding:7px; "> <b> '.$array_dades_cluster[0]['industria1_2020_cat'].'</b></td><td style="background:#fff; color:#444; padding:7px;"><center>';
	  
	  if($array_dades_cluster[0]['pes_industria1_2020'] != null && $array_dades_cluster[0]['pes_industria1_2020'] > 0){
			if($array_dades_cluster[0]['pes_industria1_2020'] > 0 && $array_dades_cluster[0]['pes_industria1_2020'] < 0.005){
				echo '< 0,01%';
			}else{
				echo number_format($array_dades_cluster[0]['pes_industria1_2020'], 2, ',', ' ').'%';
			}
		  
	  }else{
		  echo '-';
	  }
	  
	  echo '</center></td><td style="background:#fff; color:#444; padding:7px;"><center>';
	 
	  if($array_dades_cluster[0]['pes_industria1_2010'] != null && $array_dades_cluster[0]['pes_industria1_2010'] > 0){
			if($array_dades_cluster[0]['pes_industria1_2010'] > 0 && $array_dades_cluster[0]['pes_industria1_2010'] < 0.005){
				echo '< 0,01%';
			}else{
				echo number_format($array_dades_cluster[0]['pes_industria1_2010'], 2, ',', ' ').'%';
			}
		  
	  }else{
		  echo '-';
	  }

	  echo '</center></td>
	  </tr>';
	  
	  if($array_dades_cluster[0]['pes_industria2_2020']!=''){
	  echo '<tr>
	  <td style="background:#ffffff; color:#ffa101; padding:7px; "> <b> '.$array_dades_cluster[0]['industria2_2020_cat'].'</b></td><td style="background:#fff; color:#444; padding:7px;"><center>';
	  
	  if($array_dades_cluster[0]['pes_industria2_2020'] != null && $array_dades_cluster[0]['pes_industria2_2020'] > 0){
			if($array_dades_cluster[0]['pes_industria2_2020'] > 0 && $array_dades_cluster[0]['pes_industria2_2020'] < 0.005){
				echo '< 0,01%';
			}else{
				echo number_format($array_dades_cluster[0]['pes_industria2_2020'], 2, ',', ' ').'%';
			}
		  
	  }else{
		  echo '-';
	  }
	  
	  echo '</center></td><td style="background:#fff; color:#444; padding:7px;"><center>';
	 
	  if($array_dades_cluster[0]['pes_industria2_2010'] != null && $array_dades_cluster[0]['pes_industria2_2010'] > 0){
			if($array_dades_cluster[0]['pes_industria2_2010'] > 0 && $array_dades_cluster[0]['pes_industria2_2010'] < 0.005){
				echo '< 0,01%';
			}else{
				echo number_format($array_dades_cluster[0]['pes_industria2_2010'], 2, ',', ' ').'%';
			}
		  
	  }else{
		  echo '-';
	  }
	  echo '</center></td>
	  </tr>';
	  }
	  if($array_dades_cluster[0]['pes_industria3_2020']!=''){
		echo '<tr>
	  <td style="background:#ffffff; color:#ffa101; padding:7px; "> <b> '.$array_dades_cluster[0]['industria3_2020_cat'].'</b></td><td style="background:#fff; color:#444; padding:7px;"><center>';
	  
	  if($array_dades_cluster[0]['pes_industria3_2020'] != null && $array_dades_cluster[0]['pes_industria3_2020'] > 0){
			if($array_dades_cluster[0]['pes_industria3_2020'] > 0 && $array_dades_cluster[0]['pes_industria3_2020'] < 0.005){
				echo '< 0,01%';
			}else{
				echo number_format($array_dades_cluster[0]['pes_industria3_2020'], 2, ',', ' ').'%';
			}
		  
	  }else{
		  echo '-';
	  }
	  
	  echo '</center></td><td style="background:#fff; color:#444; padding:7px;"><center>';
	 
	  if($array_dades_cluster[0]['pes_industria3_2010'] != null && $array_dades_cluster[0]['pes_industria3_2010'] > 0){
			if($array_dades_cluster[0]['pes_industria3_2010'] > 0 && $array_dades_cluster[0]['pes_industria3_2010'] < 0.005){
				echo '< 0,01%';
			}else{
				echo number_format($array_dades_cluster[0]['pes_industria3_2010'], 2, ',', ' ').'%';
			}
		  
	  }else{
		  echo '-';
	  }
	  echo '</center></td>
	  </tr>';
	  }
	  
	  echo '<tr>
	  <td style="background:#ffffff; color:#ffa101; padding:7px; border-top:1px solid #444; border-bottom:0px dashed #ffa101"><b>% Cartera de cl&uacute;sters</b></td><td style="background:#fff; color:#444; padding:7px; border-top:1px solid #444;  border-bottom:0px dashed #ffa101"><center>';
	  if($array_dades_cluster[0]['pes_cartera_clust_2020'] > 0 && $array_dades_cluster[0]['pes_cartera_clust_2020'] < 0.005){
		  echo '< 0,01%';
	  }else{
			echo number_format($array_dades_cluster[0]['pes_cartera_clust_2020'], 2, ',', ' ').'%';  
	  }
	  
	  
	  echo '</center></td><td style="background:#fff; color:#444; padding:7px; border-top:1px solid #444; border-bottom:0px dashed #ffa101"><center>';
	  if($array_dades_cluster[0]['pes_cartera_clust_2010'] > 0 && $array_dades_cluster[0]['pes_cartera_clust_2010'] < 0.005){
		  echo '< 0,01%';
	  }else{
			if($array_dades_cluster[0]['pes_cartera_clust_2010'] == 0){
				echo '-';
			}else{
				echo number_format($array_dades_cluster[0]['pes_cartera_clust_2010'], 2, ',', ' ').'%'; 
			} 
	  }
	  
	  
	  echo '</center></td>
	  </tr>';
	  
	  echo '<!--<tr>
	  <td colspan="3" style="background:#444; color:#fff; padding:7px"><a href="//www.impulsabalears.org/index.php/ca/recursos/i-eines/i-cl%C3%BAster/cluster-mapping/index.php?cluster='.$array_dades_cluster[0]['TC3'].'&illa='.$illa.'" target="_parent">Vols aprofundir en la composici&oacute; d\'aquest cl&uacute;ster?</a></td>
	  </tr>-->';
		if ($illa =='balears') {
	  echo '<tr><td colspan="3" style="background:#ffffff; color:#fff; padding:1px"></td></tr>
	  <!--<tr>
		  <td colspan="3" style="background:#444; color:#fff; padding:7px">';

			echo '<a href="//www.impulsabalears.org/index.php/ca/recursos/i-eines/i-cl%C3%BAster/potencial-impulsor/index.php?id_cluster='.$array_dades_cluster[0]['TC3'].'" target="_parent">Vols avaluar el potencial impulsor de les activitats econ&ograve;miques relacionades?</a>';

		  echo '</td>
		 </tr>-->';
			}
	  echo '</table>
	  
	  </div>';
	}
	}
       
?>
</div>
        
        
  <?php
  		$cart_clusters = '73,4%';
	  	$teixit_prod = '23,2%';
	  	if ($illa == 'mallorca') {
			$cart_clusters = '72,4%';
	  		$teixit_prod = '23,2%';
		}elseif ($illa == 'menorca') {
			$cart_clusters = '65,5%';
	  		$teixit_prod = '18,5%';
		}elseif ($illa == 'eivissa') {
			$cart_clusters = '82,7%';
	  		$teixit_prod = '25,7%';
		}
		echo '	<div style=" position:absolute; top:'.($fitxa==1 ? '98px' : '20px').'; left:20px"><svg height="36" width="36"><circle cx="12" cy="12" r="8" stroke="#bbb" stroke-width="5" fill="#fff" style=" margin-top:0px;"/></svg></div>
  				<div style=" position:absolute; top:'.($fitxa==1 ? '125px' : '50px').'; left:20px"><svg height="36" width="36"><circle cx="11" cy="11" r="9" stroke="#ccc" stroke-width="1" fill="#ffa101" style=" margin-top:10px;"/></svg></div>';
		echo '<div id="llegenda" class="llegenda">';
		echo '<p>'.count($array_ie).' Ind&uacute;stries emergents</p>';
		echo count($array_clusters).' Cl&uacute;sters<br><div style="border-top:1px solid #ccc; height:1px; width:180px; margin-top:10px""></div>';
		echo '<div style=" padding-top:15px; margin-top:-20px; width:220px"><p>'.$cart_clusters.' de la cartera de cl&uacute;sters</p><p>'.$teixit_prod.' del teixit productiu</p></div>';
		
		
		echo '</b></div>';
	
  ?>


  	<div style=" width:63px; height:63px; position:absolute; left:363.5px; top:<?php if ($fitxa==1) echo "502.5px"; else echo "442.5px"; ?>; z-index:100; background:#ffffff; border-radius:50%"></div>

    <div id="body">
	  <div id="chart"></div>
    </div>
	
    <script type="text/javascript">
    var w = 750,
	h = 750;

var colorscale = d3.scale.category10();

//Legend titles
var LegendOptions = ['75-100','50-75','25-50','0-25'];

//Data
var d = [
		  <?php
			$divisions_radar = 2;
		  if ($illa == "formentera") $divisions_radar = 10;
		  $clusters=count($array_clusters_llista)*$divisions_radar;
		  $comptador=0;
		  $comptador2=0;
		  $codi="";
		  for($i=1;$i<=10;$i++){
		  		
				$codi .= '[';
					for($j=$comptador;$j<($clusters*$i);$j++){
					
						if($j<(($clusters*$i)-1)){
							$codi.= '{nom_cluster:"'.$array_radi[$j]['nom_clust_cat'].'",ie:"'.$array_radi[$j]['Id'].'",pes_ind:"'.$array_radi[$j]['pes_ind_2020'].'",pes_clust:"'.$array_radi[$j]['pes_clust_2020'].'",nom_industria:"'.$array_radi[$j]['nom_ind_cat'].'",axis:"';
							if($array_radi[$j]['TC'] == 'buit'){
								$codi.= $array_radi[$j]['TC'].'_'.$array_radi[$j+1]['TC'];
							}else{
								$codi.= $array_radi[$j]['TC'];
							}
							
							$codi.= '",value:'.($array_radi[$j]['Id']/10).',radi:'.$array_radi[$j]['radi_final'].'},';
						}else{
							$codi.= '{nom_cluster:"'.$array_radi[$j]['nom_clust_cat'].'",ie:"'.$array_radi[$j]['Id'].'",pes_ind:"'.$array_radi[$j]['pes_ind_2020'].'",pes_clust:"'.$array_radi[$j]['pes_clust_2020'].'",nom_industria:"'.$array_radi[$j]['nom_ind_cat'].'",axis:"';
							
							if($array_radi[$j]['TC'] == 'buit'){
								$codi.= $array_radi[$j]['TC'].'_'.$array_radi[$j+1]['TC'];
							}else{
								$codi.= $array_radi[$j]['TC'];
							}
							
							$codi.= '",value:'.($array_radi[$j]['Id']/10).',radi:'.$array_radi[$j]['radi_final'].'}';
							
							
						}
						$comptador2++;
					}
	
				$codi .= '],';
			
			  	$comptador=$comptador2;
		  }
		  echo substr($codi,0,-1);
		  ?>
		];

//Options for the Radar chart, other than default
var mycfg = {
  w: w,
  h: h,
  maxValue: 1,
  levels: 10,
  ExtraWidthX: 300
}

//Call function to draw the Radar chart
//Will expect that data is in %'s
RadarChart.draw("#chart", d, mycfg);

////////////////////////////////////////////
/////////// Initiate legend ////////////////
////////////////////////////////////////////

var svg = d3.select('#body')
	.selectAll('svg')
	.append('svg')
	.attr("width", w+300)
	.attr("height", h)

//Create the title for the legend
/*var text = svg.append("text")
	.attr("class", "title")
	.attr('transform', 'translate(90,0)') 
	.attr("x", w - 70)
	.attr("y", 10)
	.attr("font-size", "12px")
	.attr("fill", "#404040")
	.text("Títol de la llegenda");
		
//Initiate Legend	
var legend = svg.append("g")
	.attr("class", "legend")
	.attr("height", 100)
	.attr("width", 200)
	.attr('transform', 'translate(90,20)') 
	;
	//Create colour squares
	legend.selectAll('rect')
	  .data(LegendOptions)
	  .enter()
	  .append("rect")
	  .attr("x", w - 65)
	  .attr("y", function(d, i){ return i * 20;})
	  .attr("width", 10)
	  .attr("height", 10)
	  .style("fill", function(d, i){ return colorscale(i);})
	  ;
	//Create text next to squares
	legend.selectAll('text')
	  .data(LegendOptions)
	  .enter()
	  .append("text")
	  .attr("x", w - 52)
	  .attr("y", function(d, i){ return i * 20 + 9;})
	  .attr("font-size", "11px")
	  .attr("fill", "#737373")
	  .text(function(d) { return d; })
	  ;	*/
	  var w = 750;
var h = 750;
var r = h/2;
var color = d3.scale.category20c();

/*if(browser == "Chrome"){
	var data = [
	
	<?php 
	//2,15,39 han d'intercanciar posicions a Chrome
	/*$array_valors=array("2","15","42","5","22","34","46","7","37","38","47","13","41","19","6","12","45","51","39","14","16","31","50","9","33","18","11","24","1","10","30","36","48","49","28","23");
	$valor_sector = 360/(count($array_clust)*2);
	$blanc = '#ffffff';
	$taronja = '#ffdea1';
	
		for($i=0;$i<count($array_clust);$i++){
			if($i<(count($array_clust)-1)){
				echo '{"';
				if($array_valors[$i]==$cluster && $cluster!=0){
					echo 'value":'.$valor_sector.',"color":"'.$taronja.'",nom:"'.$array_valors[$i].'"';
				}else{
					echo 'value":'.$valor_sector.',"color":"'.$blanc.'",nom:"'.$array_valors[$i].'"';
				}
				echo '},';
			}else{
				echo '{"';
				if($array_valors[$i]==$cluster && $cluster!=0){
					echo 'value":'.$valor_sector.',"color":"'.$taronja.'",nom:"'.$array_valors[$i].'"';
				}else{
					echo 'value":'.$valor_sector.',"color":"'.$blanc.'",nom:"'.$array_valors[$i].'"';
				}
				echo '}';
			}
		}*/
	?>
	];

}else{*/
	var data = [
	
	<?php 
	
	$repeticions = 1; $array_valors=array("39","42","5","22","34","46","7","37","38","47","13","41","19","6","12","45","51","15","14","16","31","50","9","33","18","11","24","1","10","30","36","48","49","28","23");
	if ($illa == 'mallorca')
		$array_valors=array("42","5","22","34","46","7","37","38","47","13","41","19","6","12","45","51","15","14","16","31","39","50","9","33","18","11","24","1","10","30","36","48","49","28","23");
		
	elseif ($illa == 'menorca')
		$array_valors=array("5","22","34","7","37","38","47","13","41","19","12","45","51","15","14","16","31","39","50","9","33","18","11","24","30","48","49","28","23");
		
	elseif ($illa == 'eivissa')
		$array_valors=array("22","34","7","38","47","13","41","19","6","12","45","51","14","16","31","39","50","9","33","18","11","24","30","48","49","23");

		$valor_sector = 360/(count($array_clust)*2);
		$blanc = '#ffffff';
		$taronja = '#ffdea1';
		
		for($i=0;$i<count($array_clust) * $repeticions;$i++){
			if($i<((count($array_clust) * $repeticions)-1)){
				echo '{"';
				if($array_valors[$i]==$cluster && $cluster!=0){
					echo 'value":'.$valor_sector.',"color":"'.$taronja.'",nom:"'.$array_valors[$i].'"';
				}else{
					echo 'value":'.$valor_sector.',"color":"'.$blanc.'",nom:"'.$array_valors[$i].'"';
				}
				echo '},';
			}else{
				echo '{"';
				if($array_valors[$i]==$cluster && $cluster!=0){
					echo 'value":'.$valor_sector.',"color":"'.$taronja.'",nom:"'.$array_valors[$i].'"';
				}else{
					echo 'value":'.$valor_sector.',"color":"'.$blanc.'",nom:"'.$array_valors[$i].'"';
				}
				echo '}';
			}
		}
	?>
	];

//}

var vis = d3.select('#chart2').append("svg:svg").data([data]).attr("width", w).attr("height", h).append("svg:g").attr("transform", "translate(" + r + "," + r + ")");
var pie = d3.layout.pie().value(function(d){return d.value;});

// declare an arc generator function
var arc = d3.svg.arc().outerRadius(r);

// select paths, use arc generator to draw
var arcs = vis.selectAll("g.slice").data(pie).enter().append("svg:g").attr("class", "slice");
arcs.append("svg:path")
    .attr("fill", function(d, i){
        return data[i].color;
    })
    .attr("d", function (d) {
        // log the result of the arc generator to show how cool it is :)
        //console.log(arc(d));
        return arc(d);
    });

// add the text
arcs.append("svg:text").attr("transform", function(d){
			d.innerRadius = 0;
			d.outerRadius = r;
    return "translate(" + arc.centroid(d) + ")";}).attr("text-anchor", "top").style("margin-top", "30px").text( function(d, i) {
    //return data[i].nom;
    }
		);


$("td").filter(function(){
		return $.trim($(this).text()) == '%';
	}).html("<center>-</center>");
      </script>
<?php


?>
  </body>
</html>