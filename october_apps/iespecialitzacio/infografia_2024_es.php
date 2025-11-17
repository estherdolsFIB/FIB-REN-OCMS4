<!DOCTYPE html>

<script type="text/javascript">
function valueselect(sel) {
      var value = sel.options[sel.selectedIndex].value;
      window.location.href = "infografia_2024_es.php?infografia="+value;
   }
</script>



<?php
/*variable per saber si ve de fitxa i hem de posar la capçalera*/
$fitxa ="";
if (!empty($_GET["fitxa"])) $fitxa = $_GET["fitxa"];


$cont="";
function contiene($haystack, $needle){
		$pos = strpos($haystack, $needle);
		if($pos === false) {
			return false;
		}else{
			return true;
		}
	}
	


 
require_once('../../config_impulsa/config_recursos.php');
/*$conexion = mysql_connect(DB_HOST, DB_USER, DB_PASSWORD);
mysql_select_db(DB_DATABASE);*/

function eliminar_accents($string) { 
	return str_replace( array('á','à','é','è','í','ï','ó','ò','ú','ü'), array('a','a','e','e','i','i','o','o','u','u'), $string); 
}

function cambiar_accents($string) { 
	return str_replace( array('&aacute;','&eacute;','&iacute;','&oacute;','&uacute;','&agrave;','&egrave;','&igrave;','&ograve;','&ugrave;','&iuml;','&uuml;','&Aacute;','&Eacute;','&Iacute;','&Oacute;','&Uacute;','&Aacute;','&Egrave;','&Igrave;','&Ograve;','&Ugrave;','&Iuml;','&Uuml;','&Ccedil;','&ccedil;'), array('á','é','í','ó','ú','à','è','ì','ò','ù','ï','ü','Á','É','Í','Ó','Ú','À','È','Ì','Ò','Ù','Ï','Ü','Ç','ç'), $string); 
}

$query_llocs = $mysqli->query("SELECT id, municipi FROM taula_infografia_2024 ORDER BY id_bd");
//echo $query_llocs;
$array_llocs = array();

while($row_llocs = mysqli_fetch_assoc($query_llocs)){
  $array_llocs[] = $row_llocs;
  
}

//print_r($array_branques);
//echo "array search: " .array_search('2', array_column($array_locs, 'id'));
//echo "-->resultat: ".$array_lloc[array_search('2', array_column($array_locs, 'id'))]['municipi'];
/*for($i=0;$i<count($array_llocs); $i++){
	
	echo $array_llocs[$i]['municipi'].'<br>';
}*/

if(!isset($_GET["infografia"])){
	$id=72;
}else{
	$id = $_GET["infografia"];
}
/*Afegim paràmetre bolla per poder enllaçar l'eina a i|actors*/
if(!isset($_GET["bolla"])) $bolla="";
else $bolla = $_GET["bolla"];


$select = "SELECT * FROM taula_infografia_2024 WHERE id=".$id;

$query = $mysqli->query($select);
$array_dades=array();
while ($row = mysqli_fetch_array($query, MYSQLI_ASSOC)) 
{	
  	$array_dades[]=$row;
}

?>
<head>
    <meta http-equiv="content-type" content="text/html; charset=utf-8" />
  <meta name="keywords" content="Coneixement, competitivitat global, Illes Balears, prosperitat, economia, fundacio, vectors, conocimiento, competitividad global, Baleares, valors, valores, fundacion" />
  <meta name="author" content="Super User" />
  <meta name="description" content="Coneixement compartit per a la competitivitat global de les Balears. Conocimiento compartido para la competitividad global de Baleares" />

	<script src="https://code.jquery.com/jquery-2.1.3.min.js"></script>
	<script type="text/javascript">
		/*tractam el paràmetre bolla per obrir directament la fitxa en cas que venguem de l'eina i|actor*/
		<?php if ($bolla !='') { ?>
			var bolla = <?php echo $bolla -1; ?>;
			if(bolla == 0){
				setTimeout(function() {$('#div4').css('display','block');}, 5000);
			}else if(bolla == 1){
				setTimeout(function() {$('.industria_1').click();}, 5000);
			}else if(bolla == 2){
				setTimeout(function() {$('.industria_2').click();}, 5000);
			}else if(bolla == 3){
				setTimeout(function() {$('.industria_3').click();}, 5000);
			}else if(bolla == 4){
				setTimeout(function() {$('.industria_4').click();}, 5000);
			}else if(bolla == 5){
				setTimeout(function() {$('#div5').css('display','block');}, 3000);
			}else if(bolla == 6){
				setTimeout(function() {$('.serveis_1').click();}, 5000);
			}else if(bolla == 7){
				setTimeout(function() {$('.serveis_2').click();}, 5000);
			}else if(bolla == 8){
				setTimeout(function() {$('.serveis_3').click();}, 5000);
			}else if(bolla == 9){
				setTimeout(function() {$('.serveis_4').click();}, 5000);
			}else if(bolla == 10){
				setTimeout(function() {$('.serveis_5').click();}, 5000);
			}else if(bolla == 11){
				setTimeout(function() {$('.serveis_6').click();}, 5000);
			}else if(bolla == 12){
				setTimeout(function() {$('.serveis_7').click();}, 5000);
			}else if(bolla == 13){
				setTimeout(function() {$('.serveis_8').click();}, 5000);
			}else if(bolla == 14){
				setTimeout(function() {$('.serveis_9').click();}, 5000);
			}else if(bolla == 15){
				setTimeout(function() {$('.serveis_10').click();}, 5000);
			}else if(bolla == 16){
				setTimeout(function() {$('.serveis_11').click();}, 5000);
			}else if(bolla == 17){
				setTimeout(function() {$('.serveis_12').click();}, 5000);
			}else if(bolla == 18){
				setTimeout(function() {$('.serveis_13').click();}, 5000);
			}else if(bolla == 19){
				setTimeout(function() {$('.serveis_14').click();}, 5000);
			}else if(bolla == 20){
				setTimeout(function() {$('.serveis_15').click();}, 5000);
			}else if(bolla == 21){
				setTimeout(function() {$('#div6').css('display','block');}, 3000);
			}else if(bolla == 22){
				setTimeout(function() {$('#div7').css('display','block');}, 3000);
			}
		<?php } ?>
	
		function show_grafic(id) {
			
				document.getElementById(id).style.visibility = "visible";

			  }
		function hide(id) {
				document.getElementById(id).style.visibility = "hidden";
			  }
		
		function alterna_visibilitat(id1,id2,id3){
			var id_js = "#"+id1;
			var id_div = "#"+id2;
			var id_text = "#"+id3;
			if($(id_js).is(':visible')){ 
				$(id_js).hide(); 
				$(id_text).hide();
				if ($(id_js).is(':visible')){
					$(id_div).html('[-]');
				}else{
					$(id_div).html('[+]');
				}
			}else{ 
				$(id_js).show(); 
				$(id_text).show();
				if ($(id_js).is(':visible')){
					$(id_div).html('[-]');
				}else{
					$(id_div).html('[+]');
				}
			}
			//console.log(id_js);
			var chart = $(id_js).highcharts();
			chart.isDirtyLegend = true;
			chart.redraw();
			//chart.redraw();

			setTimeout(() => {
				var altura = $("#contingut_sectors").height();
				$("#iespframe", window.parent.document).height(altura + 250);
			}, 100);
		}
		
		$(document).ready(function(){
		  $(document).mousemove(function(e){
				var y = e.pageY-30;
				var x = e.pageX+50;
				$('.info').css('top', y).css('left', x);

		  });
		});

		
	
	$(document).ready(function(){ 
		
	   
		//$('#serveis').delay(1000).fadeIn(500);
		$('#agricultura').delay(1000).fadeIn(500);
		$('#balears').delay(500).fadeIn(500);
		$('.serveis').delay(1000).fadeIn(500);
		$('.serveis_fora').delay(1500).fadeIn(500);
		$('.serveis_dins').delay(1500).fadeIn(500);
		$('.industria_fora').delay(1500).fadeIn(500);
		$('#contingut_sectors').delay(5000).fadeIn(1000);
		$('.llegenda').delay(4000).fadeIn(1000);
		$('#construccio').delay(1000).fadeIn(500);
		//$('#industria').delay(1000).fadeIn(500);
		$('.pbox').hide(0);
		
		$('ul').on('click', 'span', function () {
        var $li = $(this).closest('li');
        if($li.is('.current')){
            return;
        }
        
        //$('.current').not( $(this).closest('li').addClass('current') ).removeClass('current');
        // fade out all open subcontents
        $('.pbox').hide(0);
        // fade in new selected subcontent
        $('.pbox[id=' + $(this).attr('data-id') + ']').show(0);
    }).find('a:first').click();
	
	$('div').on('click', 'span', function () {
        var $li2 = $(this).closest('div');
        $('.pbox').hide(0);
        // fade in new selected subcontent
        $('.pbox[id=' + $(this).attr('data-id') + ']').show(0);
		
    }).find('a:first').click();
		
		
	
		
	});
    
	function recarrega_grafics(){
		/*setTimeout(function() {
			if (Highcharts.charts) {
				for (let chart of Highcharts.charts) {
				if (chart) {
					console.log(chart);
					chart.redraw();
				}
				}
			}
		}, 1);*/
		/*jQuery( ".container_chart" ).each(function() { // target each element with the .contains-chart class
        var chart = jQuery(this).highcharts(); // target the chart itself
        chart.reflow() // reflow that chart
    });*/
		if (<?php echo $id; ?>==72){
			const reloadUsingLocationHash = () => {
			window.location.hash = "reload";
			}
			window.onload = reloadUsingLocationHash();
			if (window.localStorage) {
				// If there is no item as 'reload'
				// in localstorage then create one &
				// reload the page
				if (!localStorage.getItem('reload')) {
					localStorage['reload'] = true;
					window.location.reload();
				}
			}


			if( window.localStorage )
			{
				if( !localStorage.getItem('firstLoad') )
				{
				localStorage['firstLoad'] = true;
				window.location.reload();
				}  
				/*else
				localStorage.removeItem('firstLoad');*/
			}
		}
	}

	
	</script>
    
    <script type="text/javascript" src="//ajax.googleapis.com/ajax/libs/jquery/1.8.2/jquery.min.js"></script>
		<style type="text/css">
${demo.css}
		</style>

		<script type="text/javascript">

//Diagrama pastís//


<?php
//gràfic VAB regional total
echo "$(function () {

$(document).ready(function () {

// Build the chart
$('#container_central').highcharts({
	chart: {
		plotBackgroundColor: null,
		plotBorderWidth: null,
		plotShadow: false
	},
	title: {";
		if($id==72){
			echo "text: 'Composición del VAB regional',
				style: {
					fontSize: '13px',
					color:'#444'
			}";
		}elseif($id==71 || $id==70 || $id==69 || $id==68){
			echo "text: 'Composición del VAB insular',
				style: {
					fontSize: '13px',
					color:'#444'
			}";
		}else{
			echo "text: 'Composición del VAB municipal',
				style: {
					fontSize: '13px',
					color:'#444'
			}";
		}


	echo "
	},
	tooltip: {
		//pointFormat: '<b>{point.percentage:.1f}%</b>',
		formatter: function (tooltip) {
			return '<span style=\"font-size:10px;\">' + this.point.name + '</span><br/><b>'+Highcharts.numberFormat(this.point.y,1,',','.') + '%</b>';
		}

	},
	dataLabels: {
		enabled: true,
		format: '{point.y:,.2f}'
	},
	plotOptions: {
		pie: {
			allowPointSelect: true,
			cursor: 'pointer',
			dataLabels: {
				enabled: false
			},
			showInLegend: false
		}
	},
	series: [{
		type: 'pie',
		name: ' ',
		data: [";
			echo "{
				name: 'Agricultura',
				y: ".str_replace(',','.',$array_dades[0]['percent_esp_product_a']).",
				color: 'rgba(68,68,68,1)'
				},";
			echo "{
				name: 'Industria',
				y: ".str_replace(',','.',$array_dades[0]['percent_esp_product_i']).",
				color: 'rgba(255,198,100,1)'
				},";
			echo "{
				name: 'Construcción',
				y: ".str_replace(',','.',$array_dades[0]['percent_esp_product_c']).",
				color: 'rgba(204,204,204,1)'
				},";
			echo "{
				name: 'Servicios',
				y: ".str_replace(',','.',$array_dades[0]['percent_esp_product_s']).",
				color: 'rgba(255,161,1,1)'
				}";

		echo "
		],
		colors: ['#666666', '#FFC664', '#CCCCCC', '#FFA101']
	}]
});
});
});";

$array_branques = array();
for($x=4;$x<8;$x++){
unset($array_branques);
$array_branques = array();
$query_branques = $mysqli->query("SELECT * FROM taula_branques_2024 WHERE ID=".$x." ORDER BY id_bd");
//echo $query_branques;

//$i_branques=0;
while($row_branques = mysqli_fetch_assoc($query_branques)){
  $array_branques[] = $row_branques;
  //echo $array_branques[$i_branques]['Denominacio_cast'].'<br>';
  //$i_branques++;
}

echo "$(function () {

    $(document).ready(function () {

        // Build the chart
        $('#container_".$x."').highcharts({
            chart: {
                plotBackgroundColor: null,
                plotBorderWidth: null,
                plotShadow: false
            },
            title: {";
			
			if($id==72){
				echo "text: 'Aportación al VAB regional',
					style: {
						fontSize: '13px',
						color:'#444'
                }";
			}elseif($id==71 || $id==70 || $id==69 || $id==68){
				echo "text: 'Aportación al VAB insular',
					style: {
						fontSize: '13px',
						color:'#444'
                }";
			}else{
				echo "text: 'Aportación al VAB municipal',
					style: {
						fontSize: '13px',
						color:'#444'
                }";
			}
			
			
			echo "
            },
            tooltip: {
                //pointFormat: '<b>{point.percentage:.1f}%</b>',
				formatter: function (tooltip) {
					return '<span style=\"font-size:10px;\">' + this.point.name + '</span><br/><b>'+Highcharts.numberFormat(this.point.y,1,',','.') + '%</b>';
				}
				
            },
			dataLabels: {
    enabled: true,
    format: '{point.y:,.1f}'
},
            plotOptions: {
                pie: {
                    allowPointSelect: true,
                    cursor: 'pointer',
                    dataLabels: {
                        enabled: false
                    },
                    showInLegend: false
                }
            },
            series: [{
                type: 'pie',
                name: ' ',
                data: [";
				if($x==4){
					
					echo "{
                        name: 'Agricultura',
                        y: ".str_replace(',','.',$array_dades[0]['percent_esp_product_a']).",
                        sliced: true,
						color: 'rgba(68,68,68,1)',
						dataLabels: {
                        enabled: false
                    },
                        selected: true
                    },";
				}else{
					echo "{
                        name: 'Agricultura',
                        y: ".str_replace(',','.',$array_dades[0]['percent_esp_product_a']).",
						color: 'rgba(68,68,68,0.2)'
						},";
				}
				
				if($x==7){
					
					echo "{
                        name: 'Industria',
                        y: ".str_replace(',','.',$array_dades[0]['percent_esp_product_i']).",
                        sliced: true,
						color: 'rgba(255,198,100,1)',
						dataLabels: {
                        enabled: false
                    },
                        selected: true
                    },";
				}else{
					echo "{
                        name: 'Industria',
                        y: ".str_replace(',','.',$array_dades[0]['percent_esp_product_i']).",
						color: 'rgba(255,198,100,0.2)'
						},";
				}
				
				if($x==6){
					
					echo "{
                        name: 'Construcción',
                        y: ".str_replace(',','.',$array_dades[0]['percent_esp_product_c']).",
                        sliced: true,
						color: 'rgba(204,204,204,1)',
						dataLabels: {
                        enabled: false
                    },
                        selected: true
                    },";
				}else{
					echo "{
                        name: 'Construcción',
                        y: ".str_replace(',','.',$array_dades[0]['percent_esp_product_c']).",
						color: 'rgba(204,204,204,0.2)'
						},";
				}
				
				if($x==5){
					
					echo "{
                        name: 'Servicios',
                        y: ".str_replace(',','.',$array_dades[0]['percent_esp_product_s']).",
                        sliced: true,
						color: 'rgba(255,161,1,1)',
						dataLabels: {
                        enabled: false
						
                    },
                        selected: true
                    },";
				}else{
					echo "{
                        name: 'Servicios',
                        y: ".str_replace(',','.',$array_dades[0]['percent_esp_product_s']).",
						color: 'rgba(255,161,1,0.2)'
						}";
				}
				
				echo "
                    
                    
					
					
                    
                ],
				colors: ['#666666', '#FFC664', '#CCCCCC', '#FFA101',]
            }]
        });";
		
		if(!empty($array_branques)){
			
		 echo "$('#container_branques_".$x."').highcharts({
            chart: {
                plotBackgroundColor: null,
                plotBorderWidth: null,
                plotShadow: false
            },
            title: {";
			
		
				echo "text: 'Distribución por ramas de actividad',
					style: {
						fontSize: '13px',
						color:'#444'
                }";
			
			
			
			echo "
            },
            tooltip: {
                //pointFormat: '<b>{point.percentage:.1f}%</b>',
				formatter: function (tooltip) {
					return '<span style=\"font-size:10px;\">' + this.point.name + '</span><br/><b>'+Highcharts.numberFormat(this.point.y,1,',','.') + '%</b>';
				}
            },
            plotOptions: {
                pie: {
                    allowPointSelect: true,
                    cursor: 'pointer',";
					if($x==4){
									echo "borderColor: 'rgba(160,160,160,1)',";
								}else if($x==7){
									echo "borderColor: 'rgba(255,161,1,1)',";
								}else if($x==5){
									echo "borderColor: 'rgba(204,204,204,1)',";
								}else {
									echo "borderColor: 'rgba(255,198,100,1)',";
								}
					echo "				
					
					borderWidth:1,
                    dataLabels: {
                        enabled: false
                    },
                    showInLegend: false
                }
            },
            series: [{
                type: 'pie',
                name: ' ',
                data: [";
				
				if($id==72){
					for($b=0;$b<count($array_branques);$b++){
						
						if($b<(count($array_branques)-1)){
							echo "
								{name: '".cambiar_accents($array_branques[$b]['Denominacio_es'])."',
								y: ".str_replace('%','',str_replace(',','.',$array_branques[$b]['VAB_ILLES_BALEARS'])).",
								sliced: false,";
								
									echo "color: 'rgba(255,255,255,1)',";
								
								
								
								echo "
								dataLabels: {
								enabled: false
								},},";
						
						}else{
							echo "
								{name: '".cambiar_accents($array_branques[$b]['Denominacio_es'])."',
								y: ".str_replace('%','',str_replace(',','.',$array_branques[$b]['VAB_ILLES_BALEARS'])).",
								sliced: false,";
								
								echo "color: 'rgba(255,255,255,1)',";
								
								echo "
								dataLabels: {
								enabled: false
							},}";
						}
					}
				}else if($id==68){
					for($b=0;$b<count($array_branques);$b++){
						
						if($b<(count($array_branques)-1)){
							echo "
								{name: '".cambiar_accents($array_branques[$b]['Denominacio_es'])."',
								y: ".str_replace('%','',str_replace(',','.',$array_branques[$b]['VAB_MALLORCA'])).",
								sliced: false,";
								
									echo "color: 'rgba(255,255,255,1)',";
								
								
								
								echo "
								dataLabels: {
								enabled: false
								},},";
						
						}else{
							echo "
								{name: '".cambiar_accents($array_branques[$b]['Denominacio_es'])."',
								y: ".str_replace('%','',str_replace(',','.',$array_branques[$b]['VAB_MALLORCA'])).",
								sliced: false,";
								
								echo "color: 'rgba(255,255,255,1)',";
								
								echo "
								dataLabels: {
								enabled: false
							},}";
						}
					}
				}else if($id==69){
					for($b=0;$b<count($array_branques);$b++){
						
						if($b<(count($array_branques)-1)){
							echo "
								{name: '".cambiar_accents($array_branques[$b]['Denominacio_es'])."',
								y: ".str_replace('%','',str_replace(',','.',$array_branques[$b]['VAB_MENORCA'])).",
								sliced: false,";
								
									echo "color: 'rgba(255,255,255,1)',";
								
								
								
								echo "
								dataLabels: {
								enabled: false
								},},";
						
						}else{
							echo "
								{name: '".cambiar_accents($array_branques[$b]['Denominacio_es'])."',
								y: ".str_replace('%','',str_replace(',','.',$array_branques[$b]['VAB_MENORCA'])).",
								sliced: false,";
								
								echo "color: 'rgba(255,255,255,1)',";
								
								echo "
								dataLabels: {
								enabled: false
							},}";
						}
					}
				}else if($id==70){
					for($b=0;$b<count($array_branques);$b++){
						
						if($b<(count($array_branques)-1)){
							echo "
								{name: '".cambiar_accents($array_branques[$b]['Denominacio_es'])."',
								y: ".str_replace('%','',str_replace(',','.',$array_branques[$b]['VAB_EIVISSA'])).",
								sliced: false,";
								
									echo "color: 'rgba(255,255,255,1)',";
								
								
								
								echo "
								dataLabels: {
								enabled: false
								},},";
						
						}else{
							echo "
								{name: '".cambiar_accents($array_branques[$b]['Denominacio_es'])."',
								y: ".str_replace('%','',str_replace(',','.',$array_branques[$b]['VAB_EIVISSA'])).",
								sliced: false,";
								
								echo "color: 'rgba(255,255,255,1)',";
								
								echo "
								dataLabels: {
								enabled: false
							},}";
						}
					}
				}else if($id==71){
					for($b=0;$b<count($array_branques);$b++){
						
						if($b<(count($array_branques)-1)){
							echo "
								{name: '".cambiar_accents($array_branques[$b]['Denominacio_es'])."',
								y: ".str_replace('%','',str_replace(',','.',$array_branques[$b]['VAB_FORMENTERA'])).",
								sliced: false,";
								
									echo "color: 'rgba(255,255,255,1)',";
								
								
								
								echo "
								dataLabels: {
								enabled: false
								},},";
						
						}else{
							echo "
								{name: '".cambiar_accents($array_branques[$b]['Denominacio_es'])."',
								y: ".str_replace('%','',str_replace(',','.',$array_branques[$b]['VAB_FORMENTERA'])).",
								sliced: false,";
								
								echo "color: 'rgba(255,255,255,1)',";
								
								echo "
								dataLabels: {
								enabled: false
							},}";
						}
					}
				}
				else{
					/*Municipis*/
					$query_municipi = $mysqli->query("SELECT id, municipi FROM taula_infografia_2024 WHERE id=".$id);
					$municipi = mysqli_fetch_array($query_municipi);
					$nom_municipi = str_replace("ç","s",str_replace(" ","_",eliminar_accents(cambiar_accents($municipi['municipi']))));
					if ($id==62){
						$nom_municipi="Eivissa_m";
					}
					$entro =0;
					for($b=0;$b<count($array_branques);$b++){
						if ($array_branques[$b]['VAB_'.$nom_municipi]!="" && $array_branques[$b]['VAB_'.$nom_municipi]!="-" && $array_branques[$b]['VAB_'.$nom_municipi]!="0,0%"){
							if ($id==62){
								$nom_municipi = "Eivissa_m";
							}
							$entro = 1;
							if($b<(count($array_branques)-1)){
								echo "
									{name: '".cambiar_accents($array_branques[$b]['Denominacio_es'])."',
									y: ".str_replace('%','',str_replace(',','.',$array_branques[$b]['VAB_'.$nom_municipi])).",
									sliced: false,";
										echo "color: 'rgba(255,255,255,1)',";
									echo "
									dataLabels: {
									enabled: false
									},},";

							}else{
								echo "
									{name: '".cambiar_accents($array_branques[$b]['Denominacio_es'])."',
									y: ".str_replace('%','',str_replace(',','.',$array_branques[$b]['VAB_'.$nom_municipi])).",
									sliced: false,";

									echo "color: 'rgba(255,255,255,1)',";

									echo "
									dataLabels: {
									enabled: false
								},}";
							}
						}
					}
				}
				
				
				echo "
                    
                    
					
					
                    
                ],
				states: {
                    hover: {
                        enabled: false
                    }
                },
				point: {
                    events: {
                        mouseOver: function () {
                            this.options.oldColor = this.color;";
							
								if($x==4){
									echo "this.graphic.attr(\"fill\", \"rgba(68,68,68,1)\");";
								}else if($x==7){
									echo "this.graphic.attr(\"fill\", \"rgba(255,161,1,1)\");";
									
								}else if($x==5){
									echo "this.graphic.attr(\"fill\", \"rgba(204,204,204,1)\");";
									
								}else {
									echo "this.graphic.attr(\"fill\", \"rgba(255,198,100,1)\");";
									
								}
							
							
							echo "
                        },
                        mouseOut: function () {
                            this.graphic.attr(\"fill\", this.options.oldColor);
                        }
                    }
                },
				colors: ['#666666', '#FFC664', '#CCCCCC', '#FFA101',]
            }]
        });";
		
		}else{
			 echo "$('#container_branques_".$x."').hide();";
		}
	
echo "		
    });

});";
}

?>

//////////////////////////
			
//INICI ESTHER 08092022
// Hem de crear nous gràfics pastís als apartats de treball i teixit empresarial als subsectors i sectors de construcció i agricultura

<?php

$array_treball = array();
for($x=4;$x<8;$x++){
unset($array_treball);
$array_treball = array();
$query_treball = $mysqli->query("SELECT * FROM taula_branques_2024 WHERE ID=".$x." ORDER BY id_bd");
	
//echo $query_treball;

//$i_branques=0;
while($row_treball = mysqli_fetch_assoc($query_treball)){
  $array_treball[] = $row_treball;
  //echo $array_branques[$i_branques]['Denominacio_cast'].'<br>';
  //$i_branques++;
}
		echo "$(function () {
		 	

    	$(document).ready(function () {
			Highcharts.setOptions({
					lang: {
						decimalPoint: ','
				}
			});
        ";
		if(!empty($array_treball)){
			if ($id>=68 && $id<=72){
				 echo "$('#container_treball_".$x."').highcharts({
					chart: {
						plotBackgroundColor: null,
						plotBorderWidth: null,
						plotShadow: false
					},
					title: false,";

					echo "
					
					tooltip: {
						//pointFormat: '<b>{point.percentage:.1f}%</b>',
						formatter: function (tooltip) {
							return '<span style=\"font-size:10px;\">' + this.point.name + '</span><br/><b>'+Highcharts.numberFormat(this.point.y,1,',','.') + '%</b>';
						}
					},
					plotOptions: {
						pie: {
							allowPointSelect: true,
							cursor: 'pointer',";
							if($x==4){
											echo "borderColor: 'rgba(160,160,160,1)',";
										}else if($x==7){
											echo "borderColor: 'rgba(255,161,1,1)',";
										}else if($x==5){
											echo "borderColor: 'rgba(204,204,204,1)',";
										}else {
											echo "borderColor: 'rgba(255,198,100,1)',";
										}
							echo "				

							borderWidth:1,
							dataLabels: {
								enabled: false
							},
							showInLegend: false
						}
					},
					series: [{
						type: 'pie',
						name: ' ',
						data: [";

						if($id==72){
							for($b=0;$b<count($array_treball);$b++){

								if($b<(count($array_treball)-1)){
									echo "
										{name: '".cambiar_accents($array_treball[$b]['Denominacio_es'])."',
										y: ".str_replace('%','',str_replace(',','.',$array_treball[$b]['OCUP_ILLES_BALEARS'])).",
										sliced: false,";

											echo "color: 'rgba(255,255,255,1)',";



										echo "
										dataLabels: {
										enabled: false
										},},";

								}else{
									echo "
										{name: '".cambiar_accents($array_treball[$b]['Denominacio_es'])."',
										y: ".str_replace('%','',str_replace(',','.',$array_treball[$b]['OCUP_ILLES_BALEARS'])).",
										sliced: false,";

										echo "color: 'rgba(255,255,255,1)',";

										echo "
										dataLabels: {
										enabled: false
									},}";
								}
							}
						}else if($id==68){
							for($b=0;$b<count($array_treball);$b++){

								if($b<(count($array_treball)-1)){
									echo "
										{name: '".cambiar_accents($array_treball[$b]['Denominacio_es'])."',
										y: ".str_replace('%','',str_replace(',','.',$array_treball[$b]['OCUP_MALLORCA'])).",
										sliced: false,";

											echo "color: 'rgba(255,255,255,1)',";



										echo "
										dataLabels: {
										enabled: false
										},},";

								}else{
									echo "
										{name: '".cambiar_accents($array_treball[$b]['Denominacio_es'])."',
										y: ".str_replace('%','',str_replace(',','.',$array_treball[$b]['OCUP_MALLORCA'])).",
										sliced: false,";

										echo "color: 'rgba(255,255,255,1)',";

										echo "
										dataLabels: {
										enabled: false
									},}";
								}
							}
						}else if($id==69){
							for($b=0;$b<count($array_treball);$b++){

								if($b<(count($array_treball)-1)){
									echo "
										{name: '".cambiar_accents($array_treball[$b]['Denominacio_es'])."',
										y: ".str_replace('%','',str_replace(',','.',$array_treball[$b]['OCUP_MENORCA'])).",
										sliced: false,";

											echo "color: 'rgba(255,255,255,1)',";



										echo "
										dataLabels: {
										enabled: false
										},},";

								}else{
									echo "
										{name: '".cambiar_accents($array_treball[$b]['Denominacio_es'])."',
										y: ".str_replace('%','',str_replace(',','.',$array_treball[$b]['OCUP_MENORCA'])).",
										sliced: false,";

										echo "color: 'rgba(255,255,255,1)',";

										echo "
										dataLabels: {
										enabled: false
									},}";
								}
							}
						}else if($id==70){
							for($b=0;$b<count($array_treball);$b++){

								if($b<(count($array_treball)-1)){
									echo "
										{name: '".cambiar_accents($array_treball[$b]['Denominacio_es'])."',
										y: ".str_replace('%','',str_replace(',','.',$array_treball[$b]['OCUP_EIVISSA'])).",
										sliced: false,";

											echo "color: 'rgba(255,255,255,1)',";



										echo "
										dataLabels: {
										enabled: false
										},},";

								}else{
									echo "
										{name: '".cambiar_accents($array_treball[$b]['Denominacio_es'])."',
										y: ".str_replace('%','',str_replace(',','.',$array_treball[$b]['OCUP_EIVISSA'])).",
										sliced: false,";

										echo "color: 'rgba(255,255,255,1)',";

										echo "
										dataLabels: {
										enabled: false
									},}";
								}
							}
						}else if($id==71){
							for($b=0;$b<count($array_treball);$b++){

								if($b<(count($array_treball)-1)){
									echo "
										{name: '".cambiar_accents($array_treball[$b]['Denominacio_es'])."',
										y: ".str_replace('%','',str_replace(',','.',$array_treball[$b]['OCUP_FORMENTERA'])).",
										sliced: false,";

											echo "color: 'rgba(255,255,255,1)',";



										echo "
										dataLabels: {
										enabled: false
										},},";

								}else{
									echo "
										{name: '".cambiar_accents($array_treball[$b]['Denominacio_es'])."',
										y: ".str_replace('%','',str_replace(',','.',$array_treball[$b]['OCUP_FORMENTERA'])).",
										sliced: false,";

										echo "color: 'rgba(255,255,255,1)',";

										echo "
										dataLabels: {
										enabled: false
									},}";
								}
							}
						}
						echo "
						],
						states: {
							hover: {
								enabled: false
							}
						},
						point: {
							events: {
								mouseOver: function () {
									this.options.oldColor = this.color;";

										if($x==4){
											echo "this.graphic.attr(\"fill\", \"rgba(68,68,68,1)\");";
										}else if($x==7){
											echo "this.graphic.attr(\"fill\", \"rgba(255,161,1,1)\");";

										}else if($x==5){
											echo "this.graphic.attr(\"fill\", \"rgba(204,204,204,1)\");";

										}else {
											echo "this.graphic.attr(\"fill\", \"rgba(255,198,100,1)\");";

										}


									echo "
								},
								mouseOut: function () {
									this.graphic.attr(\"fill\", this.options.oldColor);
								}
							}
						},
						colors: ['#666666', '#FFC664', '#CCCCCC', '#FFA101',]
					}]
				});";
				//gràfic formatge teixit empresarial
				echo "$('#container_teixit_".$x."').highcharts({
					chart: {
						plotBackgroundColor: null,
						plotBorderWidth: null,
						plotShadow: false
					},
					title: false,";



					echo "
					
					tooltip: {
						//pointFormat: '<b>{point.percentage:.1f}%</b>',
						formatter: function (tooltip) {
							return '<span style=\"font-size:10px;\">' + this.point.name + '</span><br/><b>'+Highcharts.numberFormat(this.point.y,1,',','.') + '%</b>';
						}
					},
					plotOptions: {
						pie: {
							allowPointSelect: true,
							cursor: 'pointer',";
							if($x==4){
											echo "borderColor: 'rgba(160,160,160,1)',";
										}else if($x==7){
											echo "borderColor: 'rgba(255,161,1,1)',";
										}else if($x==5){
											echo "borderColor: 'rgba(204,204,204,1)',";
										}else {
											echo "borderColor: 'rgba(255,198,100,1)',";
										}
							echo "				

							borderWidth:1,
							dataLabels: {
								enabled: false
							},
							showInLegend: false
						}
					},
					series: [{
						type: 'pie',
						name: ' ',
						data: [";

						if($id==72){
							for($b=0;$b<count($array_treball);$b++){

								if($b<(count($array_treball)-1)){
									echo "
										{name: '".cambiar_accents($array_treball[$b]['Denominacio_es'])."',
										y: ".str_replace('%','',str_replace(',','.',$array_treball[$b]['EMP_ILLES_BALEARS'])).",
										sliced: false,";

											echo "color: 'rgba(255,255,255,1)',";



										echo "
										dataLabels: {
										enabled: false
										},},";

								}else{
									echo "
										{name: '".cambiar_accents($array_treball[$b]['Denominacio_es'])."',
										y: ".str_replace('%','',str_replace(',','.',$array_treball[$b]['EMP_ILLES_BALEARS'])).",
										sliced: false,";

										echo "color: 'rgba(255,255,255,1)',";

										echo "
										dataLabels: {
										enabled: false
									},}";
								}
							}
						}else if($id==68){
							for($b=0;$b<count($array_treball);$b++){

								if($b<(count($array_treball)-1)){
									echo "
										{name: '".cambiar_accents($array_treball[$b]['Denominacio_es'])."',
										y: ".str_replace('%','',str_replace(',','.',$array_treball[$b]['EMP_MALLORCA'])).",
										sliced: false,";

											echo "color: 'rgba(255,255,255,1)',";



										echo "
										dataLabels: {
										enabled: false
										},},";

								}else{
									echo "
										{name: '".cambiar_accents($array_treball[$b]['Denominacio_es'])."',
										y: ".str_replace('%','',str_replace(',','.',$array_treball[$b]['EMP_MALLORCA'])).",
										sliced: false,";

										echo "color: 'rgba(255,255,255,1)',";

										echo "
										dataLabels: {
										enabled: false
									},}";
								}
							}
						}else if($id==69){
							for($b=0;$b<count($array_treball);$b++){

								if($b<(count($array_treball)-1)){
									echo "
										{name: '".cambiar_accents($array_treball[$b]['Denominacio_es'])."',
										y: ".str_replace('%','',str_replace(',','.',$array_treball[$b]['EMP_MENORCA'])).",
										sliced: false,";

											echo "color: 'rgba(255,255,255,1)',";



										echo "
										dataLabels: {
										enabled: false
										},},";

								}else{
									echo "
										{name: '".cambiar_accents($array_treball[$b]['Denominacio_es'])."',
										y: ".str_replace('%','',str_replace(',','.',$array_treball[$b]['EMP_MENORCA'])).",
										sliced: false,";

										echo "color: 'rgba(255,255,255,1)',";

										echo "
										dataLabels: {
										enabled: false
									},}";
								}
							}
						}else if($id==70){
							for($b=0;$b<count($array_treball);$b++){

								if($b<(count($array_treball)-1)){
									echo "
										{name: '".cambiar_accents($array_treball[$b]['Denominacio_es'])."',
										y: ".str_replace('%','',str_replace(',','.',$array_treball[$b]['EMP_EIVISSA'])).",
										sliced: false,";

											echo "color: 'rgba(255,255,255,1)',";



										echo "
										dataLabels: {
										enabled: false
										},},";

								}else{
									echo "
										{name: '".cambiar_accents($array_treball[$b]['Denominacio_es'])."',
										y: ".str_replace('%','',str_replace(',','.',$array_treball[$b]['EMP_EIVISSA'])).",
										sliced: false,";

										echo "color: 'rgba(255,255,255,1)',";

										echo "
										dataLabels: {
										enabled: false
									},}";
								}
							}
						}else if($id==71){


							for($b=0;$b<count($array_treball);$b++){

								if($b<(count($array_treball)-1)	){
									echo "
										{name: '".cambiar_accents($array_treball[$b]['Denominacio_es'])."',
										y: ".str_replace('%','',str_replace(',','.',$array_treball[$b]['EMP_FORMENTERA'])).",
										sliced: false,";

											echo "color: 'rgba(255,255,255,1)',";



										echo "
										dataLabels: {
										enabled: false
										},},";

								}else{
									echo "
										{name: '".cambiar_accents($array_treball[$b]['Denominacio_es'])."',
										y: ".str_replace('%','',str_replace(',','.',$array_treball[$b]['EMP_FORMENTERA'])).",
										sliced: false,";

										echo "color: 'rgba(255,255,255,1)',";

										echo "
										dataLabels: {
										enabled: false
									},}";
								}
							}
						}
						else{
							/*Municipis*/
							$query_municipi = $mysqli->query("SELECT id, municipi FROM taula_infografia_2024 WHERE id=".$id);
							$municipi = mysqli_fetch_array($query_municipi);
							$nom_municipi = str_replace("ç","s",str_replace(" ","_",eliminar_accents(cambiar_accents($municipi['municipi']))));
							if ($id==62){
								$nom_municipi="Eivissa_m";
							}
							$entro =0;
							for($b=0;$b<count($array_treball);$b++){
								if ($array_treball[$b]['EMP_'.$nom_municipi]!="" && $array_treball[$b]['EMP_'.$nom_municipi]!="-" && $array_treball[$b]['EMP_'.$nom_municipi]!="0,0%"){
									if ($id==62){
										$nom_municipi = "Eivissa_m";
									}
									$entro = 1;
									if($b<(count($array_treball)-1)){
										echo "
											{name: '".cambiar_accents($array_treball[$b]['Denominacio_es'])."',
											y: ".str_replace('%','',str_replace(',','.',$array_treball[$b]['EMP_'.$nom_municipi])).",
											sliced: false,";
												echo "color: 'rgba(255,255,255,1)',";
											echo "
											dataLabels: {
											enabled: false
											},},";

									}else{
										echo "
											{name: '".cambiar_accents($array_treball[$b]['Denominacio_es'])."',
											y: ".str_replace('%','',str_replace(',','.',$array_treball[$b]['EMP_'.$nom_municipi])).",
											sliced: false,";

											echo "color: 'rgba(255,255,255,1)',";

											echo "
											dataLabels: {
											enabled: false
										},}";
									}
								}
							}
						}


						echo "





						],
						states: {
							hover: {
								enabled: false
							}
						},
						point: {
							events: {
								mouseOver: function () {
									this.options.oldColor = this.color;";

										if($x==4){
											echo "this.graphic.attr(\"fill\", \"rgba(68,68,68,1)\");";
										}else if($x==7){
											echo "this.graphic.attr(\"fill\", \"rgba(255,161,1,1)\");";

										}else if($x==5){
											echo "this.graphic.attr(\"fill\", \"rgba(204,204,204,1)\");";

										}else {
											echo "this.graphic.attr(\"fill\", \"rgba(255,198,100,1)\");";

										}


									echo "
								},
								mouseOut: function () {
									this.graphic.attr(\"fill\", this.options.oldColor);
								}
							}
						},
						colors: ['#666666', '#FFC664', '#CCCCCC', '#FFA101',]
					}]
				});";
			}else{
				//Municipis
				
				echo "$('#container_treball_".$x."').highcharts({
					chart: {
						plotBackgroundColor: null,
						plotBorderWidth: null,
						plotShadow: false
					},
					title: false,";



					echo "
					
					tooltip: {
						//pointFormat: '<b>{point.percentage:.1f}%</b>',
						formatter: function (tooltip) {
							return '<span style=\"font-size:10px;\">' + this.point.name + '</span><br/><b>'+Highcharts.numberFormat(this.point.y,1,',','.') + '%</b>';
						}
					},
					plotOptions: {
						pie: {
							allowPointSelect: true,
							cursor: 'pointer',";
							if($x==4){
											echo "borderColor: 'rgba(160,160,160,1)',";
										}else if($x==7){
											echo "borderColor: 'rgba(255,161,1,1)',";
										}else if($x==5){
											echo "borderColor: 'rgba(204,204,204,1)',";
										}else {
											echo "borderColor: 'rgba(255,198,100,1)',";
										}
							echo "				

							borderWidth:1,
							dataLabels: {
								enabled: false
							},
							showInLegend: false
						}
					},
					series: [{
						type: 'pie',
						name: ' ',
						data: [";
							/*Municipis*/
							$query_municipi = $mysqli->query("SELECT id, municipi FROM taula_infografia_2024 WHERE id=".$id);
							$municipi = mysqli_fetch_array($query_municipi);
							$nom_municipi = str_replace("ç","s",str_replace(" ","_",eliminar_accents(cambiar_accents($municipi['municipi']))));
							if ($id==62){
								$nom_municipi="Eivissa_m";
							}
							$entro = 0;
							for($b=0;$b<count($array_treball);$b++){
								if ($array_treball[$b]['OCUP_'.$nom_municipi]!="" && $array_treball[$b]['OCUP_'.$nom_municipi]!="-" && $array_treball[$b]['OCUP_'.$nom_municipi]!="0,0%"){
									$entro  =1;
									if($b<(count($array_treball)-1)){
											echo "
												{name: '".cambiar_accents($array_treball[$b]['Denominacio_es'])."',
												y: ".str_replace('%','',str_replace(',','.',$array_treball[$b]['OCUP_'.$nom_municipi])).",
												sliced: false,";
													echo "color: 'rgba(255,255,255,1)',";
												echo "
												dataLabels: {
												enabled: false
												},},";

										}else{
											echo "
												{name: '".cambiar_accents($array_treball[$b]['Denominacio_es'])."',
												y: ".str_replace('%','',str_replace(',','.',$array_treball[$b]['OCUP_'.$nom_municipi])).",
												sliced: false,";

												echo "color: 'rgba(255,255,255,1)',";

												echo "
												dataLabels: {
												enabled: false
											},}";
										}
								}
							}
						echo "
						],
						states: {
							hover: {
								enabled: false
							}
						},
						point: {
							events: {
								mouseOver: function () {
									this.options.oldColor = this.color;";

										if($x==4){
											echo "this.graphic.attr(\"fill\", \"rgba(68,68,68,1)\");";
										}else if($x==7){
											echo "this.graphic.attr(\"fill\", \"rgba(255,161,1,1)\");";

										}else if($x==5){
											echo "this.graphic.attr(\"fill\", \"rgba(204,204,204,1)\");";

										}else {
											echo "this.graphic.attr(\"fill\", \"rgba(255,198,100,1)\");";

										}


									echo "
								},
								mouseOut: function () {
									this.graphic.attr(\"fill\", this.options.oldColor);
								}
							}
						},
						colors: ['#666666', '#FFC664', '#CCCCCC', '#FFA101',]
					}]
				});";
				if ($entro ==0){
					echo "$('#container_treball_".$x."').hide();";
					echo "$('#a_container_treball_".$x."').hide();";
				}
				
				echo "$('#container_teixit_".$x."').highcharts({
					chart: {
						plotBackgroundColor: null,
						plotBorderWidth: null,
						plotShadow: false
					},
					title: false,";



					echo "
					
					tooltip: {
						//pointFormat: '<b>{point.percentage:.1f}%</b>',
						formatter: function (tooltip) {
							return '<span style=\"font-size:10px;\">' + this.point.name + '</span><br/><b>'+Highcharts.numberFormat(this.point.y,1,',','.') + '%</b>';
						}
					},
					plotOptions: {
						pie: {
							allowPointSelect: true,
							cursor: 'pointer',";
							if($x==4){
								echo "borderColor: 'rgba(160,160,160,1)',";
							}else if($x==7){
								echo "borderColor: 'rgba(255,161,1,1)',";
							}else if($x==5){
								echo "borderColor: 'rgba(204,204,204,1)',";
							}else {
								echo "borderColor: 'rgba(255,198,100,1)',";
							}
							echo "				

							borderWidth:1,
							dataLabels: {
								enabled: false
							},
							showInLegend: false
						}
					},
					series: [{
						type: 'pie',
						name: ' ',
						data: [";
							/*Municipis*/
							$query_municipi = $mysqli->query("SELECT id, municipi FROM taula_infografia_2024 WHERE id=".$id);
							$municipi = mysqli_fetch_array($query_municipi);
							$nom_municipi = str_replace("ç","s",str_replace(" ","_",eliminar_accents(cambiar_accents($municipi['municipi']))));
							if ($id==62){
								$nom_municipi="Eivissa_m";
							}
							$entro = 0;
							for($b=0;$b<count($array_treball);$b++){
								if ($array_treball[$b]['EMP_'.$nom_municipi]!="" && $array_treball[$b]['EMP_'.$nom_municipi]!="-" && $array_treball[$b]['EMP_'.$nom_municipi]!="0,0%"){
									$entro = 1;
									if($b<(count($array_treball)-1)){
										echo "
											{name: '".cambiar_accents($array_treball[$b]['Denominacio_es'])."',
											y: ".str_replace('%','',str_replace(',','.',$array_treball[$b]['EMP_'.$nom_municipi])).",
											sliced: false,";
												echo "color: 'rgba(255,255,255,1)',";
											echo "
											dataLabels: {
											enabled: false
											},},";

									}else{
										echo "
											{name: '".cambiar_accents($array_treball[$b]['Denominacio_es'])."',
											y: ".str_replace('%','',str_replace(',','.',$array_treball[$b]['EMP_'.$nom_municipi])).",
											sliced: false,";

											echo "color: 'rgba(255,255,255,1)',";

											echo "
											dataLabels: {
											enabled: false
										},}";
									}
								}
							}
						echo "
						],
						states: {
							hover: {
								enabled: false
							}
						},
						point: {
							events: {
								mouseOver: function () {
									this.options.oldColor = this.color;";

										if($x==4){
											echo "this.graphic.attr(\"fill\", \"rgba(68,68,68,1)\");";
										}else if($x==7){
											echo "this.graphic.attr(\"fill\", \"rgba(255,161,1,1)\");";

										}else if($x==5){
											echo "this.graphic.attr(\"fill\", \"rgba(204,204,204,1)\");";

										}else {
											echo "this.graphic.attr(\"fill\", \"rgba(255,198,100,1)\");";

										}


									echo "
								},
								mouseOut: function () {
									this.graphic.attr(\"fill\", this.options.oldColor);
								}
							}
						},
						colors: ['#666666', '#FFC664', '#CCCCCC', '#FFA101',]
					}]
				});";
				if ($entro ==0){
			 		echo "$('#container_teixit_".$x."').hide();";
					echo "$('#a_container_teixit_".$x."').hide();";
				}
			}
	}else{
			 echo "$('#container_treball_".$x."').hide();";
			 echo "$('#container_teixit_".$x."').hide();";
			 echo "$('#a_container_treball_".$x."').hide();";
			 echo "$('#a_container_teixit_".$x."').hide();";
		}
echo "		
    });

});";
}

?>

//////////////////////////
			
//FI ESTHER 08092022

//Diagrama de barres <strong>serveis</strong>//
<?php

$array_branques_serv = array();
for($x2=8;$x2<23;$x2++){



unset($array_branques_serv);
$array_branques_serv = array();
$query_branques_serv = $mysqli->query("SELECT * FROM taula_branques_2024 WHERE ID=".$x2." ORDER BY id_bd");
//echo $query_branques;

//$i_branques=0;
while($row_branques_serv = mysqli_fetch_assoc($query_branques_serv)){
  $array_branques_serv[] = $row_branques_serv;
  //echo $array_branques[$i_branques]['Denominacio_cast'].'<br>';
  //$i_branques++;
}


echo "$(function () {
	Highcharts.setOptions({
			lang: {
				decimalPoint: ','
		}
	});
    $('#container_".$x2."').highcharts({
        chart: {
            type: 'column'
			
        },
        title: {
            text: 'Aportación al VAB de los servicios',
			style: {
                    fontSize: '13px',
					color:'#444'
                }
        },
        subtitle: {
            <!--text: 'Font: <a href=\"//impulsabalears.org\">Impulsa</a>'-->
        },
        xAxis: {
			
            type: 'category',
            labels: {
				enabled: true,
                rotation: -90,
                style: {
                    fontSize: '1px',
					color:'#ffffff',
					marginBottom:20
                }
            },
			categories: ['1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12', '13', '14']
        },
        yAxis: {
            min: 0,
            title: {
                text: ''
            }
        },
        legend: {
            enabled: false
        },";
		
		if($x2==8){
			echo "colors: ['#ffa101','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff'],";
		}elseif($x2==9){
			echo "colors: ['#ffffff','#ffa101','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff'],";
		}elseif($x2==10){
			echo "colors: ['#ffffff','#ffffff','#ffa101','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff'],";
		}elseif($x2==11){
			echo "colors: ['#ffffff','#ffffff','#ffffff','#ffa101','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff'],";
		}elseif($x2==12){
			echo "colors: ['#ffffff','#ffffff','#ffffff','#ffffff','#ffa101','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff'],";
		}elseif($x2==13){
			echo "colors: ['#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffa101','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff'],";
		}elseif($x2==14){
			echo "colors: ['#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffa101','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff'],";
		}elseif($x2==15){
			echo "colors: ['#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffa101','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff'],";
		}elseif($x2==16){
			echo "colors: ['#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffa101','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff'],";
		}elseif($x2==17){
			echo "colors: ['#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffa101','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff'],";
		}elseif($x2==18){
			echo "colors: ['#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffa101','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff'],";
		}elseif($x2==19){
			echo "colors: ['#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffa101','#ffffff','#ffffff','#ffffff','#ffffff'],";
		}elseif($x2==20){
			echo "colors: ['#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffa101','#ffffff','#ffffff','#ffffff'],";
		}elseif($x2==21){
			echo "colors: ['#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffa101','#ffffff','#ffffff'],";
		}elseif($x2==22){
			echo "colors: ['#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffa101','#ffffff'],";
		}
		
		
        echo "tooltip: {
            pointFormat: '<b>{point.y:.1f}%</b>'
        },
		
		plotOptions: {  
                      column: {
                          animation:false,  
						  shadow:false,
						  borderWidth:1,
                          borderColor: '#ffa101', 
						  dashStyle: 'dash'
                      },
					  series: {
                		  colorByPoint: true
            		  },
					  /*formatter: function() {
							return Highcharts.numberFormat(this.y, 1, ',', '.') + '%';
					  }*/
                  },
				  
        series: [{
            name: '',
            data: [
                ['Comercio y reparaciones', ".str_replace(',','.',substr($array_dades[0]['percent_esp_product_2_s1'],0,4))."],
                ['Transporte y almacenaje', ".str_replace(',','.',substr($array_dades[0]['percent_esp_product_2_s2'],0,4))."],
                ['Alojamiento y restauración', ".str_replace(',','.',substr($array_dades[0]['percent_esp_product_2_s3'],0,4))."],
                ['Información y comunicaciones', ".str_replace(',','.',substr($array_dades[0]['percent_esp_product_2_s4'],0,4))."],
                ['Act. financieras y de seguros', ".str_replace(',','.',substr($array_dades[0]['percent_esp_product_2_s5'],0,4))."],
                ['Act. inmobiliarias', ".str_replace(',','.',substr($array_dades[0]['percent_esp_product_2_s6'],0,4))."],
                ['Act profesionales, científicas y técnicas', ".str_replace(',','.',substr($array_dades[0]['percent_esp_product_2_s7'],0,4))."],
                ['Act. administrativas y auxiliares', ".str_replace(',','.',substr($array_dades[0]['percent_esp_product_2_s8'],0,4))."],
                ['Adm. pública, defensa y seguridad social', ".str_replace(',','.',substr($array_dades[0]['percent_esp_product_2_s9'],0,4))."],
                ['Educación', ".str_replace(',','.',substr($array_dades[0]['percent_esp_product_2_s10'],0,4))."],
                ['Sanidad y servicios sociales', ".str_replace(',','.',substr($array_dades[0]['percent_esp_product_2_s11'],0,4))."],
                ['Act. artísticas, recreativas y de entretenimiento', ".str_replace(',','.',substr($array_dades[0]['percent_esp_product_2_s12'],0,4))."],
                ['Otros servicios', ".str_replace(',','.',substr($array_dades[0]['percent_esp_product_2_s13'],0,4))."],
                ['Act. de los hogares (servicios domésticos y autoproducción)', ".str_replace(',','.',substr($array_dades[0]['percent_esp_product_2_s14'],0,4))."]
              
            ],
			
			
            dataLabels: {
                enabled: false,
                rotation: -90,
                color: '#FFFFFF',
                align: 'right',
                format: '{point.y:.1f}', // one decimal
                y: 10, // 10 pixels down from the top
                style: {
                    fontSize: '13px'
                }
            }
        }]
    });";
	
	if(!empty($array_branques_serv)){
		 echo "$('#container_branques_".$x2."').highcharts({
            chart: {
                plotBackgroundColor: null,
                plotBorderWidth: null,
                plotShadow: false
            },
            title: {";
			
		
				echo "text: 'Distribución por ramas de actividad',
					style: {
						fontSize: '13px',
						color:'#444'
                }";
			
			
			
			echo "
            },
            tooltip: {
                //pointFormat: '<b>{point.percentage:.1f}%</b>',
				formatter: function (tooltip) {
					return '<span style=\"font-size:10px;\">' + this.point.name + '</span><br/><b>'+Highcharts.numberFormat(this.point.y,1,',','.') + '%</b>';
				}
            },
            plotOptions: {
                pie: {
                    allowPointSelect: true,
                    cursor: 'pointer',";
					
									echo "borderColor: 'rgba(255,161,1,1)',";
								
					echo "				
					
					borderWidth:1,
                    dataLabels: {
                        enabled: false
                    },
                    showInLegend: false
                }
            },
            series: [{
                type: 'pie',
                name: ' ',
                data: [";
				
				if($id==72){
					for($b=0;$b<count($array_branques_serv);$b++){
						
						if($b<(count($array_branques_serv)-1)){
							echo "
								{name: '".cambiar_accents($array_branques_serv[$b]['Denominacio_es'])."',
								y: ".str_replace('%','',str_replace(',','.',$array_branques_serv[$b]['VAB_ILLES_BALEARS'])).",
								sliced: false,";
								
									echo "color: 'rgba(255,255,255,1)',";
								
								
								
								echo "
								dataLabels: {
								enabled: false
								},},";
						
						}else{
							echo "
								{name: '".cambiar_accents($array_branques_serv[$b]['Denominacio_es'])."',
								y: ".str_replace('%','',str_replace(',','.',$array_branques_serv[$b]['VAB_ILLES_BALEARS'])).",
								sliced: false,";
								
								echo "color: 'rgba(255,255,255,1)',";
								
								echo "
								dataLabels: {
								enabled: false
							},}";
						}
					}
				}else if($id==68){
					for($b=0;$b<count($array_branques_serv);$b++){
						
						if($b<(count($array_branques_serv)-1)){
							echo "
								{name: '".cambiar_accents($array_branques_serv[$b]['Denominacio_es'])."',
								y: ".str_replace('%','',str_replace(',','.',$array_branques_serv[$b]['VAB_MALLORCA'])).",
								sliced: false,";
								
									echo "color: 'rgba(255,255,255,1)',";
								
								
								
								echo "
								dataLabels: {
								enabled: false
								},},";
						
						}else{
							echo "
								{name: '".cambiar_accents($array_branques_serv[$b]['Denominacio_es'])."',
								y: ".str_replace('%','',str_replace(',','.',$array_branques_serv[$b]['VAB_MALLORCA'])).",
								sliced: false,";
								
								echo "color: 'rgba(255,255,255,1)',";
								
								echo "
								dataLabels: {
								enabled: false
							},}";
						}
					}
				}else if($id==69){
					for($b=0;$b<count($array_branques_serv);$b++){
						
						if($b<(count($array_branques_serv)-1)){
							echo "
								{name: '".cambiar_accents($array_branques_serv[$b]['Denominacio_es'])."',
								y: ".str_replace('%','',str_replace(',','.',$array_branques_serv[$b]['VAB_MENORCA'])).",
								sliced: false,";
								
									echo "color: 'rgba(255,255,255,1)',";
								
								
								
								echo "
								dataLabels: {
								enabled: false
								},},";
						
						}else{
							echo "
								{name: '".cambiar_accents($array_branques_serv[$b]['Denominacio_es'])."',
								y: ".str_replace('%','',str_replace(',','.',$array_branques_serv[$b]['VAB_MENORCA'])).",
								sliced: false,";
								
								echo "color: 'rgba(255,255,255,1)',";
								
								echo "
								dataLabels: {
								enabled: false
							},}";
						}
					}
				}else if($id==70){
					for($b=0;$b<count($array_branques_serv);$b++){
						
						if($b<(count($array_branques_serv)-1)){
							echo "
								{name: '".cambiar_accents($array_branques_serv[$b]['Denominacio_es'])."',
								y: ".str_replace('%','',str_replace(',','.',$array_branques_serv[$b]['VAB_EIVISSA'])).",
								sliced: false,";
								
									echo "color: 'rgba(255,255,255,1)',";
								
								
								
								echo "
								dataLabels: {
								enabled: false
								},},";
						
						}else{
							echo "
								{name: '".cambiar_accents($array_branques_serv[$b]['Denominacio_es'])."',
								y: ".str_replace('%','',str_replace(',','.',$array_branques_serv[$b]['VAB_EIVISSA'])).",
								sliced: false,";
								
								echo "color: 'rgba(255,255,255,1)',";
								
								echo "
								dataLabels: {
								enabled: false
							},}";
						}
					}
				}else if($id==71){
					
					for($b=0;$b<count($array_branques_serv);$b++){
						
						if($b<(count($array_branques_serv)-1)){
							echo "
								{name: '".cambiar_accents($array_branques_serv[$b]['Denominacio_es'])."',
								y: ".str_replace('%','',str_replace(',','.',$array_branques_serv[$b]['VAB_FORMENTERA'])).",
								sliced: false,";
								
									echo "color: 'rgba(255,255,255,1)',";
								
								
								
								echo "
								dataLabels: {
								enabled: false
								},},";
						
						}else{
							echo "
								{name: '".cambiar_accents($array_branques_serv[$b]['Denominacio_es'])."',
								y: ".str_replace('%','',str_replace(',','.',$array_branques_serv[$b]['VAB_FORMENTERA'])).",
								sliced: false,";
								
								echo "color: 'rgba(255,255,255,1)',";
								
								echo "
								dataLabels: {
								enabled: false
							},}";
						}
					}
				}
				else{
					/*Municipis*/
					$query_municipi = $mysqli->query("SELECT id, municipi FROM taula_infografia_2024 WHERE id=".$id);
					$municipi = mysqli_fetch_array($query_municipi);
					$nom_municipi = str_replace("ç","s",str_replace(" ","_",eliminar_accents(cambiar_accents($municipi['municipi']))));
					if ($id==62){
						$nom_municipi="Eivissa_m";
					}
					$entro =0;
					for($b=0;$b<count($array_branques_serv);$b++){
						if ($array_branques_serv[$b]['VAB_'.$nom_municipi]!="" && $array_branques_serv[$b]['VAB_'.$nom_municipi]!="-" && $array_branques_serv[$b]['VAB_'.$nom_municipi]!="0,0%"){
							if ($id==62){
								$nom_municipi = "Eivissa_m";
							}
							$entro = 1;
							if($b<(count($array_branques_serv)-1)){
								echo "
									{name: '".cambiar_accents($array_branques_serv[$b]['Denominacio_es'])."',
									y: ".str_replace('%','',str_replace(',','.',$array_branques_serv[$b]['VAB_'.$nom_municipi])).",
									sliced: false,";
										echo "color: 'rgba(255,255,255,1)',";
									echo "
									dataLabels: {
									enabled: false
									},},";

							}else{
								echo "
									{name: '".cambiar_accents($array_branques_serv[$b]['Denominacio_es'])."',
									y: ".str_replace('%','',str_replace(',','.',$array_branques_serv[$b]['VAB_'.$nom_municipi])).",
									sliced: false,";

									echo "color: 'rgba(255,255,255,1)',";

									echo "
									dataLabels: {
									enabled: false
								},}";
							}
						}
					}
				}
				
				
				echo "
                    
                    
					
					
                    
                ],
				states: {
                    hover: {
                        enabled: false
                    }
                },
				point: {
                    events: {
                        mouseOver: function () {
                            this.options.oldColor = this.color;";
							
								
									echo "this.graphic.attr(\"fill\", \"rgba(255,161,1,1)\");";
									
								
							
							
							echo "
                        },
                        mouseOut: function () {
                            this.graphic.attr(\"fill\", this.options.oldColor);
                        }
                    }
                },
				colors: ['#666666', '#FFC664', '#CCCCCC', '#FFA101',]
            }]
        });";
		
		}else{
			 echo "$('#container_branques_".$x2."').hide();";
		}
	
	echo "
});

/////////////////////////////

";

}
?>

//////////////////////////

//Diagrama de indússtria//
<?php
$array_branques_ind = array();
for($x3=23;$x3<27;$x3++){

unset($array_branques_ind);
$array_branques_ind = array();
$query_branques_ind = $mysqli->query("SELECT * FROM taula_branques_2024 WHERE ID=".$x3." ORDER BY id_bd");
//echo $query_branques;

//$i_branques=0;
while($row_branques_ind = mysqli_fetch_assoc($query_branques_ind)){
  $array_branques_ind[] = $row_branques_ind;
  //echo $array_branques[$i_branques]['Denominacio_cast'].'<br>';
  //$i_branques++;
}

echo "$(function () {
	Highcharts.setOptions({
					lang: {
						decimalPoint: ','
				}
			});
    $('#container_".$x3."').highcharts({
        chart: {
            type: 'column'
			
        },
        title: {
            text: 'Aportació al VAB industrial',
			style: {
                    fontSize: '13px',
					color:'#444'
                }
        },
        subtitle: {
            <!--text: 'Font: <a href=\"//impulsabalears.org\">Impulsa</a>'-->
        },
        xAxis: {
			
            type: 'category',
            labels: {
				enabled: true,
                rotation: -90,
                style: {
                    fontSize: '1px',
					color:'#ffffff',
					marginBottom:20
                }
            },
			categories: ['1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12', '13', '14', '15']
        },
        yAxis: {
            min: 0,
            title: {
                text: ''
            }
        },
        legend: {
            enabled: false
        },";
		
		if($x3==23){
			echo "colors: ['#ffc664','#ffffff','#ffffff','#ffffff'],";
		}elseif($x3==24){
			echo "colors: ['#ffffff','#ffc664','#ffffff','#ffffff'],";
		}elseif($x3==25){
			echo "colors: ['#ffffff','#ffffff','#ffc664','#ffffff'],";
		}elseif($x3==26){
			echo "colors: ['#ffffff','#ffffff','#ffffff','#ffc664'],";
		}
		
		
        echo "tooltip: {
						pointFormat: '<b>{point.y:.1f}%</b>',
						formatter: function() {
							return Highcharts.numberFormat(this.y, 1, ',', '.') + '%';
						}
        			},
		
		plotOptions: {  
                      column: {
                          animation:false,  
						  shadow:false,
						  borderWidth:1,
                          borderColor: '#ffc664', 
						  dashStyle: 'dash'
                      },
					  series: {
                		  colorByPoint: true
            		  }
                  },
				  
        series: [{
            name: '',
            data: [
                ['Indústria extractiva', ".str_replace(',','.',substr($array_dades[0]['percent_esp_product_2_i1'],0,4))."],
                ['Indústria manufacturera', ".str_replace(',','.',substr($array_dades[0]['percent_esp_product_2_i2'],0,4))."],
                ['Subministrament energètic', ".str_replace(',','.',substr($array_dades[0]['percent_esp_product_2_i3'],0,4))."],
                ['Subministrament d\'aigua, sanejament i reciclatge', ".str_replace(',','.',substr($array_dades[0]['percent_esp_product_2_i4'],0,4))."]
               
              
            ],
			
			
            dataLabels: {
                enabled: false,
                rotation: -90,
                color: '#FFFFFF',
                align: 'right',
                format: '{point.y:.1f}', // one decimal
                y: 10, // 10 pixels down from the top
                style: {
                    fontSize: '13px'
                }
            }
        }]
    });";
	
	if(!empty($array_branques_ind)){
		 echo "$('#container_branques_".$x3."').highcharts({
            chart: {
                plotBackgroundColor: null,
                plotBorderWidth: null,
                plotShadow: false
            },
            title: {";
			
		
				echo "text: 'Distribución por ramas de actividad',
					style: {
						fontSize: '13px',
						color:'#444'
                }";
			
			
			
			echo "
            },
            tooltip: {
                //pointFormat: '<b>{point.percentage:.1f}%</b>',
				formatter: function (tooltip) {
					return '<span style=\"font-size:10px;\">' + this.point.name + '</span><br/><b>'+Highcharts.numberFormat(this.point.y,1,',','.') + '%</b>';
				}
            },
            plotOptions: {
                pie: {
                    allowPointSelect: true,
                    cursor: 'pointer',";
					
									echo "borderColor: 'rgba(255,198,100,1)',";
								
					echo "				
					
					borderWidth:1,
                    dataLabels: {
                        enabled: false
                    },
                    showInLegend: false
                }
            },
            series: [{
                type: 'pie',
                name: ' ',
                data: [";
				
				if($id==72){
					for($b=0;$b<count($array_branques_ind);$b++){
						
						if($b<(count($array_branques_ind)-1)){
							echo "
								{name: '".cambiar_accents($array_branques_ind[$b]['Denominacio_es'])."',
								y: ".str_replace('%','',str_replace(',','.',$array_branques_ind[$b]['VAB_ILLES_BALEARS'])).",
								sliced: false,";
								
									echo "color: 'rgba(255,255,255,1)',";
								
								
								
								echo "
								dataLabels: {
								enabled: false
								},},";
						
						}else{
							echo "
								{name: '".cambiar_accents($array_branques_ind[$b]['Denominacio_es'])."',
								y: ".str_replace('%','',str_replace(',','.',$array_branques_ind[$b]['VAB_ILLES_BALEARS'])).",
								sliced: false,";
								
								echo "color: 'rgba(255,255,255,1)',";
								
								echo "
								dataLabels: {
								enabled: false
							},}";
						}
					}
				}else if($id==68){
					for($b=0;$b<count($array_branques_ind);$b++){
						
						if($b<(count($array_branques_ind)-1)){
							echo "
								{name: '".cambiar_accents($array_branques_ind[$b]['Denominacio_es'])."',
								y: ".str_replace('%','',str_replace(',','.',$array_branques_ind[$b]['VAB_MALLORCA'])).",
								sliced: false,";
								
									echo "color: 'rgba(255,255,255,1)',";
								
								
								
								echo "
								dataLabels: {
								enabled: false
								},},";
						
						}else{
							echo "
								{name: '".cambiar_accents($array_branques_ind[$b]['Denominacio_es'])."',
								y: ".str_replace('%','',str_replace(',','.',$array_branques_ind[$b]['VAB_MALLORCA'])).",
								sliced: false,";
								
								echo "color: 'rgba(255,255,255,1)',";
								
								echo "
								dataLabels: {
								enabled: false
							},}";
						}
					}
				}else if($id==69){
					for($b=0;$b<count($array_branques_ind);$b++){
						
						if($b<(count($array_branques_ind)-1)){
							echo "
								{name: '".cambiar_accents($array_branques_ind[$b]['Denominacio_es'])."',
								y: ".str_replace('%','',str_replace(',','.',$array_branques_ind[$b]['VAB_MENORCA'])).",
								sliced: false,";
								
									echo "color: 'rgba(255,255,255,1)',";
								
								
								
								echo "
								dataLabels: {
								enabled: false
								},},";
						
						}else{
							echo "
								{name: '".cambiar_accents($array_branques_ind[$b]['Denominacio_es'])."',
								y: ".str_replace('%','',str_replace(',','.',$array_branques_ind[$b]['VAB_MENORCA'])).",
								sliced: false,";
								
								echo "color: 'rgba(255,255,255,1)',";
								
								echo "
								dataLabels: {
								enabled: false
							},}";
						}
					}
				}else if($id==70){
					for($b=0;$b<count($array_branques_ind);$b++){
						
						if($b<(count($array_branques_ind)-1)){
							echo "
								{name: '".cambiar_accents($array_branques_ind[$b]['Denominacio_es'])."',
								y: ".str_replace('%','',str_replace(',','.',$array_branques_ind[$b]['VAB_EIVISSA'])).",
								sliced: false,";
								
									echo "color: 'rgba(255,255,255,1)',";
								
								
								
								echo "
								dataLabels: {
								enabled: false
								},},";
						
						}else{
							echo "
								{name: '".cambiar_accents($array_branques_ind[$b]['Denominacio_es'])."',
								y: ".str_replace('%','',str_replace(',','.',$array_branques_ind[$b]['VAB_EIVISSA'])).",
								sliced: false,";
								
								echo "color: 'rgba(255,255,255,1)',";
								
								echo "
								dataLabels: {
								enabled: false
							},}";
						}
					}
				}else if($id==71){
					
					for($b=0;$b<count($array_branques_ind);$b++){
						
						if($b<(count($array_branques_ind)-1)){
							echo "
								{name: '".cambiar_accents($array_branques_ind[$b]['Denominacio_es'])."',
								y: ".str_replace('%','',str_replace(',','.',$array_branques_ind[$b]['VAB_FORMENTERA'])).",
								sliced: false,";
								
									echo "color: 'rgba(255,255,255,1)',";
								
								
								
								echo "
								dataLabels: {
								enabled: false
								},},";
						
						}else{
							echo "
								{name: '".cambiar_accents($array_branques_ind[$b]['Denominacio_es'])."',
								y: ".str_replace('%','',str_replace(',','.',$array_branques_ind[$b]['VAB_FORMENTERA'])).",
								sliced: false,";
								
								echo "color: 'rgba(255,255,255,1)',";
								
								echo "
								dataLabels: {
								enabled: false
							},}";
						}
					}
				}
				else{
					/*Municipis*/
					$query_municipi = $mysqli->query("SELECT id, municipi FROM taula_infografia_2024 WHERE id=".$id);
					$municipi = mysqli_fetch_array($query_municipi);
					$nom_municipi = str_replace("ç","s",str_replace(" ","_",eliminar_accents(cambiar_accents($municipi['municipi']))));
					if ($id==62){
						$nom_municipi="Eivissa_m";
					}
					$entro =0;
					for($b=0;$b<count($array_branques_ind);$b++){
						if ($array_branques_ind[$b]['VAB_'.$nom_municipi]!="" && $array_branques_ind[$b]['VAB_'.$nom_municipi]!="-" && $array_branques_ind[$b]['VAB_'.$nom_municipi]!="0,0%"){
							if ($id==62){
								$nom_municipi = "Eivissa_m";
							}
							$entro = 1;
							if($b<(count($array_branques_ind)-1)){
								echo "
									{name: '".cambiar_accents($array_branques_ind[$b]['Denominacio_es'])."',
									y: ".str_replace('%','',str_replace(',','.',$array_branques_ind[$b]['VAB_'.$nom_municipi])).",
									sliced: false,";
										echo "color: 'rgba(255,255,255,1)',";
									echo "
									dataLabels: {
									enabled: false
									},},";

							}else{
								echo "
									{name: '".cambiar_accents($array_branques_ind[$b]['Denominacio_es'])."',
									y: ".str_replace('%','',str_replace(',','.',$array_branques_ind[$b]['VAB_'.$nom_municipi])).",
									sliced: false,";

									echo "color: 'rgba(255,255,255,1)',";

									echo "
									dataLabels: {
									enabled: false
								},}";
							}
						}
					}
				}
				
				
				echo "
                    
                    
					
					
                    
                ],
				states: {
                    hover: {
                        enabled: false
                    }
                },
				point: {
                    events: {
                        mouseOver: function () {
                            this.options.oldColor = this.color;";
							
								if($x3==4){
									echo "this.graphic.attr(\"fill\", \"rgba(68,68,68,1)\");";
								}else if($x3==7){
									echo "this.graphic.attr(\"fill\", \"rgba(255,161,1,1)\");";
									
								}else if($x3==5){
									echo "this.graphic.attr(\"fill\", \"rgba(204,204,204,1)\");";
									
								}else {
									echo "this.graphic.attr(\"fill\", \"rgba(255,198,100,1)\");";
									
								}
							
							
							echo "
                        },
                        mouseOut: function () {
                            this.graphic.attr(\"fill\", this.options.oldColor);
                        }
                    }
                },
				colors: ['#666666', '#FFC664', '#CCCCCC', '#FFA101',]
            }]
        });";
		
		}else{
			 echo "$('#container_branques_".$x3."').hide();";
		}
	
	echo "
});

/////////////////////////////

";

}
?>

//INICI ESTHER 08092022
//Diagrama formatge treball/teixits subsectors indústria
<?php
$array_treball_ind = array();
for($x3=23;$x3<27;$x3++){

unset($array_treball_ind);
$array_treball_ind = array();
$query_treball_ind = $mysqli->query("SELECT * FROM taula_branques_2024 WHERE ID=".$x3." ORDER BY id_bd");
//echo $query_branques;

//$i_branques=0;
while($row_treball_ind = mysqli_fetch_assoc($query_treball_ind)){
  $array_treball_ind[] = $row_treball_ind;
  //echo $array_branques[$i_branques]['Denominacio_cast'].'<br>';
  //$i_branques++;
}

echo "$(function () {
	Highcharts.setOptions({
					lang: {
						decimalPoint: ','
				}
			});
    ";
	
	if(!empty($array_treball_ind)){
		if ($id>=68 && $id<=72){
			 echo "$('#container_treball_".$x3."').highcharts({
				chart: {
					plotBackgroundColor: null,
					plotBorderWidth: null,
					plotShadow: false
				},
				title: false,
				tooltip: {
					//pointFormat: '<b>{point.percentage:.1f}%</b>',
					formatter: function (tooltip) {
						return '<span style=\"font-size:10px;\">' + this.point.name + '</span><br/><b>'+Highcharts.numberFormat(this.point.y,1,',','.') + '%</b>';
					}
				},
				plotOptions: {
					pie: {
						allowPointSelect: true,
						cursor: 'pointer',";

										echo "borderColor: 'rgba(255,198,100,1)',";

						echo "				

						borderWidth:1,
						dataLabels: {
							enabled: false
						},
						showInLegend: false
					}
				},
				series: [{
					type: 'pie',
					name: ' ',
					data: [";

					if($id==72){
						for($b=0;$b<count($array_treball_ind);$b++){

							if($b<(count($array_treball_ind)-1)){
								echo "
									{name: '".cambiar_accents($array_treball_ind[$b]['Denominacio_es'])."',
									y: ".str_replace('%','',str_replace(',','.',$array_treball_ind[$b]['OCUP_ILLES_BALEARS'])).",
									sliced: false,";

										echo "color: 'rgba(255,255,255,1)',";



									echo "
									dataLabels: {
									enabled: false
									},},";

							}else{
								echo "
									{name: '".cambiar_accents($array_treball_ind[$b]['Denominacio_es'])."',
									y: ".str_replace('%','',str_replace(',','.',$array_treball_ind[$b]['OCUP_ILLES_BALEARS'])).",
									sliced: false,";

									echo "color: 'rgba(255,255,255,1)',";

									echo "
									dataLabels: {
									enabled: false
								},}";
							}
						}
					}else if($id==68){
						for($b=0;$b<count($array_treball_ind);$b++){

							if($b<(count($array_treball_ind)-1)){
								echo "
									{name: '".cambiar_accents($array_treball_ind[$b]['Denominacio_es'])."',
									y: ".str_replace('%','',str_replace(',','.',$array_treball_ind[$b]['OCUP_MALLORCA'])).",
									sliced: false,";

										echo "color: 'rgba(255,255,255,1)',";



									echo "
									dataLabels: {
									enabled: false
									},},";

							}else{
								echo "
									{name: '".cambiar_accents($array_treball_ind[$b]['Denominacio_es'])."',
									y: ".str_replace('%','',str_replace(',','.',$array_treball_ind[$b]['OCUP_MALLORCA'])).",
									sliced: false,";

									echo "color: 'rgba(255,255,255,1)',";

									echo "
									dataLabels: {
									enabled: false
								},}";
							}
						}
					}else if($id==69){
						for($b=0;$b<count($array_treball_ind);$b++){

							if($b<(count($array_treball_ind)-1)){
								echo "
									{name: '".cambiar_accents($array_treball_ind[$b]['Denominacio_es'])."',
									y: ".str_replace('%','',str_replace(',','.',$array_treball_ind[$b]['OCUP_MENORCA'])).",
									sliced: false,";

										echo "color: 'rgba(255,255,255,1)',";



									echo "
									dataLabels: {
									enabled: false
									},},";

							}else{
								echo "
									{name: '".cambiar_accents($array_treball_ind[$b]['Denominacio_es'])."',
									y: ".str_replace('%','',str_replace(',','.',$array_treball_ind[$b]['OCUP_MENORCA'])).",
									sliced: false,";

									echo "color: 'rgba(255,255,255,1)',";

									echo "
									dataLabels: {
									enabled: false
								},}";
							}
						}
					}else if($id==70){
						for($b=0;$b<count($array_treball_ind);$b++){

							if($b<(count($array_treball_ind)-1)){
								echo "
									{name: '".cambiar_accents($array_treball_ind[$b]['Denominacio_es'])."',
									y: ".str_replace('%','',str_replace(',','.',$array_treball_ind[$b]['OCUP_EIVISSA'])).",
									sliced: false,";

										echo "color: 'rgba(255,255,255,1)',";



									echo "
									dataLabels: {
									enabled: false
									},},";

							}else{
								echo "
									{name: '".cambiar_accents($array_treball_ind[$b]['Denominacio_es'])."',
									y: ".str_replace('%','',str_replace(',','.',$array_treball_ind[$b]['OCUP_EIVISSA'])).",
									sliced: false,";

									echo "color: 'rgba(255,255,255,1)',";

									echo "
									dataLabels: {
									enabled: false
								},}";
							}
						}
					}else if($id==71){
						for($b=0;$b<count($array_treball_ind);$b++){

							if($b<(count($array_treball_ind)-1)){
								echo "
									{name: '".cambiar_accents($array_treball_ind[$b]['Denominacio_es'])."',
									y: ".str_replace('%','',str_replace(',','.',$array_treball_ind[$b]['OCUP_FORMENTERA'])).",
									sliced: false,";

										echo "color: 'rgba(255,255,255,1)',";



									echo "
									dataLabels: {
									enabled: false
									},},";

							}else{
								echo "
									{name: '".cambiar_accents($array_treball_ind[$b]['Denominacio_es'])."',
									y: ".str_replace('%','',str_replace(',','.',$array_treball_ind[$b]['OCUP_FORMENTERA'])).",
									sliced: false,";

									echo "color: 'rgba(255,255,255,1)',";

									echo "
									dataLabels: {
									enabled: false
								},}";
							}
						}
					}


					echo "





					],
					states: {
						hover: {
							enabled: false
						}
					},
					point: {
						events: {
							mouseOver: function () {
								this.options.oldColor = this.color;";

									echo "this.graphic.attr(\"fill\", \"rgba(255,198,100,1)\");";


								echo "
							},
							mouseOut: function () {
								this.graphic.attr(\"fill\", this.options.oldColor);
							}
						}
					},
					colors: ['#666666', '#FFC664', '#CCCCCC', '#FFA101',]
				}]
			});";

			echo "$('#container_teixit_".$x3."').highcharts({
				chart: {
					plotBackgroundColor: null,
					plotBorderWidth: null,
					plotShadow: false
				},
				title: false,
				tooltip: {
					//pointFormat: '<b>{point.percentage:.1f}%</b>',
					formatter: function (tooltip) {
						return '<span style=\"font-size:10px;\">' + this.point.name + '</span><br/><b>'+Highcharts.numberFormat(this.point.y,1,',','.') + '%</b>';
					}
				},
				plotOptions: {
					pie: {
						allowPointSelect: true,
						cursor: 'pointer',";
								if ($x3>=23 and $x3<27) 
										echo "borderColor: 'rgba(255,198,100,1)',";
									else
										echo "borderColor: 'rgba(255,161,1,1)',";
										

						echo "				

						borderWidth:1,
						dataLabels: {
							enabled: false
						},
						showInLegend: false
					}
				},
				series: [{
					type: 'pie',
					name: ' ',
					data: [";

					if($id==72){
						for($b=0;$b<count($array_treball_ind);$b++){

							if($b<(count($array_treball_ind)-1)){
								echo "
									{name: '".cambiar_accents($array_treball_ind[$b]['Denominacio_es'])."',
									y: ".str_replace('%','',str_replace(',','.',$array_treball_ind[$b]['EMP_ILLES_BALEARS'])).",
									sliced: false,";

										echo "color: 'rgba(255,255,255,1)',";



									echo "
									dataLabels: {
									enabled: false
									},},";

							}else{
								echo "
									{name: '".cambiar_accents($array_treball_ind[$b]['Denominacio_es'])."',
									y: ".str_replace('%','',str_replace(',','.',$array_treball_ind[$b]['EMP_ILLES_BALEARS'])).",
									sliced: false,";

									echo "color: 'rgba(255,255,255,1)',";

									echo "
									dataLabels: {
									enabled: false
								},}";
							}
						}
					}else if($id==68){
						for($b=0;$b<count($array_treball_ind);$b++){

							if($b<(count($array_treball_ind)-1)){
								echo "
									{name: '".cambiar_accents($array_treball_ind[$b]['Denominacio_es'])."',
									y: ".str_replace('%','',str_replace(',','.',$array_treball_ind[$b]['EMP_MALLORCA'])).",
									sliced: false,";

										echo "color: 'rgba(255,255,255,1)',";



									echo "
									dataLabels: {
									enabled: false
									},},";

							}else{
								echo "
									{name: '".cambiar_accents($array_treball_ind[$b]['Denominacio_es'])."',
									y: ".str_replace('%','',str_replace(',','.',$array_treball_ind[$b]['EMP_MALLORCA'])).",
									sliced: false,";

									echo "color: 'rgba(255,255,255,1)',";

									echo "
									dataLabels: {
									enabled: false
								},}";
							}
						}
					}else if($id==69){
						for($b=0;$b<count($array_treball_ind);$b++){

							if($b<(count($array_treball_ind)-1)){
								echo "
									{name: '".cambiar_accents($array_treball_ind[$b]['Denominacio_es'])."',
									y: ".str_replace('%','',str_replace(',','.',$array_treball_ind[$b]['EMP_MENORCA'])).",
									sliced: false,";

										echo "color: 'rgba(255,255,255,1)',";



									echo "
									dataLabels: {
									enabled: false
									},},";

							}else{
								echo "
									{name: '".cambiar_accents($array_treball_ind[$b]['Denominacio_es'])."',
									y: ".str_replace('%','',str_replace(',','.',$array_treball_ind[$b]['EMP_MENORCA'])).",
									sliced: false,";

									echo "color: 'rgba(255,255,255,1)',";

									echo "
									dataLabels: {
									enabled: false
								},}";
							}
						}
					}else if($id==70){
						for($b=0;$b<count($array_treball_ind);$b++){

							if($b<(count($array_treball_ind)-1)){
								echo "
									{name: '".cambiar_accents($array_treball_ind[$b]['Denominacio_es'])."',
									y: ".str_replace('%','',str_replace(',','.',$array_treball_ind[$b]['EMP_EIVISSA'])).",
									sliced: false,";

										echo "color: 'rgba(255,255,255,1)',";



									echo "
									dataLabels: {
									enabled: false
									},},";

							}else{
								echo "
									{name: '".cambiar_accents($array_treball_ind[$b]['Denominacio_es'])."',
									y: ".str_replace('%','',str_replace(',','.',$array_treball_ind[$b]['EMP_EIVISSA'])).",
									sliced: false,";

									echo "color: 'rgba(255,255,255,1)',";

									echo "
									dataLabels: {
									enabled: false
								},}";
							}
						}
					}else if($id==71){
						for($b=0;$b<count($array_treball_ind);$b++){
									if($array_treball_ind[$b]['EMP_FORMENTERA']!="" 
									   && $array_treball_ind[$b]['EMP_FORMENTERA']!="-"
									   && $array_treball_ind[$b]['EMP_FORMENTERA']!="0,0%"){
/*****AJJA --> AQUÍ*****/
							if($b<(count($array_treball_ind)-1)){
								echo "
									{name: '".cambiar_accents($array_treball_ind[$b]['Denominacio_es'])."',
									y: ".str_replace('%','',str_replace(',','.',$array_treball_ind[$b]['EMP_FORMENTERA'])).",
									sliced: false,";

										echo "color: 'rgba(255,255,255,1)',";



									echo "
									dataLabels: {
									enabled: false
									},},";

							}else{
								echo "
									{name: '".cambiar_accents($array_treball_ind[$b]['Denominacio_es'])."',
									y: ".str_replace('%','',str_replace(',','.',$array_treball_ind[$b]['EMP_FORMENTERA'])).",
									sliced: false,";

									echo "color: 'rgba(255,255,255,1)',";

									echo "
									dataLabels: {
									enabled: false
								},}";
							}
						}
						}
					}


					echo "





					],
					states: {
						hover: {
							enabled: false
						}
					},
					point: {
						events: {
							mouseOver: function () {
								this.options.oldColor = this.color;";

									if ($x3>=23 and $x3<27) 
										echo "this.graphic.attr(\"fill\", \"rgba(255,198,100,1)\");";
									else
										echo "this.graphic.attr(\"fill\", \"rgba(255,161,1,1)\");";


								echo "
							},
							mouseOut: function () {
								this.graphic.attr(\"fill\", this.options.oldColor);
							}
						}
					},
					colors: ['#666666', '#FFC664', '#CCCCCC', '#FFA101',]
				}]
			});";
		}else{
			$query_municipi = $mysqli->query("SELECT id, municipi FROM taula_infografia_2024 WHERE id=".$id);
			$municipi = mysqli_fetch_array($query_municipi);
			$nom_municipi = str_replace("ç","s",str_replace(" ","_",eliminar_accents(cambiar_accents($municipi['municipi']))));
			if ($id == 62) {
				$nom_municipi = "Eivissa_m";
			}
			//Municipis
					echo "$('#container_treball_".$x3."').highcharts({
						chart: {
							plotBackgroundColor: null,
							plotBorderWidth: null,
							plotShadow: false
						},
						title: false,
						tooltip: {
							//pointFormat: '<b>{point.percentage:.1f}%</b>',
							formatter: function (tooltip) {
								return '<span style=\"font-size:10px;\">' + this.point.name + '</span><br/><b>'+Highcharts.numberFormat(this.point.y,1,',','.') + '%</b>';
							}
						},
						plotOptions: {
							pie: {
								allowPointSelect: true,
								cursor: 'pointer',";
									if ($x3>=23 and $x3<27) 
										echo "borderColor: 'rgba(255,198,100,1)',";
									else
										echo "borderColor: 'rgba(255,161,1,1)',";

								echo "				

								borderWidth:1,
								dataLabels: {
									enabled: false
								},
								showInLegend: false
							}
						},
						series: [{
							type: 'pie',
							name: ' ',
							data: [";
								$entro = 0;
								for($b=0;$b<count($array_treball_ind);$b++){
									if($array_treball_ind[$b]['OCUP_'.$nom_municipi]!="" 
									   && $array_treball_ind[$b]['OCUP_'.$nom_municipi]!="-"
									   && $array_treball_ind[$b]['OCUP_'.$nom_municipi]!="0,0%"){
											$entro = 1;
											if($b<(count($array_treball_ind)-1)){
												echo "
													{name: '".cambiar_accents($array_treball_ind[$b]['Denominacio_es'])."',
													y: ".str_replace('%','',str_replace(',','.',$array_treball_ind[$b]['OCUP_'.$nom_municipi])).",
													sliced: false,";
														echo "color: 'rgba(255,255,255,1)',";
													echo "
													dataLabels: {
													enabled: false
													},},";

											}else{
												echo "
													{name: '".cambiar_accents($array_treball_ind[$b]['Denominacio_es'])."',
													y: ".str_replace('%','',str_replace(',','.',$array_treball_ind[$b]['OCUP_'.$nom_municipi])).",
													sliced: false,";

													echo "color: 'rgba(255,255,255,1)',";

													echo "
													dataLabels: {
													enabled: false
												},}";
											}
									}
								}

							echo "
							],
							states: {
								hover: {
									enabled: false
								}
							},
							point: {
								events: {
									mouseOver: function () {
										this.options.oldColor = this.color;";
											if ($x3>=23 and $x3<27) 
												echo "this.graphic.attr(\"fill\", \"rgba(255,198,100,1)\");";
											else
												echo "this.graphic.attr(\"fill\", \"rgba(255,161,1,1)\");";


										echo "
									},
									mouseOut: function () {
										this.graphic.attr(\"fill\", this.options.oldColor);
									}
								}
							},
							colors: ['#666666', '#FFC664', '#CCCCCC', '#FFA101',]
						}]
					});";
				
			if ($entro == 0 || number_format($array_dades[0]['ocupats_i'.($x3-22)], 0, '.', '.')==0){
				echo "$('#container_treball_".$x3."').hide();";
				echo "$('#a_container_treball_".$x3."').hide();";
			}
			
			echo "$('#container_teixit_".$x3."').highcharts({
						chart: {
							plotBackgroundColor: null,
							plotBorderWidth: null,
							plotShadow: false
						},
						title: false,
						tooltip: {
							//pointFormat: '<b>{point.percentage:.1f}%</b>',
							formatter: function (tooltip) {
								return '<span style=\"font-size:10px;\">' + this.point.name + '</span><br/><b>'+Highcharts.numberFormat(this.point.y,1,',','.') + '%</b>';
							}
						},
						plotOptions: {
							pie: {
								allowPointSelect: true,
								cursor: 'pointer',";

												echo "borderColor: 'rgba(255,198,100,1)',";

								echo "				

								borderWidth:1,
								dataLabels: {
									enabled: false
								},
								showInLegend: false
							}
						},
						series: [{
							type: 'pie',
							name: ' ',
							data: [";
								$entro = 0;
								for($b=0;$b<count($array_treball_ind);$b++){
									if($array_treball_ind[$b]['EMP_'.$nom_municipi]!="" 
									   && $array_treball_ind[$b]['EMP_'.$nom_municipi]!="-"
									   && $array_treball_ind[$b]['EMP_'.$nom_municipi]!="0,0%"){
											$entro = 1;
											if($b<(count($array_treball_ind)-1)){
												echo "
													{name: '".cambiar_accents($array_treball_ind[$b]['Denominacio_es'])."',
													y: ".str_replace('%','',str_replace(',','.',$array_treball_ind[$b]['EMP_'.$nom_municipi])).",
													sliced: false,";
														echo "color: 'rgba(255,255,255,1)',";
													echo "
													dataLabels: {
													enabled: false
													},},";

											}else{
												echo "
													{name: '".cambiar_accents($array_treball_ind[$b]['Denominacio_es'])."',
													y: ".str_replace('%','',str_replace(',','.',$array_treball_ind[$b]['EMP_'.$nom_municipi])).",
													sliced: false,";

													echo "color: 'rgba(255,255,255,1)',";

													echo "
													dataLabels: {
													enabled: false
												},}";
											}
									}
								}
							echo "
							],
							states: {
								hover: {
									enabled: false
								}
							},
							point: {
								events: {
									mouseOver: function () {
										this.options.oldColor = this.color;";

											echo "this.graphic.attr(\"fill\", \"rgba(255,198,100,1)\");";


										echo "
									},
									mouseOut: function () {
										this.graphic.attr(\"fill\", this.options.oldColor);
									}
								}
							},
							colors: ['#666666', '#FFC664', '#CCCCCC', '#FFA101',]
						}]
					});";
			if ($entro == 0 || number_format(round(str_replace(',','.',$array_dades[0]['empreses_i'.($x3-22)]),0), 0, '.', '.')==0){
				echo "$('#container_teixit_".$x3."').hide();";
				echo "$('#a_container_teixit_".$x3."').hide();";
			}
		}
		
	}else{
		 echo "$('#container_treball_".$x3."').hide();";
		 echo "$('#container_teixit_".$x3."').hide();";
		 echo "$('#a_container_treball_".$x3."').hide();";
		 echo "$('#a_container_teixit_".$x3."').hide();";
	}
	
	echo "
});

/////////////////////////////

";

}
?>
//FI ESTHER 08092022
			
//////////////////////////

//Diagrama de barres serveis//
<?php

for($x2=8;$x2<23;$x2++){

echo "$(function () {
	Highcharts.setOptions({
					lang: {
						decimalPoint: ','
				}
			});
    $('#container_".$x2."').highcharts({
        chart: {
            type: 'column'
			
        },
        title: {
            text: 'Aportación al VAB de los servicios',
			style: {
                    fontSize: '13px',
					color:'#444'
                }
        },
        subtitle: {
            <!--text: 'Fuente: <a href=\"//impulsabalears.org\">Impulsa</a>'-->
        },
        xAxis: {
			
            type: 'category',
            labels: {
				enabled: true,
                rotation: -90,
                style: {
                    fontSize: '1px',
					color:'#ffffff',
					marginBottom:20
                }
            },
			categories: ['1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12', '13', '14']
        },
        yAxis: {
            min: 0,
            title: {
                text: ''
            }
        },
        legend: {
            enabled: false
        },";
		
		if($x2==8){
			echo "colors: ['#ffa101','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff'],";
		}elseif($x2==9){
			echo "colors: ['#ffffff','#ffa101','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff'],";
		}elseif($x2==10){
			echo "colors: ['#ffffff','#ffffff','#ffa101','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff'],";
		}elseif($x2==11){
			echo "colors: ['#ffffff','#ffffff','#ffffff','#ffa101','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff'],";
		}elseif($x2==12){
			echo "colors: ['#ffffff','#ffffff','#ffffff','#ffffff','#ffa101','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff'],";
		}elseif($x2==13){
			echo "colors: ['#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffa101','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff'],";
		}elseif($x2==14){
			echo "colors: ['#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffa101','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff'],";
		}elseif($x2==15){
			echo "colors: ['#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffa101','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff'],";
		}elseif($x2==16){
			echo "colors: ['#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffa101','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff'],";
		}elseif($x2==17){
			echo "colors: ['#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffa101','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff'],";
		}elseif($x2==18){
			echo "colors: ['#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffa101','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff'],";
		}elseif($x2==19){
			echo "colors: ['#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffa101','#ffffff','#ffffff','#ffffff','#ffffff'],";
		}elseif($x2==20){
			echo "colors: ['#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffa101','#ffffff','#ffffff','#ffffff'],";
		}elseif($x2==21){
			echo "colors: ['#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffa101','#ffffff','#ffffff'],";
		}elseif($x2==22){
			echo "colors: ['#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffa101','#ffffff'],";
		}
		
		
        echo "tooltip: {
            pointFormat: '<b>{point.y:.1f}%</b>',
        },
		
		plotOptions: {  
                      column: {
                          animation:false,  
						  shadow:false,
						  borderWidth:1,
                          borderColor: '#ffa101', 
						  dashStyle: 'dash'
                      },
					  series: {
                		  colorByPoint: true
            		  }
                  },
				  
        series: [{
            name: '',
            data: [
                ['Comercio y reparaciones', ".str_replace(',','.',substr($array_dades[0]['percent_esp_product_2_s1'],0,4))."],
                ['Transporte y almacenaje', ".str_replace(',','.',substr($array_dades[0]['percent_esp_product_2_s2'],0,4))."],
                ['Alojamiento y restauración', ".str_replace(',','.',substr($array_dades[0]['percent_esp_product_2_s3'],0,4))."],
                ['Información y comunicaciones', ".str_replace(',','.',substr($array_dades[0]['percent_esp_product_2_s4'],0,4))."],
                ['Act. financieras y de seguros', ".str_replace(',','.',substr($array_dades[0]['percent_esp_product_2_s5'],0,4))."],
                ['Act. inmobiliarias', ".str_replace(',','.',substr($array_dades[0]['percent_esp_product_2_s6'],0,4))."],
                ['Act. profesionales, científicas y técnicas', ".str_replace(',','.',substr($array_dades[0]['percent_esp_product_2_s7'],0,4))."],
                ['Act. administrativas y auxiliares', ".str_replace(',','.',substr($array_dades[0]['percent_esp_product_2_s8'],0,4))."],
                ['Adm. pública, defensa y seguridad social', ".str_replace(',','.',substr($array_dades[0]['percent_esp_product_2_s9'],0,4))."],
                ['Educación', ".str_replace(',','.',substr($array_dades[0]['percent_esp_product_2_s10'],0,4))."],
                ['Sanidad y servicios sociales', ".str_replace(',','.',substr($array_dades[0]['percent_esp_product_2_s11'],0,4))."],
                ['Act. artísticas, recreativas y de entretenimiento', ".str_replace(',','.',substr($array_dades[0]['percent_esp_product_2_s12'],0,4))."],
                ['Otros servicios', ".str_replace(',','.',substr($array_dades[0]['percent_esp_product_2_s13'],0,4))."],
                ['Act. de los hogares (servicios domésticos y autoproducción)', ".str_replace(',','.',substr($array_dades[0]['percent_esp_product_2_s14'],0,4))."]
              
            ],
			
			
            dataLabels: {
                enabled: false,
                rotation: -90,
                color: '#FFFFFF',
                align: 'right',
                format: '{point.y:.1f}', // one decimal
                y: 10, // 10 pixels down from the top
                style: {
                    fontSize: '13px'
                }
            }
        }]
    });
});

/////////////////////////////

";

}
?>

//////////////////////////

//INICI ESTHER 08092022
//Diagrama formatge treball subsectors serveis
<?php
$array_treball_ind = array();
for($x3=8;$x3<23;$x3++){

unset($array_treball_ind);
$array_treball_ind = array();
$query_treball_ind = $mysqli->query("SELECT * FROM taula_branques_2024 WHERE ID=".$x3." ORDER BY id_bd");
//echo $query_branques;

//$i_branques=0;
while($row_treball_ind = mysqli_fetch_assoc($query_treball_ind)){
  $array_treball_ind[] = $row_treball_ind;
  //echo $array_branques[$i_branques]['Denominacio_cast'].'<br>';
  //$i_branques++;
}

echo "$(function () {
	Highcharts.setOptions({
					lang: {
						decimalPoint: ','
				}
			});
    ";
	
	if(!empty($array_treball_ind)){
		if ($id>=68 && $id<=72){
			 echo "$('#container_treball_".$x3."').highcharts({
				chart: {
					plotBackgroundColor: null,
					plotBorderWidth: null,
					plotShadow: false
				},
				title: false,
				tooltip: {
					//pointFormat: '<b>{point.percentage:.1f}%</b>',
					formatter: function (tooltip) {
						return '<span style=\"font-size:10px;\">' + this.point.name + '</span><br/><b>'+Highcharts.numberFormat(this.point.y,1,',','.') + '%</b>';
					}
				},
				plotOptions: {
					pie: {
						allowPointSelect: true,
						cursor: 'pointer',";

										echo "borderColor: 'rgba(255,161,1,1)',";

						echo "				

						borderWidth:1,
						dataLabels: {
							enabled: false
						},
						showInLegend: false
					}
				},
				series: [{
					type: 'pie',
					name: ' ',
					data: [";

					if($id==72){
						for($b=0;$b<count($array_treball_ind);$b++){

							if($b<(count($array_treball_ind)-1)){
								echo "
									{name: '".cambiar_accents($array_treball_ind[$b]['Denominacio_es'])."',
									y: ".str_replace('%','',str_replace(',','.',$array_treball_ind[$b]['OCUP_ILLES_BALEARS'])).",
									sliced: false,";

										echo "color: 'rgba(255,255,255,1)',";



									echo "
									dataLabels: {
									enabled: false
									},},";

							}else{
								echo "
									{name: '".cambiar_accents($array_treball_ind[$b]['Denominacio_es'])."',
									y: ".str_replace('%','',str_replace(',','.',$array_treball_ind[$b]['OCUP_ILLES_BALEARS'])).",
									sliced: false,";

									echo "color: 'rgba(255,255,255,1)',";

									echo "
									dataLabels: {
									enabled: false
								},}";
							}
						}
					}else if($id==68){
						for($b=0;$b<count($array_treball_ind);$b++){

							if($b<(count($array_treball_ind)-1)){
								echo "
									{name: '".cambiar_accents($array_treball_ind[$b]['Denominacio_es'])."',
									y: ".str_replace('%','',str_replace(',','.',$array_treball_ind[$b]['OCUP_MALLORCA'])).",
									sliced: false,";

										echo "color: 'rgba(255,255,255,1)',";



									echo "
									dataLabels: {
									enabled: false
									},},";

							}else{
								echo "
									{name: '".cambiar_accents($array_treball_ind[$b]['Denominacio_es'])."',
									y: ".str_replace('%','',str_replace(',','.',$array_treball_ind[$b]['OCUP_MALLORCA'])).",
									sliced: false,";

									echo "color: 'rgba(255,255,255,1)',";

									echo "
									dataLabels: {
									enabled: false
								},}";
							}
						}
					}else if($id==69){
						for($b=0;$b<count($array_treball_ind);$b++){

							if($b<(count($array_treball_ind)-1)){
								echo "
									{name: '".cambiar_accents($array_treball_ind[$b]['Denominacio_es'])."',
									y: ".str_replace('%','',str_replace(',','.',$array_treball_ind[$b]['OCUP_MENORCA'])).",
									sliced: false,";

										echo "color: 'rgba(255,255,255,1)',";



									echo "
									dataLabels: {
									enabled: false
									},},";

							}else{
								echo "
									{name: '".cambiar_accents($array_treball_ind[$b]['Denominacio_es'])."',
									y: ".str_replace('%','',str_replace(',','.',$array_treball_ind[$b]['OCUP_MENORCA'])).",
									sliced: false,";

									echo "color: 'rgba(255,255,255,1)',";

									echo "
									dataLabels: {
									enabled: false
								},}";
							}
						}
					}else if($id==70){
						for($b=0;$b<count($array_treball_ind);$b++){

							if($b<(count($array_treball_ind)-1)){
								echo "
									{name: '".cambiar_accents($array_treball_ind[$b]['Denominacio_es'])."',
									y: ".str_replace('%','',str_replace(',','.',$array_treball_ind[$b]['OCUP_EIVISSA'])).",
									sliced: false,";

										echo "color: 'rgba(255,255,255,1)',";



									echo "
									dataLabels: {
									enabled: false
									},},";

							}else{
								echo "
									{name: '".cambiar_accents($array_treball_ind[$b]['Denominacio_es'])."',
									y: ".str_replace('%','',str_replace(',','.',$array_treball_ind[$b]['OCUP_EIVISSA'])).",
									sliced: false,";

									echo "color: 'rgba(255,255,255,1)',";

									echo "
									dataLabels: {
									enabled: false
								},}";
							}
						}
					}else if($id==71){
						for($b=0;$b<count($array_treball_ind);$b++){

							if($b<(count($array_treball_ind)-1)){
								echo "
									{name: '".cambiar_accents($array_treball_ind[$b]['Denominacio_es'])."',
									y: ".str_replace('%','',str_replace(',','.',$array_treball_ind[$b]['OCUP_FORMENTERA'])).",
									sliced: false,";

										echo "color: 'rgba(255,255,255,1)',";



									echo "
									dataLabels: {
									enabled: false
									},},";

							}else{
								echo "
									{name: '".cambiar_accents($array_treball_ind[$b]['Denominacio_es'])."',
									y: ".str_replace('%','',str_replace(',','.',$array_treball_ind[$b]['OCUP_FORMENTERA'])).",
									sliced: false,";

									echo "color: 'rgba(255,255,255,1)',";

									echo "
									dataLabels: {
									enabled: false
								},}";
							}
						}
					}


					echo "





					],
					states: {
						hover: {
							enabled: false
						}
					},
					point: {
						events: {
							mouseOver: function () {
								this.options.oldColor = this.color;";

									echo "this.graphic.attr(\"fill\", \"rgba(255,161,1,1)\");";


								echo "
							},
							mouseOut: function () {
								this.graphic.attr(\"fill\", this.options.oldColor);
							}
						}
					},
					colors: ['#666666', '#FFC664', '#CCCCCC', '#FFA101',]
				}]
			});";

			echo "$('#container_teixit_".$x3."').highcharts({
				chart: {
					plotBackgroundColor: null,
					plotBorderWidth: null,
					plotShadow: false
				},
				title: false,
				tooltip: {
					//pointFormat: '<b>{point.percentage:.1f}%</b>',
					formatter: function (tooltip) {
						return '<span style=\"font-size:10px;\">' + this.point.name + '</span><br/><b>'+Highcharts.numberFormat(this.point.y,1,',','.') + '%</b>';
					}
				},
				plotOptions: {
					pie: {
						allowPointSelect: true,
						cursor: 'pointer',";

										echo "borderColor: 'rgba(255,161,1,1)',";

						echo "				

						borderWidth:1,
						dataLabels: {
							enabled: false
						},
						showInLegend: false
					}
				},
				series: [{
					type: 'pie',
					name: ' ',
					data: [";

					if($id==72){
						for($b=0;$b<count($array_treball_ind);$b++){

							if($b<(count($array_treball_ind)-1)){
								echo "
									{name: '".cambiar_accents($array_treball_ind[$b]['Denominacio_es'])."',
									y: ".str_replace('%','',str_replace(',','.',$array_treball_ind[$b]['EMP_ILLES_BALEARS'])).",
									sliced: false,";

										echo "color: 'rgba(255,255,255,1)',";



									echo "
									dataLabels: {
									enabled: false
									},},";

							}else{
								echo "
									{name: '".cambiar_accents($array_treball_ind[$b]['Denominacio_es'])."',
									y: ".str_replace('%','',str_replace(',','.',$array_treball_ind[$b]['EMP_ILLES_BALEARS'])).",
									sliced: false,";

									echo "color: 'rgba(255,255,255,1)',";

									echo "
									dataLabels: {
									enabled: false
								},}";
							}
						}
					}else if($id==68){
						for($b=0;$b<count($array_treball_ind);$b++){

							if($b<(count($array_treball_ind)-1)){
								echo "
									{name: '".cambiar_accents($array_treball_ind[$b]['Denominacio_es'])."',
									y: ".str_replace('%','',str_replace(',','.',$array_treball_ind[$b]['EMP_MALLORCA'])).",
									sliced: false,";

										echo "color: 'rgba(255,255,255,1)',";



									echo "
									dataLabels: {
									enabled: false
									},},";

							}else{
								echo "
									{name: '".cambiar_accents($array_treball_ind[$b]['Denominacio_es'])."',
									y: ".str_replace('%','',str_replace(',','.',$array_treball_ind[$b]['EMP_MALLORCA'])).",
									sliced: false,";

									echo "color: 'rgba(255,255,255,1)',";

									echo "
									dataLabels: {
									enabled: false
								},}";
							}
						}
					}else if($id==69){
						for($b=0;$b<count($array_treball_ind);$b++){

							if($b<(count($array_treball_ind)-1)){
								echo "
									{name: '".cambiar_accents($array_treball_ind[$b]['Denominacio_es'])."',
									y: ".str_replace('%','',str_replace(',','.',$array_treball_ind[$b]['EMP_MENORCA'])).",
									sliced: false,";

										echo "color: 'rgba(255,255,255,1)',";



									echo "
									dataLabels: {
									enabled: false
									},},";

							}else{
								echo "
									{name: '".cambiar_accents($array_treball_ind[$b]['Denominacio_es'])."',
									y: ".str_replace('%','',str_replace(',','.',$array_treball_ind[$b]['EMP_MENORCA'])).",
									sliced: false,";

									echo "color: 'rgba(255,255,255,1)',";

									echo "
									dataLabels: {
									enabled: false
								},}";
							}
						}
					}else if($id==70){
						for($b=0;$b<count($array_treball_ind);$b++){

							if($b<(count($array_treball_ind)-1)){
								echo "
									{name: '".cambiar_accents($array_treball_ind[$b]['Denominacio_es'])."',
									y: ".str_replace('%','',str_replace(',','.',$array_treball_ind[$b]['EMP_EIVISSA'])).",
									sliced: false,";

										echo "color: 'rgba(255,255,255,1)',";



									echo "
									dataLabels: {
									enabled: false
									},},";

							}else{
								echo "
									{name: '".cambiar_accents($array_treball_ind[$b]['Denominacio_es'])."',
									y: ".str_replace('%','',str_replace(',','.',$array_treball_ind[$b]['EMP_EIVISSA'])).",
									sliced: false,";

									echo "color: 'rgba(255,255,255,1)',";

									echo "
									dataLabels: {
									enabled: false
								},}";
							}
						}
					}else if($id==71){
						for($b=0;$b<count($array_treball_ind);$b++){

							if($b<(count($array_treball_ind)-1)){
								echo "
									{name: '".cambiar_accents($array_treball_ind[$b]['Denominacio_es'])."',
									y: ".str_replace('%','',str_replace(',','.',$array_treball_ind[$b]['EMP_FORMENTERA'])).",
									sliced: false,";

										echo "color: 'rgba(255,255,255,1)',";



									echo "
									dataLabels: {
									enabled: false
									},},";

							}else{
								echo "
									{name: '".cambiar_accents($array_treball_ind[$b]['Denominacio_es'])."',
									y: ".str_replace('%','',str_replace(',','.',$array_treball_ind[$b]['EMP_FORMENTERA'])).",
									sliced: false,";

									echo "color: 'rgba(255,255,255,1)',";

									echo "
									dataLabels: {
									enabled: false
								},}";
							}
						}
					}


					echo "





					],
					states: {
						hover: {
							enabled: false
						}
					},
					point: {
						events: {
							mouseOver: function () {
								this.options.oldColor = this.color;";

									echo "this.graphic.attr(\"fill\", \"rgba(255,161,1,1)\");";


								echo "
							},
							mouseOut: function () {
								this.graphic.attr(\"fill\", this.options.oldColor);
							}
						}
					},
					colors: ['#666666', '#FFC664', '#CCCCCC', '#FFA101',]
				}]
			});";
		}else{
			$query_municipi = $mysqli->query("SELECT id, municipi FROM taula_infografia_2024 WHERE id=".$id);
			$municipi = mysqli_fetch_array($query_municipi);
			$nom_municipi = str_replace("ç","s",str_replace(" ","_",eliminar_accents(cambiar_accents($municipi['municipi']))));
			if ($id==62){
				$nom_municipi="Eivissa_m";
			}
			//Municipis
			echo "$('#container_treball_".$x3."').highcharts({
						chart: {
							plotBackgroundColor: null,
							plotBorderWidth: null,
							plotShadow: false
						},
						title: false,
						tooltip: {
							//pointFormat: '<b>{point.percentage:.1f}%</b>',
							formatter: function (tooltip) {
								return '<span style=\"font-size:10px;\">' + this.point.name + '</span><br/><b>'+Highcharts.numberFormat(this.point.y,1,',','.') + '%</b>';
							}
						},
						plotOptions: {
							pie: {
								allowPointSelect: true,
								cursor: 'pointer',";

												echo "borderColor: 'rgba(255,161,1,1)',";

								echo "				

								borderWidth:1,
								dataLabels: {
									enabled: false
								},
								showInLegend: false
							}
						},
						series: [{
							type: 'pie',
							name: ' ',
							data: [";
								$entro = 0;
								for($b=0;$b<count($array_treball_ind);$b++){
									if($array_treball_ind[$b]['OCUP_'.$nom_municipi]!="" 
									   && $array_treball_ind[$b]['OCUP_'.$nom_municipi]!="-"
									   && $array_treball_ind[$b]['OCUP_'.$nom_municipi]!="0,0%"){
											$entro  =1;
											if($b<(count($array_treball_ind)-1)){
												echo "
													{name: '".cambiar_accents($array_treball_ind[$b]['Denominacio_es'])."',
													y: ".str_replace('%','',str_replace(',','.',$array_treball_ind[$b]['OCUP_'.$nom_municipi])).",
													sliced: false,";
														echo "color: 'rgba(255,255,255,1)',";
													echo "
													dataLabels: {
													enabled: false
													},},";

											}else{
												echo "
													{name: '".cambiar_accents($array_treball_ind[$b]['Denominacio_es'])."',
													y: ".str_replace('%','',str_replace(',','.',$array_treball_ind[$b]['OCUP_'.$nom_municipi])).",
													sliced: false,";

													echo "color: 'rgba(255,255,255,1)',";

													echo "
													dataLabels: {
													enabled: false
												},}";
											}
									}
								}

							echo "
							],
							states: {
								hover: {
									enabled: false
								}
							},
							point: {
								events: {
									mouseOver: function () {
										this.options.oldColor = this.color;";

											echo "this.graphic.attr(\"fill\", \"rgba(255,161,1,1)\");";


										echo "
									},
									mouseOut: function () {
										this.graphic.attr(\"fill\", this.options.oldColor);
									}
								}
							},
							colors: ['#666666', '#FFC664', '#CCCCCC', '#FFA101',]
						}]
					});";
			if ($entro ==0  || number_format($array_dades[0]['ocupats_s'.($x3-7)], 0, '.', '.')==0){
				echo "$('#container_treball_".$x3."').hide();";
				echo "$('#a_container_treball_".$x3."').hide();";
			}
			echo "$('#container_teixit_".$x3."').highcharts({
						chart: {
							plotBackgroundColor: null,
							plotBorderWidth: null,
							plotShadow: false
						},
						title: false,
						tooltip: {
							//pointFormat: '<b>{point.percentage:.1f}%</b>',
							formatter: function (tooltip) {
								return '<span style=\"font-size:10px;\">' + this.point.name + '</span><br/><b>'+Highcharts.numberFormat(this.point.y,1,',','.') + '%</b>';
							}
						},
						plotOptions: {
							pie: {
								allowPointSelect: true,
								cursor: 'pointer',";

												echo "borderColor: 'rgba(255,161,1,1)',";

								echo "				

								borderWidth:1,
								dataLabels: {
									enabled: false
								},
								showInLegend: false
							}
						},
						series: [{
							type: 'pie',
							name: ' ',
							data: [";
								$entro =0;
								for($b=0;$b<count($array_treball_ind);$b++){
									if($array_treball_ind[$b]['EMP_'.$nom_municipi]!="" 
									   && $array_treball_ind[$b]['EMP_'.$nom_municipi]!="-"
									   && $array_treball_ind[$b]['EMP_'.$nom_municipi]!="0,0%"){
											$entro = 1;
											if($b<(count($array_treball_ind)-1)){
												echo "
													{name: '".cambiar_accents($array_treball_ind[$b]['Denominacio_es'])."',
													y: ".str_replace('%','',str_replace(',','.',$array_treball_ind[$b]['EMP_'.$nom_municipi])).",
													sliced: false,";
														echo "color: 'rgba(255,255,255,1)',";
													echo "
													dataLabels: {
													enabled: false
													},},";

											}else{
												echo "
													{name: '".cambiar_accents($array_treball_ind[$b]['Denominacio_es'])."',
													y: ".str_replace('%','',str_replace(',','.',$array_treball_ind[$b]['EMP_'.$nom_municipi])).",
													sliced: false,";

													echo "color: 'rgba(255,255,255,1)',";

													echo "
													dataLabels: {
													enabled: false
												},}";
											}
									}
								}

							echo "
							],
							states: {
								hover: {
									enabled: false
								}
							},
							point: {
								events: {
									mouseOver: function () {
										this.options.oldColor = this.color;";

											echo "this.graphic.attr(\"fill\", \"rgba(255,161,1,1)\");";


										echo "
									},
									mouseOut: function () {
										this.graphic.attr(\"fill\", this.options.oldColor);
									}
								}
							},
							colors: ['#666666', '#FFC664', '#CCCCCC', '#FFA101',]
						}]
					});";
			if ($entro ==0  || number_format(round(str_replace(',','.',round(str_replace(',','.',$array_dades[0]['empreses_s'.($x3-7)]),0)),0), 0, '.', '.')==0){
				echo "$('#container_teixit_".$x3."').hide();";
				echo "$('#a_container_teixit_".$x3."').hide();";
			}
		}
		
	}else{
		 echo "$('#container_treball_".$x3."').hide();";
		 echo "$('#container_teixit_".$x3."').hide();";
		 echo "$('#a_container_treball_".$x3."').hide();";
		 echo "$('#a_container_teixit_".$x3."').hide();";
	}
	
	echo "
});

/////////////////////////////

";

}
?>
//FI ESTHER 08092022
			
//Diagrama de indústria//
<?php

for($x3=23;$x3<27;$x3++){

echo "$(function () {
	Highcharts.setOptions({
					lang: {
						decimalPoint: ','
				}
			});
    $('#container_".$x3."').highcharts({
        chart: {
            type: 'column'
			
        },
        title: {
            text: 'Aportación al VAB industrial',
			style: {
                    fontSize: '13px',
					color:'#444'
                }
        },
        subtitle: {
            <!--text: 'Fuente: <a href=\"//impulsabalears.org\">Impulsa</a>'-->
        },
        xAxis: {
			
            type: 'category',
            labels: {
				enabled: true,
                rotation: -90,
                style: {
                    fontSize: '1px',
					color:'#ffffff',
					marginBottom:20
                }
            },
			categories: ['1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12', '13', '14', '15']
        },
        yAxis: {
            min: 0,
            title: {
                text: ''
            }
        },
        legend: {
            enabled: false
        },";
		
		if($x3==23){
			echo "colors: ['#ffc664','#ffffff','#ffffff','#ffffff'],";
		}elseif($x3==24){
			echo "colors: ['#ffffff','#ffc664','#ffffff','#ffffff'],";
		}elseif($x3==25){
			echo "colors: ['#ffffff','#ffffff','#ffc664','#ffffff'],";
		}elseif($x3==26){
			echo "colors: ['#ffffff','#ffffff','#ffffff','#ffc664'],";
		}
		
		
        echo "tooltip: {
            pointFormat: '<b>{point.y:.1f}%</b>',
        },
		
		plotOptions: {  
                      column: {
                          animation:false,  
						  shadow:false,
						  borderWidth:1,
                          borderColor: '#ffc664', 
						  dashStyle: 'dash'
                      },
					  series: {
                		  colorByPoint: true
            		  }
                  },
				  
        series: [{
            name: '',
            data: [
                ['Industria extractiva', ".str_replace(',','.',substr($array_dades[0]['percent_esp_product_2_i1'],0,4))."],
                ['Industria manufacturera', ".str_replace(',','.',substr($array_dades[0]['percent_esp_product_2_i2'],0,4))."],
                ['Suministro energético', ".str_replace(',','.',substr($array_dades[0]['percent_esp_product_2_i3'],0,4))."],
                ['Suministro de agua, saneamiento y reciclaje', ".str_replace(',','.',substr($array_dades[0]['percent_esp_product_2_i4'],0,4))."]
               
              
            ],
			
			
            dataLabels: {
                enabled: false,
                rotation: -90,
                color: '#FFFFFF',
                align: 'right',
                format: '{point.y:.1f}', // one decimal
                y: 10, // 10 pixels down from the top
                style: {
                    fontSize: '13px'
                }
            }
        }]
    });
});

/////////////////////////////

";

}
?>

//Subdiagrama linees serveis
<?php
	$array_taxes = array();
	unset($array_taxes);
	$array_taxes = array();
	$query_taxes = $mysqli->query("SELECT * FROM taula_taxes_2024 where id=".$id." ORDER BY id_bd");	
	//$i=0;
	while($row_taxes = mysqli_fetch_assoc($query_taxes)){
		$array_taxes[] = $row_taxes;
		//print_r($array_taxes[$i])
		//$i++;
	}
	$total="municipal";
			if($id==72){
				$total = "regional";
			}else if($id==71 || $id==70 || $id==69 || $id==68){
				$total = "insular";
			}else{
				$total= "municipal";
			}
	//CENTRAL
	
	echo "$(function () {
		Highcharts.setOptions({
			lang: {
				decimalPoint: ','
			}
		});
	";
	echo "$('#container_linea_treball_central').highcharts({
				credits: {
					enabled: false
				},
				title:{
					text:false
				},

			xAxis: {
				type: 'category',
				dateTimeLabelFormats: { // don't display the dummy year

					year: '%b'
				},
				title: {
					text: ' '
				}
			},
			yAxis: {
				labels: {
					formatter: function () {
						return Highcharts.numberFormat(this.value,1, ',', '.')+ '%';
					}
				},
				title:{
					text:false
				}
			},
			tooltip: {
				headerFormat: '<b>{series.name}</b><br>',
				formatter: function() {
					return Highcharts.numberFormat(this.y, 1, ',', '.') + '%';
				}
			},

			plotOptions: {
				spline: {
					marker: {
						enabled: true
					},
					states: {
						hover: {
							lineWidth: 3
						}
					},
				}
			},
				series: [{
					\"name\": \"Total ".$total."\",
					\"color\": \"#444444\",
					marker: {
								enabled: true,
								symbol: \"circle\"
							},
					\"data\": [";
						echo "[\"2018\",".(is_null($array_taxes[0]['var_ocup_2018_total']) ? 'null' :$array_taxes[0]['var_ocup_2018_total'])."],
							[\"2019\",".(is_null($array_taxes[0]['var_ocup_2019_total']) ? 'null' :$array_taxes[0]['var_ocup_2019_total'])."],
							[\"2020\",".(is_null($array_taxes[0]['var_ocup_2020_total']) ? 'null' :$array_taxes[0]['var_ocup_2020_total'])."],
							[\"2021\",".(is_null($array_taxes[0]['var_ocup_2021_total']) ? 'null' :$array_taxes[0]['var_ocup_2021_total'])."],
							[\"2022\",".(is_null($array_taxes[0]['var_ocup_2022_total']) ? 'null' :$array_taxes[0]['var_ocup_2022_total'])."]";
						echo "   ]";

		echo	"}
		],";
		echo 	"});";
	echo "$('#container_linea_teixit_central').highcharts({
				credits: {
					enabled: false
				},
				title:{
					text:false
				},

			xAxis: {
				type: 'category',
				dateTimeLabelFormats: { // don't display the dummy year

					year: '%b'
				},
				title: {
					text: ' '
				}
			},
			yAxis: {
				labels: {
					formatter: function () {
						return Highcharts.numberFormat(this.value,1, ',', '.')+ '%';
					}
				},
				title:{
					text:false
				}
			},
			tooltip: {
				headerFormat: '<b>{series.name}</b><br>',
				formatter: function() {
					return Highcharts.numberFormat(this.y, 1, ',', '.') + '%';
				}
			},

			plotOptions: {
				spline: {
					marker: {
						enabled: true
					},
					states: {
						hover: {
							lineWidth: 3
						}
					},
				}
			},
				series: [{
					\"name\": \"Total ".$total."\",
					\"color\": \"#444444\",
					marker: {
								enabled: true,
								symbol: \"circle\"
							},
					\"data\": [";
						echo "[\"2018\",".(is_null($array_taxes[0]['var_emp_2018_total']) ? 'null' :$array_taxes[0]['var_emp_2018_total'])."],
							[\"2019\",".(is_null($array_taxes[0]['var_emp_2019_total']) ? 'null' :$array_taxes[0]['var_emp_2019_total'])."],
							[\"2020\",".(is_null($array_taxes[0]['var_emp_2020_total']) ? 'null' :$array_taxes[0]['var_emp_2020_total'])."],
							[\"2021\",".(is_null($array_taxes[0]['var_emp_2021_total']) ? 'null' :$array_taxes[0]['var_emp_2021_total'])."],
							[\"2022\",".(is_null($array_taxes[0]['var_emp_2022_total']) ? 'null' :$array_taxes[0]['var_emp_2022_total'])."]";
						echo "   ]";

		echo	"}
		],";
		echo 	"});";
		echo 	"});";
			
	//fi central
	//if($id==72 || $id==71 || $id==70 || $id==69 || $id==68){ //illes
		//sector
		for($x=4;$x<8;$x++){
			$columna = "a";
			$sector = "Agricultura";
			//$color = "#00000";
			if($x==4){
				$columna="a";
				$sector = "Agricultura";
				//$color = "#444444";
			}elseif($x==5){
				$columna="c";
				$sector = "Construcción";
				//$color ="#cccccc";
			}elseif($x==6){
				$columna="s";
				$sector = "Servicios";
				//$color = "#ff690a";
			}elseif($x==7){
				$columna="i";
				$sector = "Industria";
				//$color = "#ffa101";
			}
			$total="municipal";
			if($id==72){
				$total = "regional";
			}else if($id==71 || $id==70 || $id==69 || $id==68){
				$total = "insular";
			}else{
				$total= "municipal";
			}
			echo "$(function () {
				Highcharts.setOptions({
					lang: {
						decimalPoint: ','
					}
				});
			";
			if(!empty($array_taxes)){
						// Build the chart
				echo "$('#container_linea_treball_".$x."').highcharts({
							credits: {
								enabled: false
							},
							title:{
								text:false
							},

						xAxis: {
							type: 'category',
							dateTimeLabelFormats: { // don't display the dummy year

								year: '%b'
							},
							title: {
								text: ' '
							}
						},
						yAxis: {
							labels: {
								formatter: function () {
									return Highcharts.numberFormat(this.value,1, ',', '.')+ '%';
								}
							},
							title:{
								text:false
							}
						},
						legend: {
							itemStyle: {
								fontWeight: 'normal'
							}
						},
						tooltip: {
							headerFormat: '<b>{series.name}</b><br>',
							formatter: function() {
								return Highcharts.numberFormat(this.y, 1, ',', '.') + '%';
							}
						},

						plotOptions: {
							spline: {
								marker: {
									enabled: true
								},
								states: {
									hover: {
										lineWidth: 3
									}
								},
							}
						},
							series: [{
								\"name\": \"".$sector."\",
								\"color\": \"#ffa101\",
								marker: {
											enabled: true
										},
								\"data\": [";
									echo "[\"2018\",".(is_null($array_taxes[0]['var_ocup_2018_'.$columna]) ? 'null' :$array_taxes[0]['var_ocup_2018_'.$columna])."],
										[\"2019\",".(is_null($array_taxes[0]['var_ocup_2019_'.$columna]) ? 'null' :$array_taxes[0]['var_ocup_2019_'.$columna])."],
										[\"2020\",".(is_null($array_taxes[0]['var_ocup_2020_'.$columna]) ? 'null' :$array_taxes[0]['var_ocup_2020_'.$columna])."],
										[\"2021\",".(is_null($array_taxes[0]['var_ocup_2021_'.$columna]) ? 'null' :$array_taxes[0]['var_ocup_2021_'.$columna])."],
										[\"2022\",".(is_null($array_taxes[0]['var_ocup_2022_'.$columna]) ? 'null' :$array_taxes[0]['var_ocup_2022_'.$columna])."]";
									echo "   ]";

					echo	"},
							{
								\"name\": \"Total ".$total."\",
								\"color\": \"#444444\",
								marker: {
											enabled: true,
											symbol: \"circle\"
										},
								\"data\": [";
									echo "[\"2018\",".(is_null($array_taxes[0]['var_ocup_2018_total']) ? 'null' :$array_taxes[0]['var_ocup_2018_total'])."],
										[\"2019\",".(is_null($array_taxes[0]['var_ocup_2019_total']) ? 'null' :$array_taxes[0]['var_ocup_2019_total'])."],
										[\"2020\",".(is_null($array_taxes[0]['var_ocup_2020_total']) ? 'null' :$array_taxes[0]['var_ocup_2020_total'])."],
										[\"2021\",".(is_null($array_taxes[0]['var_ocup_2021_total']) ? 'null' :$array_taxes[0]['var_ocup_2021_total'])."],
										[\"2022\",".(is_null($array_taxes[0]['var_ocup_2022_total']) ? 'null' :$array_taxes[0]['var_ocup_2022_total'])."]";
									echo "   ]";

					echo	"}
					],";
					echo 	"});";
					//teixit
					echo "$('#container_linea_teixit_".$x."').highcharts({
							credits: {
								enabled: false
							},
							title:{
								text:false
							},

						xAxis: {
							type: 'category',
							dateTimeLabelFormats: { // don't display the dummy year

								year: '%b'
							},
							title: {
								text: ' '
							}
						},
						yAxis: {
							labels: {
								formatter: function () {
									return Highcharts.numberFormat(this.value,1, ',', '.')+ '%';
								}
							},
							title:{
								text:false
							}
						},
						tooltip: {
							headerFormat: '<b>{series.name}</b><br>',
							formatter: function() {
								return Highcharts.numberFormat(this.y, 1, ',', '.') + '%';
							}
						},
						legend: {
							itemStyle: {
								fontWeight: 'normal'
							}
						},

						plotOptions: {
							spline: {
								marker: {
									enabled: true
								},
								states: {
									hover: {
										lineWidth: 3
									}
								},
							}
						},
							series: [{
								\"name\": \"".$sector."\",
								\"color\": \"#ffa101\",
								marker: {
											enabled: true
										},
								\"data\": [";
									echo "[\"2018\",".(is_null($array_taxes[0]['var_emp_2018_'.$columna]) ? 'null' :$array_taxes[0]['var_emp_2018_'.$columna])."],
										[\"2019\",".(is_null($array_taxes[0]['var_emp_2019_'.$columna]) ? 'null' :$array_taxes[0]['var_emp_2019_'.$columna])."],
										[\"2020\",".(is_null($array_taxes[0]['var_emp_2020_'.$columna]) ? 'null' :$array_taxes[0]['var_emp_2020_'.$columna])."],
										[\"2021\",".(is_null($array_taxes[0]['var_emp_2021_'.$columna]) ? 'null' :$array_taxes[0]['var_emp_2021_'.$columna])."],
										[\"2022\",".(is_null($array_taxes[0]['var_emp_2022_'.$columna]) ? 'null' :$array_taxes[0]['var_emp_2022_'.$columna])."]";
									echo "   ]";

					echo	"},
							{
								\"name\": \"Total ".$total."\",
								\"color\": \"#444444\",
								marker: {
											enabled: true,
											symbol: \"circle\"
										},
								\"data\": [";
									echo "[\"2018\",".(is_null($array_taxes[0]['var_emp_2018_total']) ? 'null' :$array_taxes[0]['var_emp_2018_total'])."],
										[\"2019\",".(is_null($array_taxes[0]['var_emp_2019_total']) ? 'null' :$array_taxes[0]['var_emp_2019_total'])."],
										[\"2020\",".(is_null($array_taxes[0]['var_emp_2020_total']) ? 'null' :$array_taxes[0]['var_emp_2020_total'])."],
										[\"2021\",".(is_null($array_taxes[0]['var_emp_2021_total']) ? 'null' :$array_taxes[0]['var_emp_2021_total'])."],
										[\"2022\",".(is_null($array_taxes[0]['var_emp_2022_total']) ? 'null' :$array_taxes[0]['var_emp_2022_total'])."]";
									echo "   ]";

					echo	"}
					],";
					echo 	"})";
				}else{
					 echo "$('#container_linea_treball_".$x."').hide();";
					 echo "$('#container_linea_teixit_".$x."').hide();";
				}
			echo "});";
		}	
			
		//subsectors serveis i industria
		$id_columna =0;
		for($x=8;$x<27;$x++){
			$columna = "a";
			$subsector ="prova";
			//$color = "#00000";
			if($x>=8 && $x<23){
				$id_columna = $x-7;
				$columna="s";
				$sector = "Servicios";
				if ($id_columna==1){
					$subsector = "Comercio y reparaciones";
				}elseif ($id_columna==2){
					$subsector = "Transporte y almacenaje";
				}elseif ($id_columna==3){
					$subsector = "Alojamiento y restauración";
				}elseif ($id_columna==4){
					$subsector = "Información y comunicaciones";
				}elseif ($id_columna==5){
					$subsector = "Act. financieras de seguros";
				}elseif ($id_columna==6){
					$subsector = "Act. inmobiliarias";
				}elseif ($id_columna==7){
					$subsector = "Act. profesionales, científicas y técnicas";
				}elseif ($id_columna==8){
					$subsector = "Act. administrativas y auxiliares";
				}elseif ($id_columna==9){
					$subsector = "Adm. pública, defensa y seguridad social";
				}elseif ($id_columna==10){
					$subsector = "Educación";
				}elseif ($id_columna==11){
					$subsector = "Sanidad y servicios sociales";
				}elseif ($id_columna==12){
					$subsector = "Act. artísticas, recreativas y de entretenimiento";
				}elseif ($id_columna==13){
					$subsector = "Otros servicios";
				}elseif ($id_columna==14){
					$subsector = "Act. de los hogares (servicios domésticos y autoproducción)";
				}elseif ($id_columna==15){
					$subsector = "Act. de organizaciones y organismos extraterritoriales";
				}
			}else{
				$id_columna = $x-22;
				$columna="i";
				$sector = "Industria";
				if ($id_columna==1) {
					$subsector = "Industria extractiva";
				}elseif ($id_columna==2) {
					$subsector = "Industria manufacturera";
				}elseif ($id_columna==3) {
					$subsector = "Suministro energético";
				}elseif ($id_columna==4) {
					$subsector = "Suministro de agua, saneamiento y reciclaje";
				}
			}
			echo "$(function () {";
			if(!empty($array_taxes)){
						// Build the chart
				$entro = 0;
				if (!is_null($array_taxes[0]['var_ocup_2018_'.$columna.$id_columna]) 
			  	 || !is_null($array_taxes[0]['var_ocup_2019_'.$columna.$id_columna])
			  	 || !is_null($array_taxes[0]['var_ocup_2020_'.$columna.$id_columna])
			  	 || !is_null($array_taxes[0]['var_ocup_2021_'.$columna.$id_columna])
			  	 || !is_null($array_taxes[0]['var_ocup_2022_'.$columna.$id_columna])
				   ) {
					$entro =1;
					echo "$('#container_linea_treball_".$x."').highcharts({
								credits: {
									enabled: false
								},
								title:{
									text:false
								},

							xAxis: {
								type: 'category',
								dateTimeLabelFormats: { // don't display the dummy year

									year: '%b'
								},
								title: {
									text: ' '
								}
							},
							yAxis: {
								labels: {
									formatter: function () {
										return Highcharts.numberFormat(this.value,1, ',', '.')+ '%';
									}
								},
								title:{
									text:false
								}
							},
							tooltip: {
								headerFormat: '<b>{series.name}</b><br>',
								formatter: function() {
									return Highcharts.numberFormat(this.y, 1, ',', '.') + '%';
								}
							},
							legend: {
								itemStyle: {
									fontWeight: 'normal'
								}
							},
							plotOptions: {
								spline: {
									marker: {
										enabled: true
									},
									states: {
										hover: {
											lineWidth: 3
										}
									},
								}
							},
								series: [{
									\"name\": \"".$subsector."\",
									\"color\": \"#ffa101\",
									marker: {
												enabled: true
											},
									\"data\": [";
										echo "
											[\"2018\",".(is_null($array_taxes[0]['var_ocup_2018_'.$columna.$id_columna]) ? 'null' :$array_taxes[0]['var_ocup_2018_'.$columna.$id_columna])."],
											[\"2019\",".(is_null($array_taxes[0]['var_ocup_2019_'.$columna.$id_columna]) ? 'null' :$array_taxes[0]['var_ocup_2019_'.$columna.$id_columna])."],
											[\"2020\",".(is_null($array_taxes[0]['var_ocup_2020_'.$columna.$id_columna]) ? 'null' :$array_taxes[0]['var_ocup_2020_'.$columna.$id_columna])."],
											[\"2021\",".(is_null($array_taxes[0]['var_ocup_2021_'.$columna.$id_columna]) ? 'null' :$array_taxes[0]['var_ocup_2021_'.$columna.$id_columna])."],
											[\"2022\",".(is_null($array_taxes[0]['var_ocup_2022_'.$columna.$id_columna]) ? 'null' :$array_taxes[0]['var_ocup_2022_'.$columna.$id_columna])."]";
										echo "   ]";

						echo	"},
								{
									\"name\": \"Total ".$sector."\",
									\"color\": \"#444444\",
									marker: {
												enabled: true,
												symbol: \"circle\"
											},
									\"data\": [";
										echo "
											[\"2018\",".(is_null($array_taxes[0]['var_ocup_2018_'.$columna]) ? 'null' :$array_taxes[0]['var_ocup_2018_'.$columna])."],
											[\"2019\",".(is_null($array_taxes[0]['var_ocup_2019_'.$columna]) ? 'null' :$array_taxes[0]['var_ocup_2019_'.$columna])."],
											[\"2020\",".(is_null($array_taxes[0]['var_ocup_2020_'.$columna]) ? 'null' :$array_taxes[0]['var_ocup_2020_'.$columna])."],
											[\"2021\",".(is_null($array_taxes[0]['var_ocup_2021_'.$columna]) ? 'null' :$array_taxes[0]['var_ocup_2021_'.$columna])."],
											[\"2022\",".(is_null($array_taxes[0]['var_ocup_2022_'.$columna]) ? 'null' :$array_taxes[0]['var_ocup_2022_'.$columna])."]";
										echo "   ]";

						echo	"}
						],";
						echo 	"});";
					}
					//teixit
					if ($x!=16 
						&& (!is_null($array_taxes[0]['var_emp_2018_'.$columna.$id_columna]) 
							|| !is_null($array_taxes[0]['var_emp_2019_'.$columna.$id_columna])
							|| !is_null($array_taxes[0]['var_emp_2020_'.$columna.$id_columna])
							|| !is_null($array_taxes[0]['var_emp_2021_'.$columna.$id_columna])
							|| !is_null($array_taxes[0]['var_emp_2022_'.$columna.$id_columna]))){
						echo "$('#container_linea_teixit_".$x."').highcharts({
								credits: {
									enabled: false
								},
								title:{
									text:false
								},

							xAxis: {
								type: 'category',
								dateTimeLabelFormats: { // don't display the dummy year

									year: '%b'
								},
								title: {
									text: ' '
								}
							},
							yAxis: {
								labels: {
									formatter: function () {
										return Highcharts.numberFormat(this.value,1, ',', '.')+ '%';
									}
								},
								title:{
									text:false
								}
							},
							tooltip: {
								headerFormat: '<b>{series.name}</b><br>',
								formatter: function() {
									return Highcharts.numberFormat(this.y, 1, ',', '.') + '%';
								}
							},
							legend: {
								itemStyle: {
									fontWeight: 'normal'
								}
							},

							plotOptions: {
								spline: {
									marker: {
										enabled: true
									},
									states: {
										hover: {
											lineWidth: 3
										}
									},
								}
							},
								series: [{
									\"name\": \"".$subsector."\",
									\"color\": \"#ffa101\",
									marker: {
												enabled: true
											},
									\"data\": [";
										echo "[\"2018\",".(is_null($array_taxes[0]['var_emp_2018_'.$columna.$id_columna]) ? 'null' :$array_taxes[0]['var_emp_2018_'.$columna.$id_columna])."],
											[\"2019\",".(is_null($array_taxes[0]['var_emp_2019_'.$columna.$id_columna]) ? 'null' :$array_taxes[0]['var_emp_2019_'.$columna.$id_columna])."],
											[\"2020\",".(is_null($array_taxes[0]['var_emp_2020_'.$columna.$id_columna]) ? 'null' :$array_taxes[0]['var_emp_2020_'.$columna.$id_columna])."],
											[\"2021\",".(is_null($array_taxes[0]['var_emp_2021_'.$columna.$id_columna]) ? 'null' :$array_taxes[0]['var_emp_2021_'.$columna.$id_columna])."],
											[\"2022\",".(is_null($array_taxes[0]['var_emp_2022_'.$columna.$id_columna]) ? 'null' :$array_taxes[0]['var_emp_2022_'.$columna.$id_columna])."]";
										echo "   ]";

						echo	"},
								{
									\"name\": \"Total ".$sector."\",
									\"color\": \"#444444\",
									marker: {
												enabled: true,
												symbol: \"circle\"
											},
									\"data\": [";
										echo "[\"2018\",".(is_null($array_taxes[0]['var_emp_2018_'.$columna]) ? 'null' :$array_taxes[0]['var_emp_2018_'.$columna])."],
											[\"2019\",".(is_null($array_taxes[0]['var_emp_2019_'.$columna]) ? 'null' :$array_taxes[0]['var_emp_2019_'.$columna])."],
											[\"2020\",".(is_null($array_taxes[0]['var_emp_2020_'.$columna]) ? 'null' :$array_taxes[0]['var_emp_2020_'.$columna])."],
											[\"2021\",".(is_null($array_taxes[0]['var_emp_2021_'.$columna]) ? 'null' :$array_taxes[0]['var_emp_2021_'.$columna])."],
											[\"2022\",".(is_null($array_taxes[0]['var_emp_2022_'.$columna]) ? 'null' :$array_taxes[0]['var_emp_2022_'.$columna])."]";
										echo "   ]";

						echo	"}
						],";
						echo 	"});";
					}
					else {
						echo "$('#container_linea_teixit_".$x."').hide();";
						echo "$('#a_container_linea_teixit_".$x."').hide();";
					}
				}else{
					 echo "$('#container_linea_treball_".$x."').hide();";
					 echo "$('#container_linea_teixit_".$x."').hide();";
				}
			echo "});";
		}	//subsector

	//}
?>

		</script>
        <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" />
	<style>
	
		body {
			font-family: Inter,Arial,sans-serif;
			color:#444;
			font-size:14px;
		}


		span {
			cursor:pointer;
		}

		ul {
			position: relative;
			top: 100px; left: 100px; /*for example purposes only*/
			list-style-type: none;
			margin: 0;
			padding: 0;
		}

		li.a  {
			position: absolute;
			-webkit-transition: all 2s linear;
			-moz-transition: all 2s linear;
			transition: all 2s linear;
			background-color:#ccc;
			height:104.4px;
			width:104.4px;
			border-radius:50%;
			height:0px;
		}

		li.b {
			position: absolute;
			-webkit-transition: all 2s linear;
			-moz-transition: all 2s linear;
			transition: all 2s linear;
			background-color:@transparent;
			height:30.8px;
			width:30.8px;
			border-radius:50%
		}

		.industria_1{

			width:<?php echo str_replace(',','.',$array_dades[0]['diametre_i1']);?>px;
			height:<?php echo str_replace(',','.',$array_dades[0]['diametre_i1']);?>px;
			border-radius:100%;
			background-color:#FFC664;
			color:#fff;
			text-align:center;
			overflow:hidden;
			display: inline-block;
		}

		.industria_2{

			width:<?php echo str_replace(',','.',$array_dades[0]['diametre_i2']);?>px;
			height:<?php echo str_replace(',','.',$array_dades[0]['diametre_i2']);?>px;
			border-radius:100%;
			background-color:#FFC664;
			color:#fff;
			text-align:center;

			overflow:hidden;
			display: inline-block;
		}

		.industria_3{

			width:<?php echo str_replace(',','.',$array_dades[0]['diametre_i3']);?>px;
			height:<?php echo str_replace(',','.',$array_dades[0]['diametre_i3']);?>px;
			border-radius:100%;
			background-color:#FFC664;
			color:#fff;
			text-align:center;

			overflow:hidden;
			display: inline-block;
		}

		.industria_4{

			width:<?php echo str_replace(',','.',$array_dades[0]['diametre_i4']);?>px;
			height:<?php echo str_replace(',','.',$array_dades[0]['diametre_i4']);?>px;
			border-radius:100%;
			background-color:#FFC664;
			color:#fff;
			text-align:center;

			overflow:hidden;
			display: inline-block;
		}

		.serveis_1{

			width:<?php echo str_replace(',','.',$array_dades[0]['diametre_s1']);?>px;
			height:<?php echo str_replace(',','.',$array_dades[0]['diametre_s1']);?>px;
			border-radius:100%;
			background-color:#FFA101;
			color:#fff;

			text-align:center;
			overflow:hidden;
			display: inline-block;
			margin-top: <?php echo '-'.(($array_dades[0]['diametre_s1']/250)*$array_dades[0]['diametre_s1']).'px'; ?>
		}

		.serveis_2{

			width:<?php echo str_replace(',','.',$array_dades[0]['diametre_s2']);?>px;
			height:<?php echo str_replace(',','.',$array_dades[0]['diametre_s2']);?>px;
			border-radius:100%;
			background-color:#FFA101;
			color:#fff;
			text-align:center;

			overflow:hidden;
			display: inline-block;
			margin-top: <?php echo '-'.(($array_dades[0]['diametre_s2']/250)*$array_dades[0]['diametre_s2']).'px'; ?>
		}

		.serveis_3{

			width:<?php echo str_replace(',','.',$array_dades[0]['diametre_s3']);?>px;
			height:<?php echo str_replace(',','.',$array_dades[0]['diametre_s3']);?>px;
			border-radius:100%;
			background-color:#FFA101;
			color:#fff;
			text-align:center;

			overflow:hidden;
			display: inline-block;
			margin-top: <?php echo '-'.(($array_dades[0]['diametre_s3']/250)*$array_dades[0]['diametre_s3']).'px'; ?>
		}

		.serveis_4{

			width:<?php echo str_replace(',','.',$array_dades[0]['diametre_s4']);?>px;
			height:<?php echo str_replace(',','.',$array_dades[0]['diametre_s4']);?>px;
			border-radius:100%;
			background-color:#FFA101;
			color:#fff;
			text-align:center;

			overflow:hidden;
			display: inline-block;
			margin-top: <?php echo '-'.(($array_dades[0]['diametre_s4']/250)*$array_dades[0]['diametre_s4']).'px'; ?>
		}

		.serveis_5{

			width:<?php echo str_replace(',','.',$array_dades[0]['diametre_s5']);?>px;
			height:<?php echo str_replace(',','.',$array_dades[0]['diametre_s5']);?>px;
			border-radius:100%;
			background-color:#FFA101;
			color:#fff;
			text-align:center;

			overflow:hidden;
			display: inline-block;
			margin-top: <?php echo '-'.(($array_dades[0]['diametre_s5']/250)*$array_dades[0]['diametre_s5']).'px'; ?>
		}

		.serveis_6{

			width:<?php echo str_replace(',','.',$array_dades[0]['diametre_s6']);?>px;
			height:<?php echo str_replace(',','.',$array_dades[0]['diametre_s6']);?>px;
			border-radius:100%;
			background-color:#FFA101;
			color:#fff;
			text-align:center;

			overflow:hidden;
			display: inline-block;
			margin-top: <?php echo '-'.(($array_dades[0]['diametre_s6']/250)*$array_dades[0]['diametre_s6']).'px'; ?>
		}

		.serveis_7{

			width:<?php echo str_replace(',','.',$array_dades[0]['diametre_s7']);?>px;
			height:<?php echo str_replace(',','.',$array_dades[0]['diametre_s7']);?>px;
			border-radius:100%;
			background-color:#FFA101;
			color:#fff;
			text-align:center;

			overflow:hidden;
			display: inline-block;
			margin-top: <?php echo '-'.(($array_dades[0]['diametre_s7']/250)*$array_dades[0]['diametre_s7']).'px'; ?>
		}

		.serveis_8{

			width:<?php echo str_replace(',','.',$array_dades[0]['diametre_s8']);?>px;
			height:<?php echo str_replace(',','.',$array_dades[0]['diametre_s8']);?>px;
			border-radius:100%;
			background-color:#FFA101;
			color:#fff;
			text-align:center;

			overflow:hidden;
			display: inline-block;
			margin-top: <?php echo '-'.(($array_dades[0]['diametre_s8']/250)*$array_dades[0]['diametre_s8']).'px'; ?>
		}

		.serveis_9{

			width:<?php echo str_replace(',','.',$array_dades[0]['diametre_s9']);?>px;
			height:<?php echo str_replace(',','.',$array_dades[0]['diametre_s9']);?>px;
			border-radius:100%;
			background-color:#FFA101;
			color:#fff;
			text-align:center;

			overflow:hidden;
			display: inline-block;
			margin-top: <?php echo '-'.(($array_dades[0]['diametre_s9']/250)*$array_dades[0]['diametre_s9']).'px'; ?>
		}

		.serveis_10{

			width:<?php echo str_replace(',','.',$array_dades[0]['diametre_s10']);?>px;
			height:<?php echo str_replace(',','.',$array_dades[0]['diametre_s10']);?>px;
			border-radius:100%;
			background-color:#FFA101;
			color:#fff;
			text-align:center;

			overflow:hidden;
			display: inline-block;
			margin-top: <?php echo '-'.(($array_dades[0]['diametre_s10']/250)*$array_dades[0]['diametre_s10']).'px'; ?>
		}

		.serveis_11{

			width:<?php echo str_replace(',','.',$array_dades[0]['diametre_s11']);?>px;
			height:<?php echo str_replace(',','.',$array_dades[0]['diametre_s11']);?>px;
			border-radius:100%;
			background-color:#FFA101;
			color:#fff;
			text-align:center;

			overflow:hidden;
			display: inline-block;
			margin-top: <?php echo '-'.(($array_dades[0]['diametre_s11']/250)*$array_dades[0]['diametre_s11']).'px'; ?>
		}

		.serveis_12{

			width:<?php echo str_replace(',','.',$array_dades[0]['diametre_s12']);?>px;
			height:<?php echo str_replace(',','.',$array_dades[0]['diametre_s12']);?>px;
			border-radius:100%;
			background-color:#FFA101;
			color:#fff;
			text-align:center;

			overflow:hidden;
			display: inline-block;
			margin-top: <?php echo '-'.(($array_dades[0]['diametre_s12']/250)*$array_dades[0]['diametre_s12']).'px'; ?>
		}

		.serveis_13{

			width:<?php echo str_replace(',','.',$array_dades[0]['diametre_s13']);?>px;
			height:<?php echo str_replace(',','.',$array_dades[0]['diametre_s13']);?>px;
			border-radius:100%;
			background-color:#FFA101;
			color:#fff;
			text-align:center;

			overflow:hidden;
			display: inline-block;
			margin-top: <?php echo '-'.(($array_dades[0]['diametre_s13']/250)*$array_dades[0]['diametre_s13']).'px'; ?>
		}

		.serveis_14{

			width:<?php echo str_replace(',','.',$array_dades[0]['diametre_s14']);?>px;
			height:<?php echo str_replace(',','.',$array_dades[0]['diametre_s14']);?>px;
			border-radius:100%;
			background-color:#FFA101;
			color:#fff;
			text-align:center;

			overflow:hidden;
			display: inline-block;
			margin-top: <?php echo '-'.(($array_dades[0]['diametre_s14']/250)*$array_dades[0]['diametre_s14']).'px'; ?>
		}

		.serveis_15{

			width:<?php echo str_replace(',','.',$array_dades[0]['diametre_s15']);?>px;
			height:<?php echo str_replace(',','.',$array_dades[0]['diametre_s15']);?>px;
			border-radius:100%;
			background-color:#FFA101;
			color:#fff;
			text-align:center;

			overflow:hidden;
			display: inline-block;
			margin-top: <?php echo '-'.(($array_dades[0]['diametre_s15']/250)*$array_dades[0]['diametre_s15']).'px'; ?>
		}

		.tooltip1{
			position:relative; 
			top:40px;
			display: inline-block;
			position: relative;

		}

		.tooltip1:hover:after{
			left: -40px;
			z-index:1;
			padding: 5px 15px;
			position: absolute;
			width: 100px;
		}

		.contingut_sectors{

			background:#fff; 
			box-shadow: 0px 0px 4px 4px #ccc;
			width:420px; 
			display: none;
			position:absolute; 
			top: <?php if ($fitxa==1) echo "80px"; else echo "10px"; ?>; 
			float:right;
			right:10px;
			padding-left:10px;
			padding-right:10px;
			padding-bottom:10px;
		}

		.info{

			width: 180px; 
			box-shadow: 0px 0px 4px 4px #ccc;
			padding: 10px;
			font-size: 14px;
			font-family: Inter,Arial,sans-serif;
			font-style: normal;
			text-decoration: inherit;
			line-height: 1.6em;
			visibility:hidden;  
			position: absolute; 
			background-color:#fff; 
			z-index:999;
			width:350px;
			filter: alpha(opacity=80);
			opacity: 0.8;

		}

		cella_fosca{

			background:#444;
			color:#fff;
			padding:10px;

		}

		cella_clara{

			background:#fff;
			color:#444;
			padding:10px;

		}

		.enllas_blanc{
		text-decoration:none;
		color:#fff;

		}

		.enllas_blanc:hover{
		text-decoration: underline;

		}
		.enllas_taronja{
		text-decoration:none;
		color:#ffa101;

		}

		.enllas_taronja:hover{
		text-decoration: underline;

		}

		.llegenda{
		position:absolute;
		top:<?php if ($fitxa==1) echo "700px"; else echo "620px"; ?>;
		left:1px;
		width:580px; display:none;
		}

		.agricultura{

			background-color:#666666; -webkit-transition: all 2s linear;
			-moz-transition: all 2s linear;
			transition: all 2s linear;
			background-color:@transparent;
			height:<?php echo str_replace(',','.',$array_dades[0]['diametre_a']);?>px;
			width:<?php echo str_replace(',','.',$array_dades[0]['diametre_a']);?>px;
			border-radius:50%; cursor:pointer

		}

		.agricultura_fora{

			position:absolute; 
			top:<?php if ($fitxa==1) echo "380px"; else echo "290px"; ?>; 
			left:400px; 
			display:none;

		}


		.construccio {

			background-color:#CCCCCC; -webkit-transition: all 2s linear;
			-moz-transition: all 2s linear;
			transition: all 2s linear;
			background-color:@transparent;
			height:<?php echo str_replace(',','.',$array_dades[0]['diametre_c']);?>px;
			width:<?php echo str_replace(',','.',$array_dades[0]['diametre_c']);?>px;
			border-radius:50%; cursor:default

		}

		.construccio_fora{

			position:absolute; 
			top: <?php if ($fitxa==1) echo "500px"; else echo "420px"; ?>; 
			left:310px; 
			display:none;

		}

		.serveis{
			position: absolute;
			-webkit-transition: all 2s linear;
			-moz-transition: all 2s linear;
			transition: all 2s linear;
			background-color:#ccc;
			height:<?php echo str_replace(',','.',$array_dades[0]['diametre_s']);?>px;
			width:<?php echo str_replace(',','.',$array_dades[0]['diametre_s']);?>px;
			border-radius:50%;
			background-color:#FFA101; z-index:100;
			display:none;
		}

		.serveis_fora{

			position:absolute; 
			left:110px; 
			top:<?php if ($fitxa==1) echo "190px"; else echo "110px"; ?>;

		}

		.serveis_dins{

			position:relative; 
			top:10px; 
			left:10px; 
			display:none;

		}

		.industria_fora{

			position:relative; 
			top:<?php if ($fitxa==1) echo "210px"; else echo "250px" ?>; 
			left:300px;
			display:none;

		}


		.diagonal {

			position:absolute;
			left:320px;
			top:310px;
			height:300px;
			width:300px;
			 -moz-transform: rotate(-48deg);  
			   -o-transform: rotate(-48deg);  
		  -webkit-transform: rotate(-48deg);  
			  -ms-transform: rotate(-48deg);  
				  transform: rotate(-48deg);  
			border-top:1px solid #ccc;
		}

		.diagonal2 {

			position:absolute;
			left:280px;
			top:66px;
			height:300px;
			width:300px;
			 -moz-transform: rotate(40deg);  
			   -o-transform: rotate(40deg);  
		  -webkit-transform: rotate(40deg);  
			  -ms-transform: rotate(40deg);  
				  transform: rotate(40deg);  
			border-bottom:1px solid #ccc;
		}

		.central{

			display: block;
			border-radius: 50%;
			border: 1px solid #ccc;
			-webkit-1ox-sizing: border-box;
			-moz-box-sizing: border-box;
			box-sizing: border-box;
			background-color:@transparent;
			height:<?php echo str_replace(',','.',$array_dades[0]['diametre_total']);?>px;
			width:<?php echo str_replace(',','.',$array_dades[0]['diametre_total']);?>px;
			cursor:default;

		}

		.contingut{

			width:100%; 
			border-radius: 50%;
			border: 1px solid #ccc;
			-webkit-1ox-sizing: border-box;
			-moz-box-sizing: border-box;
			box-sizing: border-box;
			background-color:@transparent; 
			height:600px; 
			width:600px; 
			position:absolute; 
			left:1px; 
			top:<?php if ($fitxa==1) echo "80px"; else echo "1px"; ?>;

		}
		body{
			overflow-x: hidden;
		}

		#cap_fitxa{
			width: 1170px; 
			/*padding: 15px;*/
			font-size: 20px !important;
			/*font-weight: lighter;*/
			font-family: Inter,Arial,sans-serif;
			border-bottom: 1px solid #ccc;
			color:#ffa101;
			margin-bottom: 30px;
		}

		table{
			border-spacing:0px;
		}

		.cap_taula{
			color:#444; 
			font-size: 17px;
			font-weight: bold;
			padding:0px; 
			text-align:center;
			height: 43px;
		}

		.subtitol_taula{
			color: #444; 
			padding:15px;
			text-align: center;
			font-weight: bold;
		}

	</style>

</head>

<body>
<div id="cap_fitxa" style="display: <?php if ($fitxa==1) echo "block"; else echo "none"; ?>">
	<table style="width: 100%; vertical-align: middle;">
		<tr>
			<td style="width: 40px;"><img src="//impulsabalears.org/images/icones_30_30/i_especialitzacio.png"/></td>
			<td>i|especialización</td>
		<!--<td style="text-align: left;align-self: "><span style="float:right; color:#444; font-size: 16px;">Accede al contenido completo <a id="cap_link" href="http://www.impulsabalears.org/index.php/recursos/i-herramientas/i-especializaci%C3%B3n/resultados-infografias?index.php&infografia=72" style="color: #ffa101; text-decoration: none;"  target="_blank">aquí</a></span></td>-->
		<td style="text-align: left;align-self: "><span style="float:right; color:#444; font-size: 16px;">Accede al contenido completo <a id="cap_link" style="color: #ffa101; text-decoration: none;"  target="_blank">aquí</a></span></td>
		</tr>
	</table>
</div><br/><br/>
<center>

<div style="width:100%;">

<div class="contingut"></div>
<div class="info" id="balears_info">
<?php //echo '<table style=" width:100%"><tr><td class="cap_taula">Total</td></tr>			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444;"><b>VAB</b></td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">'.number_format($array_dades[0]['eur_vab_total'], 0, '.', '.') .' &euro;</td></tr></table>'; 
?>
</div>
<div class="info" id="serveis_info">

<?php 

$cadena_municipal="municipal";
$cadena_insular="municipal";
$cadena_regional="municipal";

echo '<table style=" width:100%"><tr><td colspan="2" class="cap_taula">Servicios</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB '; if($id==72){echo "regional";}else if($id==71 || $id==70 || $id==69 || $id==68){echo "insular";}else{echo "municipal";} echo '</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['percent_esp_product_s'.$cont.''],',')) {
			 
			 	echo $array_dades[0]['percent_esp_product_s'.$cont.''].',0%';
			 }elseif ($array_dades[0]['percent_esp_product_s'.$cont.'']=="0,0"){
				 echo '< 0,1%';
			 }else{
			 	echo $array_dades[0]['percent_esp_product_s'.$cont.''].'%';
			 }
			 
			 
			 
			 echo '</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">VAB</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">'.number_format($array_dades[0]['eur_vab_s'], 0, '.', '.') .' &euro;</td></tr>
			 </table><span style=" width:100%; text-align:left; font-size:12px">*M&aacute;s informaci&oacute;n haciendo clic sobre la esfera</span>'; ?></div>
<div class="info" id="serveis1_info"><?php echo '<table style=" width:100%"><tr><td colspan="2" class="cap_taula">Comercio y reparaciones</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB '; if($id==72){echo "regional";}else if($id==71 || $id==70 || $id==69 || $id==68){echo "insular";}else{echo "municipal";} echo '</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['percent_esp_product_s1'.$cont.''],',')) {
			 
			 	echo $array_dades[0]['percent_esp_product_s1'.$cont.''].',0%';
			 }elseif ($array_dades[0]['percent_esp_product_s1'.$cont.'']=="0,0"){
				 echo '< 0,1%';
			 
			 }else{
			 	echo $array_dades[0]['percent_esp_product_s1'.$cont.''].'%';
			 }
			 
			 
			 
			 echo '</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB servicios</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['percent_esp_product_2_s1'.$cont.''],',')) {
			 
			 	echo $array_dades[0]['percent_esp_product_2_s1'.$cont.''].',0%';
			 }elseif ($array_dades[0]['percent_esp_product_2_s1'.$cont.'']=="0,0"){
				 echo '< 0,1%';
			 
			 }else{
			 	echo $array_dades[0]['percent_esp_product_2_s1'.$cont.''].'%';
			 }
			 
		
			 
			 echo '</td></tr>';
			 if($id==72 || $id==71 || $id==70 || $id==69 || $id==68){
			 echo'<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">VAB</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">'.number_format($array_dades[0]['eur_vab_s1'], 0, '.', '.') .' &euro;</td></tr>';
			 }else{
			 
			 }
			 
			 echo '</table><span style=" width:100%; text-align:left; font-size:12px">*M&aacute;s informaci&oacute;n haciendo clic sobre la esfera</span>'; 
			?></div>
<div class="info" id="serveis2_info"><?php echo '<table style=" width:100%"><tr><td colspan="2" class="cap_taula">Transporte y almacenaje</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB '; if($id==72){echo "regional";}else if($id==71 || $id==70 || $id==69 || $id==68){echo "insular";}else{echo "municipal";} echo '</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['percent_esp_product_s2'.$cont.''],',')) {
			 
			 	echo $array_dades[0]['percent_esp_product_s2'.$cont.''].',0%';
			 }elseif ($array_dades[0]['percent_esp_product_s2'.$cont.'']=="0,0"){
				 echo '< 0,1%';
			 
			 }else{
			 	echo $array_dades[0]['percent_esp_product_s2'.$cont.''].'%';
			 }
			 
			
			 
			 echo '</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB servicios</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['percent_esp_product_2_s2'.$cont.''],',')) {
			 
			 	echo $array_dades[0]['percent_esp_product_2_s2'.$cont.''].',0%';
			 }elseif ($array_dades[0]['percent_esp_product_2_s2'.$cont.'']=="0,0"){
				 echo '< 0,1%';
			 
			 }else{
			 	echo $array_dades[0]['percent_esp_product_2_s2'.$cont.''].'%';
			 }
			 
			 
			 echo '</td></tr>';
			 if($id==72 || $id==71 || $id==70 || $id==69 || $id==68){
			 echo'<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">VAB</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">'.number_format($array_dades[0]['eur_vab_s2'], 0, '.', '.') .' &euro;</td></tr>';
			 }else{
			 
			 }
			 
			 echo '</table><span style=" width:100%; text-align:left; font-size:12px">*M&aacute;s informaci&oacute;n haciendo clic sobre la esfera</span>'; 
			?></div>
<div class="info" id="serveis3_info"><?php echo '<table style=" width:100%"><tr><td colspan="2" class="cap_taula">Alojamiento y restauraci&oacute;n</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB '; if($id==72){echo "regional";}else if($id==71 || $id==70 || $id==69 || $id==68){echo "insular";}else{echo "municipal";} echo '</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['percent_esp_product_s3'.$cont.''],',')) {
			 
			 	echo $array_dades[0]['percent_esp_product_s3'.$cont.''].',0%';
			 }elseif ($array_dades[0]['percent_esp_product_s3'.$cont.'']=="0,0"){
				 echo '< 0,1%';
			 
			 }else{
			 	echo $array_dades[0]['percent_esp_product_s3'.$cont.''].'%';
			 }
			
			 
			 echo '</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB servicios</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['percent_esp_product_2_s3'.$cont.''],',')) {
			 
			 	echo $array_dades[0]['percent_esp_product_2_s3'.$cont.''].',0%';
			 }elseif ($array_dades[0]['percent_esp_product_2_s3'.$cont.'']=="0,0"){
				 echo '< 0,1%';
			 
			 }else{
			 	echo $array_dades[0]['percent_esp_product_2_s3'.$cont.''].'%';
			 }
			
			 
			 echo '</td></tr>';
			 if($id==72 || $id==71 || $id==70 || $id==69 || $id==68){
			 echo'<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">VAB</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">'.number_format($array_dades[0]['eur_vab_s3'], 0, '.', '.') .' &euro;</td></tr>';
			 }else{
			 
			 }
			 
			 echo '</table><span style=" width:100%; text-align:left; font-size:12px">*M&aacute;s informaci&oacute;n haciendo clic sobre la esfera</span>'; 
			?></div>
<div class="info" id="serveis4_info"><?php echo '<table style=" width:100%"><tr><td colspan="2" class="cap_taula">Informaci&oacute;n y comunicaciones</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB '; if($id==72){echo "regional";}else if($id==71 || $id==70 || $id==69 || $id==68){echo "insular";}else{echo "municipal";} echo '</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 
			 if (!contiene($array_dades[0]['percent_esp_product_s4'.$cont.''],',')) {
			 
			 	echo $array_dades[0]['percent_esp_product_s4'.$cont.''].',0%';
			 }elseif ($array_dades[0]['percent_esp_product_s4'.$cont.'']=="0,0"){
				 echo '< 0,1%';
			 }else{
			 	echo $array_dades[0]['percent_esp_product_s4'.$cont.''].'%';
			 }
			 
			 
			 echo '</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB servicios</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['percent_esp_product_2_s4'.$cont.''],',')) {
			 
			 	echo $array_dades[0]['percent_esp_product_2_s4'.$cont.''].',0%';
			 }elseif ($array_dades[0]['percent_esp_product_2_s4'.$cont.'']=="0,0"){
				 echo '< 0,1%';
			 
			 }else{
			 	echo $array_dades[0]['percent_esp_product_2_s4'.$cont.''].'%';
			 }
	
			 
			 echo '</td></tr>';
			 if($id==72 || $id==71 || $id==70 || $id==69 || $id==68){
			 echo'<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">VAB</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">'.number_format($array_dades[0]['eur_vab_s4'], 0, '.', '.') .' &euro;</td></tr>';
			 }else{
			 
			 }
			 
			 echo '</table><span style=" width:100%; text-align:left; font-size:12px">*M&aacute;s informaci&oacute;n haciendo clic sobre la esfera</span>'; 
			?></div>
<div class="info" id="serveis5_info"><?php echo '<table style=" width:100%"><tr><td colspan="2" class="cap_taula">Act. financieras y seguros</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB '; if($id==72){echo "regional";}else if($id==71 || $id==70 || $id==69 || $id==68){echo "insular";}else{echo "municipal";} echo '</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['percent_esp_product_s5'.$cont.''],',')) {
			 
			 	echo $array_dades[0]['percent_esp_product_s5'.$cont.''].',0%';
			 }elseif ($array_dades[0]['percent_esp_product_s5'.$cont.'']=="0,0"){
				 echo '< 0,1%';
			 
			 }else{
			 	echo $array_dades[0]['percent_esp_product_s5'.$cont.''].'%';
			 }
			 
			 
			 echo '</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB servicios</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['percent_esp_product_2_s5'.$cont.''],',')) {
			 
			 	echo $array_dades[0]['percent_esp_product_2_s5'.$cont.''].',0%';
			 }elseif ($array_dades[0]['percent_esp_product_2_s5'.$cont.'']=="0,0"){
				 echo '< 0,1%';
			 
			 }else{
			 	echo $array_dades[0]['percent_esp_product_2_s5'.$cont.''].'%';
			 }
			
			 
			 echo '</td></tr>';
			 if($id==72 || $id==71 || $id==70 || $id==69 || $id==68){
			 echo'<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">VAB</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">'.number_format($array_dades[0]['eur_vab_s5'], 0, '.', '.') .' &euro;</td></tr>';
			 }else{
			 
			 }
			 
			 echo '</table><span style=" width:100%; text-align:left; font-size:12px">*M&aacute;s informaci&oacute;n haciendo clic sobre la esfera</span>'; 
			?></div>
<div class="info" id="serveis6_info"><?php echo '<table style=" width:100%"><tr><td colspan="2" class="cap_taula">Act. inmobiliarias</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB '; if($id==72){echo "regional";}else if($id==71 || $id==70 || $id==69 || $id==68){echo "insular";}else{echo "municipal";} echo '</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['percent_esp_product_s6'.$cont.''],',')) {
			 
			 	echo $array_dades[0]['percent_esp_product_s6'.$cont.''].',0%';
			 }elseif ($array_dades[0]['percent_esp_product_s6'.$cont.'']=="0,0"){
				 echo '< 0,1%';
			 
			 }else{
			 	echo $array_dades[0]['percent_esp_product_s6'.$cont.''].'%';
			 }
			 
			 
			 echo '</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB servicios</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['percent_esp_product_2_s6'.$cont.''],',')) {
			 
			 	echo $array_dades[0]['percent_esp_product_2_s6'.$cont.''].',0%';
			 }elseif ($array_dades[0]['percent_esp_product_2_s6'.$cont.'']=="0,0"){
				 echo '< 0,1%';
			 
			 }else{
			 	echo $array_dades[0]['percent_esp_product_2_s6'.$cont.''].'%';
			 }
			 
			 echo '</td></tr>';
			 if($id==72 || $id==71 || $id==70 || $id==69 || $id==68){
			 echo'<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">VAB</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">'.number_format($array_dades[0]['eur_vab_s6'], 0, '.', '.') .' &euro;</td></tr>';
			 }else{
			 
			 }
			 
			 echo '</table><span style=" width:100%; text-align:left; font-size:12px">*M&aacute;s informaci&oacute;n haciendo clic sobre la esfera</span>'; 
			?></div>
<div class="info" id="serveis7_info"><?php echo '<table style=" width:100%"><tr><td colspan="2" class="cap_taula">Act. profesionales, cient&iacute;ficas y t&eacute;cnicas</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB '; if($id==72){echo "regional";}else if($id==71 || $id==70 || $id==69 || $id==68){echo "insular";}else{echo "municipal";} echo '</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['percent_esp_product_s7'.$cont.''],',')) {
			 
			 	echo $array_dades[0]['percent_esp_product_s7'.$cont.''].',0%';
			 }elseif ($array_dades[0]['percent_esp_product_s7'.$cont.'']=="0,0"){
				 echo '< 0,1%';
			 
			 }else{
			 	echo $array_dades[0]['percent_esp_product_s7'.$cont.''].'%';
			 }
			 
			 
			 echo '</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB servicios</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['percent_esp_product_2_s7'.$cont.''],',')) {
			 
			 	echo $array_dades[0]['percent_esp_product_2_s7'.$cont.''].',0%';
			 }elseif ($array_dades[0]['percent_esp_product_2_s7'.$cont.'']=="0,0"){
				 echo '< 0,1%';
			 
			 }else{
			 	echo $array_dades[0]['percent_esp_product_2_s7'.$cont.''].'%';
			 }
			
			 
			 echo '</td></tr>';
			 if($id==72 || $id==71 || $id==70 || $id==69 || $id==68){
			 echo'<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">VAB</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">'.number_format($array_dades[0]['eur_vab_s7'], 0, '.', '.') .' &euro;</td></tr>';
			 }else{
			 
			 }
			 
			 echo '</table><span style=" width:100%; text-align:left; font-size:12px">*M&aacute;s informaci&oacute;n haciendo clic sobre la esfera</span>'; 
			?></div>
<div class="info" id="serveis8_info"><?php echo '<table style=" width:100%"><tr><td colspan="2" class="cap_taula">Act. administrativas y auxiliares</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB '; if($id==72){echo "regional";}else if($id==71 || $id==70 || $id==69 || $id==68){echo "insular";}else{echo "municipal";} echo '</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['percent_esp_product_s8'.$cont.''],',')) {
			 
			 	echo $array_dades[0]['percent_esp_product_s8'.$cont.''].',0%';
			 }elseif ($array_dades[0]['percent_esp_product_s8'.$cont.'']=="0,0"){
				 echo '< 0,1%';
			 
			 }else{
			 	echo $array_dades[0]['percent_esp_product_s8'.$cont.''].'%';
			 }
			
			 
			 echo '</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB servicios</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['percent_esp_product_2_s8'.$cont.''],',')) {
			 
			 	echo $array_dades[0]['percent_esp_product_2_s8'.$cont.''].',0%';
			 }elseif ($array_dades[0]['percent_esp_product_2_s8'.$cont.'']=="0,0"){
				 echo '< 0,1%';
			 
			 }else{
			 	echo $array_dades[0]['percent_esp_product_2_s8'.$cont.''].'%';
			 }
			 
			 
			 echo '</td></tr>';
			 if($id==72 || $id==71 || $id==70 || $id==69 || $id==68){
			 echo'<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">VAB</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">'.number_format($array_dades[0]['eur_vab_s8'], 0, '.', '.') .' &euro;</td></tr>';
			 }else{
			 
			 }
			 
			 echo '</table><span style=" width:100%; text-align:left; font-size:12px">*M&aacute;s informaci&oacute;n haciendo clic sobre la esfera</span>'; 
			?></div>
<div class="info" id="serveis9_info"><?php echo '<table style=" width:100%"><tr><td colspan="2" class="cap_taula">Adm. p&uacute;blica, defensa y seguridad social</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB '; if($id==72){echo "regional";}else if($id==71 || $id==70 || $id==69 || $id==68){echo "insular";}else{echo "municipal";} echo '</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['percent_esp_product_s9'.$cont.''],',')) {
			 
			 	echo $array_dades[0]['percent_esp_product_s9'.$cont.''].',0%';
			 }elseif ($array_dades[0]['percent_esp_product_s9'.$cont.'']=="0,0"){
				 echo '< 0,1%';
			 
			 }else{
			 	echo $array_dades[0]['percent_esp_product_s9'.$cont.''].'%';
			 }
			 
			 
			 echo '</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB servicios</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 
			 if (!contiene($array_dades[0]['percent_esp_product_2_s9'.$cont.''],',')) {
			 
			 	echo $array_dades[0]['percent_esp_product_2_s9'.$cont.''].',0%';
			 }elseif ($array_dades[0]['percent_esp_product_2_s9'.$cont.'']=="0,0"){
				 echo '< 0,1%';
			 
			 }else{
			 	echo $array_dades[0]['percent_esp_product_2_s9'.$cont.''].'%';
			 }
			 
			 echo '</td></tr>';
			 if($id==72 || $id==71 || $id==70 || $id==69 || $id==68){
			 echo'<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">VAB</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">'.number_format($array_dades[0]['eur_vab_s9'], 0, '.', '.') .' &euro;</td></tr>';
			 }else{
			 
			 }
			 
			 echo '</table><span style=" width:100%; text-align:left; font-size:12px">*M&aacute;s informaci&oacute;n haciendo clic sobre la esfera</span>'; 
			?></div>
<div class="info" id="serveis10_info"><?php echo '<table style=" width:100%"><tr><td colspan="2" class="cap_taula">Educaci&oacute;n</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB '; if($id==72){echo "regional";}else if($id==71 || $id==70 || $id==69 || $id==68){echo "insular";}else{echo "municipal";} echo '</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['percent_esp_product_s10'.$cont.''],',')) {
			 
			 	echo $array_dades[0]['percent_esp_product_s10'.$cont.''].',0%';
			 }elseif ($array_dades[0]['percent_esp_product_s10'.$cont.'']=="0,0"){
				 echo '< 0,1%';
			 
			 }else{
			 	echo $array_dades[0]['percent_esp_product_s10'.$cont.''].'%';
			 }
			 
			 
			 
			 echo '</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB servicios</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['percent_esp_product_2_s10'.$cont.''],',')) {
			 
			 	echo $array_dades[0]['percent_esp_product_2_s10'.$cont.''].',0%';
			 }elseif ($array_dades[0]['percent_esp_product_2_s10'.$cont.'']=="0,0"){
				 echo '< 0,1%';
			 
			 }else{
			 	echo $array_dades[0]['percent_esp_product_2_s10'.$cont.''].'%';
			 }
			 
			 
			 echo '</td></tr>';
			 if($id==72 || $id==71 || $id==70 || $id==69 || $id==68){
			 echo'<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">VAB</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">'.number_format($array_dades[0]['eur_vab_s10'], 0, '.', '.') .' &euro;</td></tr>';
			 }else{
			 
			 }
			 
			 echo '</table><span style=" width:100%; text-align:left; font-size:12px">*M&aacute;s informaci&oacute;n haciendo clic sobre la esfera</span>'; 
			?></div>
<div class="info" id="serveis11_info"><?php echo '<table style=" width:100%"><tr><td colspan="2" class="cap_taula">Sanidad y servicios sociales</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB '; if($id==72){echo "regional";}else if($id==71 || $id==70 || $id==69 || $id==68){echo "insular";}else{echo "municipal";} echo '</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['percent_esp_product_s11'.$cont.''],',')) {
			 
			 	echo $array_dades[0]['percent_esp_product_s11'.$cont.''].',0%';
			 }elseif ($array_dades[0]['percent_esp_product_s11'.$cont.'']=="0,0"){
				 echo '< 0,1%';
			 
			 }else{
			 	echo $array_dades[0]['percent_esp_product_s11'.$cont.''].'%';
			 }
			
			 
			 echo '</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB servicios</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['percent_esp_product_2_s11'.$cont.''],',')) {
			 
			 	echo $array_dades[0]['percent_esp_product_2_s11'.$cont.''].',0%';
			 }elseif ($array_dades[0]['percent_esp_product_2_s11'.$cont.'']=="0,0"){
				 echo '< 0,1%';
			 
			 }else{
			 	echo $array_dades[0]['percent_esp_product_2_s11'.$cont.''].'%';
			 }
			
			 
			 echo '</td></tr>';
			 if($id==72 || $id==71 || $id==70 || $id==69 || $id==68){
			 echo'<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">VAB</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">'.number_format($array_dades[0]['eur_vab_s11'], 0, '.', '.') .' &euro;</td></tr>';
			 }else{
			 
			 }
			 
			 echo '</table><span style=" width:100%; text-align:left; font-size:12px">*M&aacute;s informaci&oacute;n haciendo clic sobre la esfera</span>'; 
			?></div>
<div class="info" id="serveis12_info"><?php echo '<table style=" width:100%"><tr><td colspan="2" class="cap_taula">Act. art&iacute;sticas, recreativas y de entretenimiento</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB '; if($id==72){echo "regional";}else if($id==71 || $id==70 || $id==69 || $id==68){echo "insular";}else{echo "municipal";} echo '</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['percent_esp_product_s12'.$cont.''],',')) {
			 
			 	echo $array_dades[0]['percent_esp_product_s12'.$cont.''].',0%';
			 }elseif ($array_dades[0]['percent_esp_product_s12'.$cont.'']=="0,0"){
				 echo '< 0,1%';
			 
			 }else{
			 	echo $array_dades[0]['percent_esp_product_s12'.$cont.''].'%';
			 }
			 
			 
			 echo '</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB servicios</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['percent_esp_product_2_s12'.$cont.''],',')) {
			 
			 	echo $array_dades[0]['percent_esp_product_2_s12'.$cont.''].',0%';
			 }elseif ($array_dades[0]['percent_esp_product_2_s12'.$cont.'']=="0,0"){
				 echo '< 0,1%';
			 
			 }else{
			 	echo $array_dades[0]['percent_esp_product_2_s12'.$cont.''].'%';
			 }
			 
			 
			 echo '</td></tr>';
			 if($id==72 || $id==71 || $id==70 || $id==69 || $id==68){
			 echo'<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">VAB</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">'.number_format($array_dades[0]['eur_vab_s12'], 0, '.', '.') .' &euro;</td></tr>';
			 }else{
			 
			 }
			 
			 echo '</table><span style=" width:100%; text-align:left; font-size:12px">*M&aacute;s informaci&oacute;n haciendo clic sobre la esfera</span>'; 
			?></div>
<div class="info" id="serveis13_info"><?php echo '<table style=" width:100%"><tr><td colspan="2" class="cap_taula">Otros servicios</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB '; if($id==72){echo "regional";}else if($id==71 || $id==70 || $id==69 || $id==68){echo "insular";}else{echo "municipal";} echo '</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['percent_esp_product_s13'.$cont.''],',')) {
			 
			 	echo $array_dades[0]['percent_esp_product_s13'.$cont.''].',0%';
			 }elseif ($array_dades[0]['percent_esp_product_s13'.$cont.'']=="0,0"){
				 echo '< 0,1%';
			 
			 }else{
			 	echo $array_dades[0]['percent_esp_product_s13'.$cont.''].'%';
			 }
			 
			 
			 echo '</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB servicios</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['percent_esp_product_2_s13'.$cont.''],',')) {
			 
			 	echo $array_dades[0]['percent_esp_product_2_s13'.$cont.''].',0%';
			 }elseif ($array_dades[0]['percent_esp_product_2_s13'.$cont.'']=="0,0"){
				 echo '< 0,1%';
			 
			 }else{
			 	echo $array_dades[0]['percent_esp_product_2_s13'.$cont.''].'%';
			 }
			 
			 
			 echo '</td></tr>';
			 if($id==72 || $id==71 || $id==70 || $id==69 || $id==68){
			 echo'<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">VAB</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">'.number_format($array_dades[0]['eur_vab_s13'], 0, '.', '.') .' &euro;</td></tr>';
			 }else{
			 
			 }
			 
			 echo '</table><span style=" width:100%; text-align:left; font-size:12px">*M&aacute;s informaci&oacute;n haciendo clic sobre la esfera</span>'; 
			?></div>
<div class="info" id="serveis14_info"><?php echo '<table style=" width:100%"><tr><td colspan="2" class="cap_taula">Act. de los hogares (servicios dom&eacute;sticos y autoproducci&oacute;n)</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB '; if($id==72){echo "regional";}else if($id==71 || $id==70 || $id==69 || $id==68){echo "insular";}else{echo "municipal";} echo '</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['percent_esp_product_s14'.$cont.''],',')) {
			 
			 	echo $array_dades[0]['percent_esp_product_s14'.$cont.''].',0%';
			 }elseif ($array_dades[0]['percent_esp_product_s14'.$cont.'']=="0,0"){
				 echo '< 0,1%';
			 
			 }else{
			 	echo $array_dades[0]['percent_esp_product_s14'.$cont.''].'%';
			 }
			
			 echo '</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB servicios</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['percent_esp_product_2_s14'.$cont.''],',')) {
			 
			 	echo $array_dades[0]['percent_esp_product_2_s14'.$cont.''].',0%';
			 }elseif ($array_dades[0]['percent_esp_product_2_s14'.$cont.'']=="0,0"){
				 echo '< 0,1%';
			 
			 }else{
			 	echo $array_dades[0]['percent_esp_product_2_s14'.$cont.''].'%';
			 }
			 
			 
			 echo '</td></tr>';
			 if($id==72 || $id==71 || $id==70 || $id==69 || $id==68){
			 echo'<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">VAB</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">'.number_format($array_dades[0]['eur_vab_s14'], 0, '.', '.') .' &euro;</td></tr>';
			 }else{
			 
			 }
			 
			 echo '</table><span style=" width:100%; text-align:left; font-size:12px">*M&aacute;s informaci&oacute;n haciendo clic sobre la esfera</span>'; 
			?></div>
<div class="info" id="serveis15_info"><?php echo '<table style=" width:100%"><tr><td colspan="2" class="cap_taula">Act. de organizaciones y organismos territoriales</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB '; if($id==72){echo "regional";}else if($id==71 || $id==70 || $id==69 || $id==68){echo "insular";}else{echo "municipal";} echo '</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['percent_esp_product_s15'.$cont.''],',')) {
			 
			 	echo $array_dades[0]['percent_esp_product_s15'.$cont.''].',0%';
			 }elseif ($array_dades[0]['percent_esp_product_s15'.$cont.'']=="0,0"){
				 echo '< 0,1%';
			 
			 }else{
			 	echo $array_dades[0]['percent_esp_product_s15'.$cont.''].'%';
			 }
			 
			 
			 echo '</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB servicios</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['percent_esp_product_2_s15'.$cont.''],',')) {
			 
			 	echo $array_dades[0]['percent_esp_product_2_s15'.$cont.''].',0%';
			 }elseif ($array_dades[0]['percent_esp_product_2_s15'.$cont.'']=="0,0"){
				 echo '< 0,1%';
			 
			 }else{
			 	echo $array_dades[0]['percent_esp_product_2_s15'.$cont.''].'%';
			 }
			 
			 
			 echo '</td></tr>';
			 if($id==72 || $id==71 || $id==70 || $id==69 || $id==68){
			 echo'<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">VAB</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">'.number_format($array_dades[0]['eur_vab_s15'], 0, '.', '.') .' &euro;</td></tr>';
			 }else{
			 
			 }
			 
			 echo '</table><span style=" width:100%; text-align:left; font-size:12px">*M&aacute;s informaci&oacute;n haciendo clic sobre la esfera</span>'; 
			?></div>
<div class="info" id="construccio_info"><?php echo '<table style=" width:100%"><tr><td colspan="2" class="cap_taula">Construcci&oacute;n</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB '; if($id==72){echo "regional";}else if($id==71 || $id==70 || $id==69 || $id==68){echo "insular";}else{echo "municipal";} echo '</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['percent_esp_product_c'.$cont.''],',')) {
			 
			 	echo $array_dades[0]['percent_esp_product_c'.$cont.''].',0%';
			 }elseif ($array_dades[0]['percent_esp_product_c'.$cont.'']=="0,0"){
				 echo '< 0,1%';
			 
			 }else{
			 	echo $array_dades[0]['percent_esp_product_c'.$cont.''].'%';
			 }
			 
			 
			 echo '</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">VAB</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">'.number_format($array_dades[0]['eur_vab_c'], 0, '.', '.') .' &euro;</td></tr>
			 </table><span style=" width:100%; text-align:left; font-size:12px">*M&aacute;s informaci&oacute;n haciendo clic sobre la esfera</span>'; ?></div>
<div class="info" id="agricultura_info"><?php echo '<table style=" width:100%"><tr><td colspan="2" class="cap_taula">Agricultura, ganader&iacute;a, silvicultura y pesca</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB '; if($id==72){echo "regional";}else if($id==71 || $id==70 || $id==69 || $id==68){echo "insular";}else{echo "municipal";} echo '</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['percent_esp_product_a'.$cont.''],',')) {
			 
			 	echo $array_dades[0]['percent_esp_product_a'.$cont.''].',0%';
			 }elseif ($array_dades[0]['percent_esp_product_a'.$cont.'']=="0,0"){
				 echo '< 0,1%';
			 
			 }else{
			 	echo $array_dades[0]['percent_esp_product_a'.$cont.''].'%';
			 }
			 
			 
			 echo '</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">VAB</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">'.number_format($array_dades[0]['eur_vab_a'], 0, '.', '.') .' &euro;</td></tr>
			 </table><span style=" width:100%; text-align:left; font-size:12px">*M&aacute;s informaci&oacute;n haciendo clic sobre la esfera</span>'; ?></div>
<div class="info" id="industria_info"><?php echo '<table style=" width:100%"><tr><td colspan="2" class="cap_taula">Industria</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB '; if($id==72){echo "regional";}else if($id==71 || $id==70 || $id==69 || $id==68){echo "insular";}else{echo "municipal";} echo '</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['percent_esp_product_i'.$cont.''],',')) {
			 
			 	echo $array_dades[0]['percent_esp_product_i'.$cont.''].',0%';
			 }elseif ($array_dades[0]['percent_esp_product_i'.$cont.'']=="0,0"){
				 echo '< 0,1%';
			 
			 }else{
			 	echo $array_dades[0]['percent_esp_product_i'.$cont.''].'%';
			 }
			 
			 
			 echo '</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">VAB</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">'.number_format($array_dades[0]['eur_vab_i'], 0, '.', '.') .' &euro;</td></tr>
			 </table><span style=" width:100%; text-align:left; font-size:12px">*M&aacute;s informaci&oacute;n haciendo clic sobre la esfera</span>'; ?></div>
<div class="info" id="industria1_info"><?php echo '<table style=" width:100%"><tr><td colspan="2" class="cap_taula">Industria extractiva</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB '; if($id==72){echo "regional";}else if($id==71 || $id==70 || $id==69 || $id==68){echo "insular";}else{echo "municipal";} echo '</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['percent_esp_product_i1'.$cont.''],',')) {
			 
			 	echo $array_dades[0]['percent_esp_product_i1'.$cont.''].',0%';
			 }elseif ($array_dades[0]['percent_esp_product_i1'.$cont.'']=="0,0"){
				 echo '< 0,1%';
			 
			 }else{
			 	echo $array_dades[0]['percent_esp_product_i1'.$cont.''].'%';
			 }
			
			 
			 echo '</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB industria</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['percent_esp_product_2_i1'.$cont.''],',')) {
			 
			 	echo $array_dades[0]['percent_esp_product_2_i1'.$cont.''].',0%';
			 }elseif ($array_dades[0]['percent_esp_product_2_i1'.$cont.'']=="0,0"){
				 echo '< 0,1%';
			 
			 }else{
			 	echo $array_dades[0]['percent_esp_product_2_i1'.$cont.''].'%';
			 }
			
			 
			 echo '</td></tr>';
			 if($id==72 || $id==71 || $id==70 || $id==69 || $id==68){
			 echo'<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">VAB</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">'.number_format($array_dades[0]['eur_vab_i1'], 0, '.', '.') .' &euro;</td></tr>';
			 }else{
			 
			 }
			 
			 echo '</table><span style=" width:100%; text-align:left; font-size:12px">*M&aacute;s informaci&oacute;n haciendo clic sobre la esfera</span>'; 
			?></div>
<div class="info" id="industria2_info"><?php echo '<table style=" width:100%"><tr><td colspan="2" class="cap_taula">Industria manufacturera</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB '; if($id==72){echo "regional";}else if($id==71 || $id==70 || $id==69 || $id==68){echo "insular";}else{echo "municipal";} echo '</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['percent_esp_product_i2'.$cont.''],',')) {
			 
			 	echo $array_dades[0]['percent_esp_product_i2'.$cont.''].',0%';
			 }elseif ($array_dades[0]['percent_esp_product_i2'.$cont.'']=="0,0"){
				 echo '< 0,1%';
			 
			 }else{
			 	echo $array_dades[0]['percent_esp_product_i2'.$cont.''].'%';
			 }
			
			 
			 echo '</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB industria</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['percent_esp_product_2_i2'.$cont.''],',')) {
			 
			 	echo $array_dades[0]['percent_esp_product_2_i2'.$cont.''].',0%';
			 }elseif ($array_dades[0]['percent_esp_product_2_i2'.$cont.'']=="0,0"){
				 echo '< 0,1%';
			 
			 }else{
			 	echo $array_dades[0]['percent_esp_product_2_i2'.$cont.''].'%';
			 }
			
			 
			 echo '</td></tr>';
			 if($id==72 || $id==71 || $id==70 || $id==69 || $id==68){
			 echo'<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">VAB</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">'.number_format($array_dades[0]['eur_vab_i2'], 0, '.', '.') .' &euro;</td></tr>';
			 }else{
			 
			 }
			 
			 echo '</table><span style=" width:100%; text-align:left; font-size:12px">*M&aacute;s informaci&oacute;n haciendo clic sobre la esfera</span>'; 
			?></div>
<div class="info" id="industria3_info"><?php echo '<table style=" width:100%"><tr><td colspan="2" class="cap_taula">Suministro energ&eacute;tico</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB '; if($id==72){echo "regional";}else if($id==71 || $id==70 || $id==69 || $id==68){echo "insular";}else{echo "municipal";} echo '</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['percent_esp_product_i3'.$cont.''],',')) {
			 
			 	echo $array_dades[0]['percent_esp_product_i3'.$cont.''].',0%';
			 }elseif ($array_dades[0]['percent_esp_product_i3'.$cont.'']=="0,0"){
				 echo '< 0,1%';
			 
			 }else{
			 	echo substr($array_dades[0]['percent_esp_product_i3'.$cont.''],0,4).'%';
			 }
			
			 
			 echo '</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB industria</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['percent_esp_product_2_i3'.$cont.''],',')) {
			 
			 	echo $array_dades[0]['percent_esp_product_2_i3'.$cont.''].',0%';
			 }elseif ($array_dades[0]['percent_esp_product_2_i3'.$cont.'']=="0,0"){
				 echo '< 0,1%';
			 
			 }else{
			 	echo $array_dades[0]['percent_esp_product_2_i3'.$cont.''].'%';
			 }
			 
			 
			 echo '</td></tr>';
			 if($id==72 || $id==71 || $id==70 || $id==69 || $id==68){
			 echo'<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">VAB</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">'.number_format($array_dades[0]['eur_vab_i3'], 0, '.', '.') .' &euro;</td></tr>';
			 }else{
			 
			 }
			 
			 echo '</table><span style=" width:100%; text-align:left; font-size:12px">*M&aacute;s informaci&oacute;n haciendo clic sobre la esfera</span>'; 
			?></div>
<div class="info" id="industria4_info"><?php echo '<table style=" width:100%"><tr><td colspan="2" class="cap_taula">Suministro de agua, saneamiento y reciclaje</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB '; if($id==72){echo "regional";}else if($id==71 || $id==70 || $id==69 || $id==68){echo "insular";}else{echo "municipal";} echo '</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['percent_esp_product_i4'.$cont.''],',')) {
			 
			 	echo $array_dades[0]['percent_esp_product_i4'.$cont.''].',0%';
			 }elseif ($array_dades[0]['percent_esp_product_i4'.$cont.'']=="0,0"){
				 echo '< 0,1%';
			 
			 }else{
			 	echo substr($array_dades[0]['percent_esp_product_i4'.$cont.''],0,4).'%';
			 }
			 
			 
			 echo '</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB industria</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['percent_esp_product_2_i4'.$cont.''],',')) {
			 
			 	echo $array_dades[0]['percent_esp_product_2_i4'.$cont.''].',0%';
			 }elseif ($array_dades[0]['percent_esp_product_s4'.$cont.'']=="0,0"){
				 echo '< 0,1%';
			 
			 }else{
			 	echo $array_dades[0]['percent_esp_product_2_i4'.$cont.''].'%';
				 
			 }
			 
			 
			 echo '</td></tr>';
			 if($id==72 || $id==71 || $id==70 || $id==69 || $id==68){
			 echo'<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">VAB</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">'.number_format($array_dades[0]['eur_vab_i4'], 0, '.', '.') .' &euro;</td></tr>';
			 }else{
			 
			 }
			 
			 echo '</table><span style=" width:100%; text-align:left; font-size:12px">*M&aacute;s informaci&oacute;n haciendo clic sobre la esfera</span>'; 
			?></div>
            
<div class="info" id="total_info">
	<?php echo '<table style=" width:100%"><tr><td colspan="2" class="cap_taula">'.str_replace(',','.',$array_dades[0]['municipi']).'</td></tr>
     
     <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">VAB</td><td style=" background:#fff; color:#444; padding:10px; text-align:center; border-bottom:1px solid #444;">'.number_format($array_dades[0]['eur_vab_total'], 0, '.', '.') .' &euro;</td></tr>
     </table><span style=" width:100%; text-align:left; font-size:12px">*M&aacute;s informaci&oacute;n haciendo clic sobre la esfera</span>'; 
	 ?>
 </div>


<div id="contingut_sectors" class="contingut_sectors">
<form id="form1" name="form1" style="margin:10px; margin-top:20px; display:<?php echo ($fitxa!='' ? 'none' : 'block'); ?>;">Territorio:  
    <select id="enterprisebox" onChange="javascript:valueselect(this)" style='font-family: Inter,Arial,sans-serif;' >
		<option id="0">Seleccione un territorio</option>
		<?php
		for($i=0;$i<(count($array_llocs)-1); $i++){

		if($array_llocs[$i]['id']==68){

			echo "
				  <option value='' disabled=\"disabled\">&nbsp;</option>
				  <option value='' disabled=\"disabled\">Islas</option>
				  ";
		}else if($array_llocs[$i]['id']==1){
			echo "<option value='' disabled=\"disabled\">&nbsp;</option>
				  <option value='' disabled=\"disabled\">Municipios de Mallorca</option>";

		}else if($array_llocs[$i]['id']==54){
			echo "<option value='' disabled=\"disabled\">&nbsp;</option>
				  <option value='' disabled=\"disabled\">Municipios de Menorca</option>";
		}else if($array_llocs[$i]['id']==62){
			echo "<option value='' disabled=\"disabled\">&nbsp;</option>
				  <option value='' disabled=\"disabled\">Municipios de Eivissa</option>";
		}
			if($id==$array_llocs[$i]['id']){
				echo "<option value='".$array_llocs[$i]['id']."' selected>".$array_llocs[$i]['municipi']."</option>";
			}else{
				echo "<option value='".$array_llocs[$i]['id']."'>".$array_llocs[$i]['municipi']."</option>";
			}
		}
	?>
    </select>
</form>

<script src="../js/highcharts.js"></script>
		<!--<script src="js/modules/exporting.js"></script>-->
<div class="pbox" id="div1">&nbsp;</div>
<div class="pbox" id="div2"></div>

<!--Població bolla central-->
<div class="pbox" id="div3">
</div>
<!--Població bolla central-->
<!--Sectors-->
<!--Agricultura-->
<div class="pbox" id="div4">
<?php echo '<table style=" width:100%" id="tabla1"><tr><td colspan="2" class="cap_taula">Agricultura, ganader&iacute;a, silvicultura y pesca</td></tr>';

			 echo '<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444;">% VAB '; if($id==72){echo "regional";}else if($id==71 || $id==70 || $id==69 || $id==68){echo "insular";}else{echo "municipal";} echo '</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['percent_esp_product_a'],',')) {
			 
			 	echo $array_dades[0]['percent_esp_product_a'].',0%';
			 
			 }else{
			 	echo substr($array_dades[0]['percent_esp_product_a'],0,4).'%';
			 }
			 
			 
			 echo '</td></tr>';
			
			
			 echo '<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">VAB</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">'.number_format($array_dades[0]['eur_vab_a'], 0, '.', '.') .' &euro;</td></tr>';
			 
			 
			 echo '<tr><td colspan="2"><div id="container_4" class="container_chart" style="min-width: 280px; height: 200px; max-width: 600px; width: 400px; margin: 0 auto;"></div></td></tr>';
			 
			 //if($id==72 || $id==71 || $id==70 || $id==69 || $id==68){
				 echo '<tr><td colspan="2"><div id="container_branques_4" class="container_chart" style="min-width: 280px; height: 200px; max-width: 600px; width: 400px; margin: 0 auto;"></div></td></tr>';
			 //}
			 
			 echo '<tr><td colspan="2" class="subtitol_taula">Trabajo</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% Empleo '; if($id==72){echo "regional";}else if($id==71 || $id==70 || $id==69 || $id==68){echo "insular";}else{echo "municipal";} echo '</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (number_format($array_dades[0]['ocupats_a'], 0, '.', '.')==0) {
				echo "0,0%";
			}elseif (!contiene($array_dades[0]['percent_ocupacio_a'],',')) {
			 
			 	echo $array_dades[0]['percent_ocupacio_a'].',0%';
			 }elseif ($array_dades[0]['percent_ocupacio_a']=="0,0" && $array_dades[0]['ocupats_a']!=0){
				 echo $array_dades[0]['percent_ocupacio_a'].'<0,1%';
			 }else{
			 	echo substr($array_dades[0]['percent_ocupacio_a'],0,4).'%';
			 }
			 
			 
			 echo '</td></tr>';
			 
	
			 echo '<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:#fff solid 1px; ">Ocupados</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:#fff solid 1px;">'.number_format($array_dades[0]['ocupats_a'], 0, '.', '.') .'</td></tr>';
	
			 //if($id==72 || $id==71 || $id==70 || $id==69 || $id==68){
				 //Gràfic formatge
			 	echo '<tr id="a_container_treball_4" class="container_chart">
			 			<td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-top:1px solid #444;">
							Distribución por ramas de actividad
						</td>
						<td style=" background:#fff; color:#444; padding:10px; text-align:right; border-top:1px solid #444;">
				 			<a id="a_4" class="enllas_taronja" href="#" onclick="alterna_visibilitat(\'container_treball_4\',\'divt_4\');return false;">
								<div id="divt_4">[+]</div>
							</a>
				 		</td>
					</tr>';
				 echo '<tr><td colspan="2" style="border-bottom:1px solid #444;"><div id="container_treball_4" class="pbox container_chart" style="min-width: 280px; height: 170px; max-width: 600px; width: 400px; margin: 0 auto;"></div></td></tr>';
				 //Gràfic línees
				 echo '<tr id="a_container_linea_treball_4" class="container_chart">
			 			<td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:#fff solid 1px;">
							Evolución temporal
						</td>
						<td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:#fff solid 1px;">
				 			<a class="enllas_taronja" href="#" onclick="alterna_visibilitat(\'container_linea_treball_4\',\'divlt_4\',\'textlt_4\');return false;">
								<div id ="divlt_4">[+]</div>
							</a>
				 		</td>
					</tr>';
				 echo '<tr class="pbox" id="textlt_4"><td colspan="2">
							<span style="color:#ffa101; font-size:13px; position:absolute; font-style:italic; margin-top:-10px; margin-bottom:10px; padding-left:10px;">% var. anual</span>
					</td></tr>';
				  echo '<tr><td colspan="2"><div id="container_linea_treball_4" class="container_chart" class="pbox" style="min-width: 280px; height: 200px; max-width: 600px; width: 400px; margin-top:15px;"></div></td></tr>';
			 //}
			 
			 echo '<tr><td colspan="2" class="subtitol_taula">Tejido empresarial</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% Empresas '; if($id==72){echo "regional";}else if($id==71 || $id==70 || $id==69 || $id==68){echo "insular";}else{echo "municipal";} echo '</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (number_format(round(str_replace(',','.',$array_dades[0]['empreses_a']),0), 0, '.', '.')==0) {
				echo "0,0%";
			}elseif (!contiene($array_dades[0]['percent_empreses_a'],',')) {
			 
			 	echo $array_dades[0]['percent_empreses_a'].',0%';
			 
			 }else{
			 	echo substr($array_dades[0]['percent_empreses_a'],0,4).'%';
			 }
			
			 
			 echo '</td></tr>';
			 
			 echo '<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:#fff solid 1px;">Empresas</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:#fff solid 1px;">'.number_format(round(str_replace(',','.',$array_dades[0]['empreses_a']),0), 0, '.', '.') .'</td></tr>';
	
			 //if($id==72 || $id==71 || $id==70 || $id==69 || $id==68){
				 //gràfic formatge
				 echo '<tr id="a_container_teixit_4" class="container_chart">
			 			<td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-top:1px solid #444;">
							Distribución por ramas de actividad
						</td>
						<td style=" background:#fff; color:#444; padding:10px; text-align:right; border-top:1px solid #444;">
				 			<a class="enllas_taronja" href="#" onclick="alterna_visibilitat(\'container_teixit_4\',\'divte_4\');return false;">
								<div id ="divte_4">[+]</div>
							</a>
				 		</td>
					</tr>';
				 if (number_format(round(str_replace(',','.',$array_dades[0]['empreses_a']),0), 0, '.', '.')!=0)
				 	echo '<tr><td colspan="2" style="border-bottom:1px solid #444;"><div id="container_teixit_4" class="pbox container_chart" style="min-width: 280px; height: 170px; max-width: 600px; width: 400px; margin: 0 auto;"></div></td></tr>';
				 //Gràfic línees
				 echo '<tr id="a_container_linea_teixit_4" class="container_chart">
			 			<td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:#fff solid 1px;">
							Evolución temporal
						</td>
						<td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:#fff solid 1px;">
				 			<a class="enllas_taronja" href="#" onclick="alterna_visibilitat(\'container_linea_teixit_4\',\'divlte_4\',\'textlte_4\');return false;">
								<div id ="divlte_4">[+]</div>
							</a>
				 		</td>
					</tr>';
					echo '<tr class="pbox" id="textlte_4"><td colspan="2">
							<span style="color:#ffa101; font-size:13px; position:absolute; font-style:italic; margin-top:-10px; margin-bottom:10px; padding-left:10px;">% var. anual</span>
					</td></tr>';
				  echo '<tr><td colspan="2"><div id="container_linea_teixit_4" class="pbox container_chart" style="min-width: 280px; height: 200px; max-width: 600px; width: 400px; margin-top:15px;"></div></td></tr>';
			 //}
	
			 if($id==72){
			 echo '<tr><td colspan="2" class="subtitol_taula">Orientaci&oacute;n exterior</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">Demanda externa</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['demanda_externa_a'],',')) {
			 
			 	echo $array_dades[0]['demanda_externa_a'].',0%';
			 
			 }else{
			 	echo substr($array_dades[0]['demanda_externa_a'],0,4).'%';
			 }
			 
			 
			 echo '</td></tr>';
			 }/*elseif($id==71 || $id==70 || $id==69 || $id==68){
			 echo '<tr><td colspan="2" class="subtitol_taula">Orientaci&oacute;n exterior</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left;">Demanda externa</td><td style=" background:#fff; color:#444; padding:10px; text-align:right;">';
			 
			 if (!contiene($array_dades[0]['demanda_externa_a'],',')) {
			 
			 	echo $array_dades[0]['demanda_externa_a'].',0%';
			 
			 }else{
			 	echo substr($array_dades[0]['demanda_externa_a'],0,4).'%';
			 }
			 
			 
			 echo '</td></tr>';
			 }*/
			 if($id==72){
			 echo '<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:#fff solid 1px;">% Inversi&oacute;n extranjera</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:#fff solid 1px;">';
			 
			 if (!contiene($array_dades[0]['ied_a'],',')) {
			 
			 	echo $array_dades[0]['ied_a'].',0%';
			 
			 }else{
			 	echo substr($array_dades[0]['ied_a'],0,4).'%';
			 }
			
			 
			 echo '</td></tr>';
			 }
			 
			 /*echo '<tr><td colspan="2" style=" background:#444; color: #fff; padding:10px;">&iquest;Deseas localizar sobre el archipi&eacute;lago la presencia de este sector?
			 		<p>&bull; <a href="//www.impulsabalears.org/index.php/mapas-interactivos-y-especializacion-islas?sector=4" class="enllas_blanc" target="'.($fitxa!="" ? "_blank" : "_parent").'">Por isla</a><br>
					   &bull; <a href="//www.impulsabalears.org/index.php/recursos/i-herramientas/i-especializaci%C3%B3n/mapas-interactivos-i-especializacion?sector=4" class="enllas_blanc" target="'.($fitxa!="" ? "_blank" : "_parent").'">Por municipio</a></p>
					</td></tr>';*/
			/*if($id==72){	
			 echo '<tr><td colspan="2" style=" background:#444; color: #fff; padding:10px; margin-top:10px"><a href="//www.impulsabalears.org/index.php/recursos/i-herramientas/i-especializaci%C3%B3n/mapas-interregionales?sector=4" class="enllas_blanc" target="'.($fitxa!="" ? "_blank" : "_parent").'">&iquest;Deseas situar en el entramado regional europeo el grado de especializaci&oacute;n de Balears en este sector?</a>
					</td></tr>';
			 }*/
			 echo '</table>'; ?>
</div>
<!--Fi agricultura-->
<!-- Construcció -->
<div class="pbox" id="div5">
<?php echo '<table style=" width:100%"><tr><td colspan="2" class="cap_taula">Construcci&oacute;n</td></tr>';

			 echo '<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB '; if($id==72){echo "regional";}else if($id==71 || $id==70 || $id==69 || $id==68){echo "insular";}else{echo "municipal";} echo '</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['percent_esp_product_c'],',')) {
			 
			 	echo $array_dades[0]['percent_esp_product_c'].',0%';
			 
			 }else{
			 	echo substr($array_dades[0]['percent_esp_product_c'],0,4).'%';
			 }
			 
			 
			 echo '</td></tr>';
			
			
			 echo '<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">VAB</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">'.number_format($array_dades[0]['eur_vab_c'], 0, '.', '.') .' &euro;</td></tr>';
			 
			 
			 echo '<tr><td colspan="2"><div id="container_6" class="container_chart" style="min-width: 280px; height: 200px; max-width: 600px; width: 400px; margin: 0 auto;"></div></td></tr>';
			 
			 //if($id==72 || $id==71 || $id==70 || $id==69 || $id==68){
				 echo '<tr><td colspan="2"><div id="container_branques_5" class="container_chart" style="min-width: 280px; height: 200px; max-width: 600px; width: 400px; margin: 0 auto;"></div></td></tr>';
			 //}
			 
			 echo '<tr><td colspan="2" class="subtitol_taula">Trabajo</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% Empleo '; if($id==72){echo "regional";}else if($id==71 || $id==70 || $id==69 || $id==68){echo "insular";}else{echo "municipal";} echo '</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (number_format($array_dades[0]['ocupats_c'], 0, '.', '.')==0) {
				echo "0,0%";
			}elseif (!contiene($array_dades[0]['percent_ocupacio_c'],',')) {
			 
			 	echo $array_dades[0]['percent_ocupacio_c'].',0%';
			 
			 }else{
			 	echo substr($array_dades[0]['percent_ocupacio_c'],0,4).'%';
			 }
			
			 
			 echo '</td></tr>';
			 
			 echo '<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:#fff solid 1px;">Ocupados</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:#fff solid 1px;">'.number_format($array_dades[0]['ocupats_c'], 0, '.', '.') .'</td></tr>';
	
		  	 //if($id==72 || $id==71 || $id==70 || $id==69 || $id==68){
				 echo '<tr id="a_container_treball_5" class="container_chart">
			 			<td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-top:1px solid #444;">
							Distribución por ramas de actividad
						</td>
						<td style=" background:#fff; color:#444; padding:10px; text-align:right; border-top:1px solid #444;">
				 			<a class="enllas_taronja" href="#" onclick="alterna_visibilitat(\'container_treball_5\',\'divt_5\');return false;">
								<div id ="divt_5">[+]</div>
							</a>
				 		</td>
					</tr>';
				 echo '<tr><td colspan="2" style="border-bottom:1px solid #444;"><div id="container_treball_5" class="pbox container_chart" style="min-width: 280px; height: 170px; max-width: 600px; width: 400px; margin: 0 auto;"></div></td></tr>';
				 //Gràfic línees
				 echo '<tr id="a_container_linea_treball_5" class="container_chart">
			 			<td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:#fff solid 1px;">
							Evolución temporal
						</td>
						<td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:#fff solid 1px;">
				 			<a class="enllas_taronja" href="#" onclick="alterna_visibilitat(\'container_linea_treball_5\',\'divlt_5\',\'textlt_5\');return false;">
								<div id ="divlt_5">[+]</div>
							</a>
				 		</td>
					</tr>';
					echo '<tr class="pbox" id="textlt_5"><td colspan="2">
							<span style="color:#ffa101; font-size:13px; position:absolute; font-style:italic; margin-top:-10px; margin-bottom:10px; padding-left:10px;">% var. anual</span>
					</td></tr>';
				  echo '<tr><td colspan="2"><div id="container_linea_treball_5" class="pbox container_chart" style="min-width: 280px; height: 200px; max-width: 600px; width: 400px; margin-top:15px;"></div></td></tr>';
			 //}
			 
			 
			 echo '<tr><td colspan="2" class="subtitol_taula">Tejido empresarial</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% Empresas '; if($id==72){echo "regional";}else if($id==71 || $id==70 || $id==69 || $id==68){echo "insular";}else{echo "municipal";} echo '</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (number_format(round(str_replace(',','.',$array_dades[0]['empreses_c']),0), 0, '.', '.')==0) {
				echo "0,0%";
			}elseif (!contiene($array_dades[0]['percent_empreses_c'],',')) {
			 
			 	echo $array_dades[0]['percent_empreses_c'].',0%';
			 
			 }else{
			 	echo substr($array_dades[0]['percent_empreses_c'],0,4).'%';
			 }
			 
			 
			 echo '</td></tr>';
			 
			 echo '<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:#fff solid 1px;">Empresas</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:#fff solid 1px;">'.number_format(round(str_replace(',','.',$array_dades[0]['empreses_c']),0), 0, '.', '.') .'</td></tr>';
	
			//if($id==72 || $id==71 || $id==70 || $id==69 || $id==68){
				 //gràfic formatge
				echo '<tr id="a_container_teixit_5" class="container_chart">
			 			<td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-top:1px solid #444;">
							Distribución por ramas de actividad
						</td>
						<td style=" background:#fff; color:#444; padding:10px; text-align:right; border-top:1px solid #444;">
				 			<a class="enllas_taronja" href="#" onclick="alterna_visibilitat(\'container_teixit_5\',\'divte_5\');return false;">
								<div id ="divte_5">[+]</div>
							</a>
				 		</td>
					</tr>';
				if (number_format(round(str_replace(',','.',$array_dades[0]['empreses_c']),0), 0, '.', '.') != 0)
				 	echo '<tr><td colspan="2" style="border-bottom:1px solid #444;"><div id="container_teixit_5" class="pbox container_chart" style="min-width: 280px; height: 170px; max-width: 600px; width: 400px; margin: 0 auto;"></div></td></tr>';
				 //Gràfic línees
				 echo '<tr id="a_container_linea_teixit_5" class="container_chart">
			 			<td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:#fff solid 1px;">
							Evolución temporal
						</td>
						<td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:#fff solid 1px;">
				 			<a class="enllas_taronja" href="#" onclick="alterna_visibilitat(\'container_linea_teixit_5\',\'divlte_5\',\'textlte_5\');return false;">
								<div id ="divlte_5">[+]</div>
							</a>
				 		</td>
					</tr>';
					echo '<tr class="pbox" id="textlte_5"><td colspan="2">
							<span style="color:#ffa101; font-size:13px; position:absolute; font-style:italic; margin-top:-10px; margin-bottom:10px; padding-left:10px;">% var. anual</span>
					</td></tr>';
				  echo '<tr><td colspan="2"><div id="container_linea_teixit_5" class="pbox container_chart" style="min-width: 280px; height: 200px; max-width: 600px; width: 400px; margin-top:15px;"></div></td></tr>';
			 //}
			 
			 if($id==72){
			 echo '<tr><td colspan="2" class="subtitol_taula">Orientaci&oacute;n exterior</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">Demanda externa</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['demanda_externa_c'],',')) {
			 
			 	echo $array_dades[0]['demanda_externa_c'].',0%';
			 
			 }else{
			 	echo substr($array_dades[0]['demanda_externa_c'],0,4).'%';
			 }
			 
			 
			 echo '</td></tr>';
			 }/*elseif($id==71 || $id==70 || $id==69 || $id==68){
			 echo '<tr><td colspan="2" class="subtitol_taula">Orientaci&oacute;n exterior</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left;">Demanda externa</td><td style=" background:#fff; color:#444; padding:10px; text-align:right;">';
			 
			 if (!contiene($array_dades[0]['demanda_externa_c'],',')) {
			 
			 	echo $array_dades[0]['demanda_externa_c'].',0%';
			 
			 }else{
			 	echo substr($array_dades[0]['demanda_externa_c'],0,4).'%';
			 }
			 
			 
			 echo '</td></tr>';
			 }*/
			 if($id==72){
			 echo '<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:#fff solid 1px;">% Inversi&oacute;n extranjera</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:#fff solid 1px;">';
			 
			 if (!contiene($array_dades[0]['ied_c'],',')) {
			 
			 	echo $array_dades[0]['ied_c'].',0%';
			 
			 }else{
			 	echo substr($array_dades[0]['ied_c'],0,4).'%';
			 }
			 
			 
			 echo '</td></tr>';
			 }
			 
			/* echo '<tr><td colspan="2" style=" background:#444; color: #fff; padding:10px;">&iquest;Deseas localizar sobre el archipi&eacute;lago la presencia de este sector?
			 		<p>&bull; <a href="//www.impulsabalears.org/index.php/mapas-interactivos-y-especializacion-islas?sector=5" class="enllas_blanc" target="'.($fitxa!="" ? "_blank" : "_parent").'">Por isla</a><br>
					   &bull; <a href="//www.impulsabalears.org/index.php/recursos/i-herramientas/i-especializaci%C3%B3n/mapas-interactivos-i-especializacion?sector=5" class="enllas_blanc" target="'.($fitxa!="" ? "_blank" : "_parent").'">Por municipio</a></p>
					</td></tr>';
			if($id==72){	
			echo '<tr><td colspan="2" style=" background:#444; color: #fff; padding:10px; margin-top:10px"><a href="//www.impulsabalears.org/index.php/recursos/i-herramientas/i-especializaci%C3%B3n/mapas-interregionales?sector=5" class="enllas_blanc" target="'.($fitxa!="" ? "_blank" : "_parent").'">&iquest;Deseas situar en el entramado regional europeo el grado de especializaci&oacute;n de Balears en este sector?</a>
					</td></tr>';
			 }*/
			 echo '</table>'; ?>
             </div>
<!--Fi construcció -->
<!--Indústria-->
<div class="pbox" id="div6">
<?php echo '<table style=" width:100%"><tr><td colspan="2" class="cap_taula">Industria</td></tr>';

			 echo '<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB '; if($id==72){echo "regional";}else if($id==71 || $id==70 || $id==69 || $id==68){echo "insular";}else{echo "municipal";} echo '</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['percent_esp_product_i'],',')) {
			 
			 	echo $array_dades[0]['percent_esp_product_i'].',0%';
			 
			 }else{
			 	echo substr($array_dades[0]['percent_esp_product_i'],0,4).'%';
			 }
			 
			 
			 echo '</td></tr>';
			
			
			 echo '<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">VAB</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">'.number_format($array_dades[0]['eur_vab_i'], 0, '.', '.') .' &euro;</td></tr>';
			 
			 
			 echo '<tr><td colspan="2"><div id="container_7" class="container_chart" style="min-width: 280px; height: 200px; max-width: 600px; width: 400px; margin: 0 auto;"></div></td></tr>';
			 
			 if($id==72 || $id==71 || $id==70 || $id==69 || $id==68){
				 echo '<tr><td colspan="2"><div id="container_branques_7" class="container_chart" style="min-width: 280px; height: 200px; max-width: 600px; width: 400px; margin: 0 auto;"></div></td></tr>';
			 }
			 
			 echo '<tr><td colspan="2" class="subtitol_taula">Trabajo</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% Empleo '; if($id==72){echo "regional";}else if($id==71 || $id==70 || $id==69 || $id==68){echo "insular";}else{echo "municipal";} echo '</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			if (number_format($array_dades[0]['ocupats_i'], 0, '.', '.')==0) {
				echo "0,0%";
			}elseif (!contiene($array_dades[0]['percent_ocupacio_i'],',')) {
			 
			 	echo $array_dades[0]['percent_ocupacio_i'].',0%';
			 
			 }else{
			 	echo substr($array_dades[0]['percent_ocupacio_i'],0,4).'%';
			 }
			 
			 
			 echo '</td></tr>';
			 
			 echo '<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:#fff solid 1px;">Ocupados</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:#fff solid 1px;">'.number_format($array_dades[0]['ocupats_i'], 0, '.', '.') .'</td></tr>';
	
			 //if($id==72 || $id==71 || $id==70 || $id==69 || $id==68){
				 //gráfic formatge
				 echo '<tr id="a_container_treball_7" class="container_chart">
			 			<td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-top:1px solid #444;">
							Distribución por ramas de actividad
						</td>
						<td style=" background:#fff; color:#444; padding:10px; text-align:right; border-top:1px solid #444;">
				 			<a class="enllas_taronja" href="#" onclick="alterna_visibilitat(\'container_treball_7\',\'divt_7\');return false;">
								<div id ="divt_7">[+]</div>
							</a>
				 		</td>
					</tr>';
				 echo '<tr><td colspan="2" style="border-bottom:1px solid #444;"><div id="container_treball_7" class="pbox container_chart" style="min-width: 280px; height: 170px; max-width: 600px; width: 400px; margin: 0 auto;"></div></td></tr>';
				 //Gràfic línees
				 echo '<tr id="a_container_linea_treball_7" class="container_chart">
			 			<td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:#fff solid 1px;">
							Evolución temporal
						</td>
						<td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:#fff solid 1px;">
				 			<a class="enllas_taronja" href="#" onclick="alterna_visibilitat(\'container_linea_treball_7\',\'divlt_7\',\'textlt_7\');return false;">
								<div id ="divlt_7">[+]</div>
							</a>
				 		</td>
					</tr>';
					echo '<tr class="pbox" id="textlt_7"><td colspan="2">
							<span style="color:#ffa101; font-size:13px; position:absolute; font-style:italic; margin-top:-10px; margin-bottom:10px; padding-left:10px;">% var. anual</span>
					</td></tr>';
				  echo '<tr><td colspan="2"><div id="container_linea_treball_7" class="pbox container_chart" style="min-width: 280px; height: 200px; max-width: 600px; width: 400px; margin-top:15px;"></div></td></tr>';
			 //}
	
			 echo '<tr><td colspan="2" class="subtitol_taula">Tejido empresarial</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% Empresas '; if($id==72){echo "regional";}else if($id==71 || $id==70 || $id==69 || $id==68){echo "insular";}else{echo "municipal";} echo '</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (number_format(round(str_replace(',','.',$array_dades[0]['empreses_i']),0), 0, '.', '.')==0) {
				echo "0,0%";
			}elseif (!contiene($array_dades[0]['percent_empreses_i'],',')) {
			 
			 	echo $array_dades[0]['percent_empreses_i'].',0%';
			 
			 }else{
			 	echo substr($array_dades[0]['percent_empreses_i'],0,4).'%';
			 }
			 
			 
			 echo '</td></tr>';
			 
			 echo '<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:#fff solid 1px;">Empresas</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:#fff solid 1px;">'.number_format(round(str_replace(',','.',$array_dades[0]['empreses_i']),0), 0, '.', '.') .'</td></tr>';
	
			 //if($id==72 || $id==71 || $id==70 || $id==69 || $id==68){
				 //gràfic formatge
				 echo '<tr id="a_container_teixit_7" class="container_chart">
			 			<td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:#fff solid 1px;">
							Distribución por ramas de actividad
						</td>
						<td style=" background:#fff; color:#444; padding:10px; text-align:right; border-top:1px solid #444;">
				 			<a class="enllas_taronja" href="#" onclick="alterna_visibilitat(\'container_teixit_7\',\'divte_7\');return false;">
								<div id ="divte_7">[+]</div>
							</a>
				 		</td>
					</tr>';
				 echo '<tr><td colspan="2" style="border-bottom:1px solid #444;"><div id="container_teixit_7" class="pbox container_chart" style="min-width: 280px; height: 170px; max-width: 600px; width: 400px; margin: 0 auto;"></div></td></tr>';
				 //Gràfic línees
				 echo '<tr id="a_container_linea_teixit_7" class="container_chart">
			 			<td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:#fff solid 1px;">
							Evolución temporal
						</td>
						<td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:#fff solid 1px;">
				 			<a class="enllas_taronja" href="#" onclick="alterna_visibilitat(\'container_linea_teixit_7\',\'divlte_7\',\'textlte_7\');return false;">
								<div id ="divlte_7">[+]</div>
							</a>
				 		</td>
					</tr>';
					echo '<tr class="pbox" id="textlte_7"><td colspan="2">
							<span style="color:#ffa101; font-size:13px; position:absolute; font-style:italic; margin-top:-10px; margin-bottom:10px; padding-left:10px;">% var. anual</span>
					</td></tr>';
				  echo '<tr><td colspan="2"><div id="container_linea_teixit_7" class="pbox container_chart" style="min-width: 280px; height: 200px; max-width: 600px; width: 400px; margin-top:15px;"></div></td></tr>';
			 //}
			 
			 if($id==72){
			 echo '<tr><td colspan="2" class="subtitol_taula">Orientaci&oacute;n exterior</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">Demanda externa</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['demanda_externa_i'],',')) {
			 
			 	echo $array_dades[0]['demanda_externa_i'].',0%';
			 
			 }else{
			 	echo substr($array_dades[0]['demanda_externa_i'],0,4).'%';
			 }
			 
			 
			 echo '</td></tr>';
			 }/*elseif($id==71 || $id==70 || $id==69 || $id==68){
			 echo '<tr><td colspan="2" class="subtitol_taula">Orientaci&oacute;n exterior</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left;">Demanda externa</td><td style=" background:#fff; color:#444; padding:10px; text-align:right;">';
			 
			 if (!contiene($array_dades[0]['demanda_externa_i'],',')) {
			 
			 	echo $array_dades[0]['demanda_externa_i'].',0%';
			 
			 }else{
			 	echo substr($array_dades[0]['demanda_externa_i'],0,4).'%';
			 }
			 
			 
			 echo '</td></tr>';
			 }*/
			 if($id==72){
			 echo '<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:#fff solid 1px;">% Inversi&oacute;n extranjera</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:#fff solid 1px;">';
			 
			 if (!contiene($array_dades[0]['ied_i'],',')) {
			 
			 	echo $array_dades[0]['ied_i'].',0%';
			 
			 }else{
			 	echo substr($array_dades[0]['ied_i'],0,4).'%';
			 }
			 
			 
			 echo '</td></tr>';
			 }
			 
			/* echo '<tr><td colspan="2" style=" background:#444; color: #fff; padding:10px;">&iquest;Deseas localizar sobre el archipi&eacute;lago la presencia de este sector?
			 		<p>&bull; <a href="//www.impulsabalears.org/index.php/mapas-interactivos-y-especializacion-islas?sector=6" class="enllas_blanc" target="'.($fitxa!="" ? "_blank" : "_parent").'">Por isla</a><br>
					   &bull; <a href="//www.impulsabalears.org/index.php/recursos/i-herramientas/i-especializaci%C3%B3n/mapas-interactivos-i-especializacion?sector=6" class="enllas_blanc" target="'.($fitxa!="" ? "_blank" : "_parent").'">Por municipio</a></p>
					</td></tr>';
			if($id==72){		
			echo '<tr><td colspan="2" style=" background:#444; color: #fff; padding:10px; margin-top:10px"><a href="//www.impulsabalears.org/index.php/recursos/i-herramientas/i-especializaci%C3%B3n/mapas-interregionales?sector=6" class="enllas_blanc" target="'.($fitxa!="" ? "_blank" : "_parent").'">&iquest;Deseas situar en el entramado regional europeo el grado de especializaci&oacute;n de Balears en este sector?</a>
					</td></tr>';
			 }*/
			 echo '</table>'; ?>
</div>
<!--Fi indústria-->
<!--Serveis-->
<div class="pbox" id="div7">
<?php echo '<table style=" width:100%"><tr><td colspan="2" class="cap_taula">Servicios</td></tr>';

			 echo '<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB '; if($id==72){echo "regional";}else if($id==71 || $id==70 || $id==69 || $id==68){echo "insular";}else{echo "municipal";} echo '</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['percent_esp_product_s'],',')) {
			 
			 	echo $array_dades[0]['percent_esp_product_s'].',0%';
			 
			 }else{
			 	echo substr($array_dades[0]['percent_esp_product_s'],0,4).'%';
			 }
			 
			 
			 echo '</td></tr>';
			
			
			 echo '<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">VAB</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">'.number_format($array_dades[0]['eur_vab_s'], 0, '.', '.') .' &euro;</td></tr>';
			 
			 
			 echo '<tr><td colspan="2"><div id="container_5" class="container_chart" style="min-width: 280px; height: 200px; max-width: 600px; width: 400px; margin: 0 auto;"></div></td></tr>';
			 
			 if($id==72 || $id==71 || $id==70 || $id==69 || $id==68){
				 echo '<tr><td colspan="2"><div id="container_branques_6" class="container_chart" style="min-width: 280px; height: 200px; max-width: 600px; width: 400px; margin: 0 auto;"></div></td></tr>';
			 }
			 
			 echo '<tr><td colspan="2" class="subtitol_taula">Trabajo</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% Empleo '; if($id==72){echo "regional";}else if($id==71 || $id==70 || $id==69 || $id==68){echo "insular";}else{echo "municipal";} echo '</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (number_format($array_dades[0]['ocupats_s'], 0, '.', '.')==0) {
				echo "0,0%";
			}elseif (!contiene($array_dades[0]['percent_ocupacio_s'],',')) {
			 
			 	echo $array_dades[0]['percent_ocupacio_s'].',0%';
			 
			 }else{
			 	echo substr($array_dades[0]['percent_ocupacio_s'],0,4).'%';
			 }
			 
			 
			 echo '</td></tr>';
			 
			 echo '<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:#fff solid 1px;">Ocupados</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:#fff solid 1px;">'.number_format($array_dades[0]['ocupats_s'], 0, '.', '.') .'</td></tr>';
	
			//if($id==72 || $id==71 || $id==70 || $id==69 || $id==68){
				//gràfic formatge
				echo '<tr id="a_container_treball_6" class="container_chart">
			 			<td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-top:1px solid #444;">
							Distribución por ramas de actividad
						</td>
						<td style=" background:#fff; color:#444; padding:10px; text-align:right; border-top:1px solid #444;">
				 			<a class="enllas_taronja" href="#" onclick="alterna_visibilitat(\'container_treball_6\',\'divt_6\');return false;">
								<div id ="divt_6">[+]</div>
							</a>
				 		</td>
					</tr>';
				 echo '<tr><td colspan="2" style="border-bottom:1px solid #444;"><div id="container_treball_6" class="pbox container_chart" style="min-width: 280px; height: 170px; max-width: 600px; width: 400px; margin: 0 auto;"></div></td></tr>';
				 //Gràfic línees
				 echo '<tr id="a_container_linea_treball_6">
			 			<td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:#fff solid 1px;">
							Evolución temporal
						</td>
						<td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:#fff solid 1px;">
				 			<a class="enllas_taronja" href="#" onclick="alterna_visibilitat(\'container_linea_treball_6\',\'divlt_6\',\'textlt_6\');return false;">
								<div id ="divlt_6">[+]</div>
							</a>
				 		</td>
					</tr>';
					echo '<tr class="pbox" id="textlt_6"><td colspan="2">
							<span style="color:#ffa101; font-size:13px; position:absolute; font-style:italic; margin-top:-10px; margin-bottom:10px; padding-left:10px;">% var. anual</span>
					</td></tr>';
				  echo '<tr><td colspan="2"><div id="container_linea_treball_6" class="pbox" style="min-width: 280px; height: 200px; max-width: 600px; width: 400px; margin-top:15px;"></div></td></tr>';
			 //}
			 
			 echo '<tr><td colspan="2" class="subtitol_taula">Tejido empresarial</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% Empresas '; if($id==72){echo "regional";}else if($id==71 || $id==70 || $id==69 || $id==68){echo "i<strong></strong>nsular";}else{echo "municipal";} echo '</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (number_format(round(str_replace(',','.',$array_dades[0]['empreses_s']),0), 0, '.', '.')==0) {
				echo "0,0%";
			}elseif (!contiene($array_dades[0]['percent_empreses_s'],',')) {
			 
			 	echo $array_dades[0]['percent_empreses_s'].',0%';
			 
			 }else{
			 	echo substr($array_dades[0]['percent_empreses_s'],0,4).'%';
			 }
			 
			 
			 echo '</td></tr>';
			 
			 echo '<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:#fff solid 1px;">Empresas</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:#fff solid 1px;">'.number_format(round(str_replace(',','.',$array_dades[0]['empreses_s']),0), 0, '.', '.') .'</td></tr>';
	
			//if($id==72 || $id==71 || $id==70 || $id==69 || $id==68){
				//gràfic formatge
				echo '<tr id="a_container_teixit_6" class="container_chart">
			 			<td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-top:1px solid #444;">
							Distribución por ramas de actividad
						</td>
						<td style=" background:#fff; color:#444; padding:10px; text-align:right; border-top:1px solid #444;">
				 			<a class="enllas_taronja" href="#" onclick="alterna_visibilitat(\'container_teixit_6\',\'divte_6\');return false;">
								<div id ="divte_6">[+]</div>
							</a>
				 		</td>
					</tr>';
				if (number_format(round(str_replace(',','.',$array_dades[0]['empreses_s']),0), 0, '.', '.')!=0)
				 	echo '<tr><td colspan="2" style="border-bottom:1px solid #444;"><div id="container_teixit_6" class="pbox container_chart" style="min-width: 280px; height: 170px; max-width: 600px; width: 400px; margin: 0 auto;"></div></td></tr>';
				 //Gràfic línees
				 echo '<tr id="a_container_linea_teixit_6">
			 			<td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:#fff solid 1px;">
							Evolución temporal
						</td>
						<td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:#fff solid 1px;">
				 			<a class="enllas_taronja" href="#" onclick="alterna_visibilitat(\'container_linea_teixit_6\',\'divlte_6\',\'textlte_6\');return false;">
								<div id ="divlte_6">[+]</div>
							</a>
				 		</td>
					</tr>';
					echo '<tr class="pbox" id="textlte_6"><td colspan="2">
							<span style="color:#ffa101; font-size:13px; position:absolute; font-style:italic; margin-top:-10px; margin-bottom:10px; padding-left:10px;">% var. anual</span>
					</td></tr>';
				  echo '<tr><td colspan="2"><div id="container_linea_teixit_6" class="pbox container_chart" style="min-width: 280px; height: 200px; max-width: 600px; width: 400px; margin-top:15px;"></div></td></tr>';
			 //}
			 
			 if($id==72){
			 echo '<tr><td colspan="2" class="subtitol_taula">Orientaci&oacute;n exterior</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">Demanda externa</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['demanda_externa_s'],',')) {
			 
			 	echo $array_dades[0]['demanda_externa_s'].',0%';
			 
			 }else{
			 	echo substr($array_dades[0]['demanda_externa_s'],0,4).'%';
			 }
			 
			 
			 echo '</td></tr>';
			 }/*elseif($id==71 || $id==70 || $id==69 || $id==68){
			 echo '<tr><td colspan="2" class="subtitol_taula">Orientaci&oacute;n exterior</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left;">Demanda externa</td><td style=" background:#fff; color:#444; padding:10px; text-align:right;">';
			 
			 if (!contiene($array_dades[0]['demanda_externa_s'],',')) {
			 
			 	echo $array_dades[0]['demanda_externa_s'].',0%';
			 
			 }else{
			 	echo substr($array_dades[0]['demanda_externa_s'],0,4).'%';
			 }
			 
			 
			 echo '</td></tr>';
			 }*/
			 if($id==72){
			 echo '<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:#fff solid 1px;">% Inversi&oacute;n extranjera</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:#fff solid 1px;">';
			 
			 if (!contiene($array_dades[0]['ied_s'],',')) {
			 
			 	echo $array_dades[0]['ied_s'].',0%';
			 
			 }else{
			 	echo substr($array_dades[0]['ied_s'],0,4).'%';
			 }
			 
			 
			 echo '</td></tr>';
			 }
			 
			/* echo '<tr><td colspan="2" style=" background:#444; color: #fff; padding:10px;">&iquest;Deseas localizar sobre el archipi&eacute;lago la presencia de este sector?
			 		<p>&bull; <a href="//www.impulsabalears.org/index.php/mapas-interactivos-y-especializacion-islas?sector=7" class="enllas_blanc" target="'.($fitxa!="" ? "_blank" : "_parent").'">Por isla</a><br>
					   &bull; <a href="//www.impulsabalears.org/index.php/recursos/i-herramientas/i-especializaci%C3%B3n/mapas-interactivos-i-especializacion?sector=7" class="enllas_blanc" target="'.($fitxa!="" ? "_blank" : "_parent").'">Por municipio</a></p>
					</td></tr>';
			 if($id==72){
			 echo '<tr><td colspan="2" style=" background:#444; color: #fff; padding:10px; margin-top:10px"><a href="//www.impulsabalears.org/index.php/recursos/i-herramientas/i-especializaci%C3%B3n/mapas-interregionales?sector=7" class="enllas_blanc" target="'.($fitxa!="" ? "_blank" : "_parent").'">&iquest;Deseas situar en el entramado regional europeo el grado de especializaci&oacute;n de Balears en este sector?</a>
					</td></tr>';
			}	*/	
			 echo '</table>'; ?>
</div>
<!--Fi serveis-->
<!--Central-->
<div class="pbox" id="div_central">
<?php echo '<table style=" width:100%"><tr><td colspan="2" class="cap_taula">Total</td></tr>';		
			
			 echo '<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">VAB</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">'.number_format($array_dades[0]['eur_vab_total'], 0, '.', '.') .' &euro;</td></tr>';
			 
			 echo '<tr>
			 		<td style=" background:#fff;  text-align:left;padding-top:10px; padding-left:10px; padding-bottom:10px;color: #ffa101;">Agricultura</td>
					<td style=" background:#fff; color:#444; text-align:right; padding-right:10px; padding-top:10px; padding-bottom:10px;">'.str_replace(".",",",$array_dades[0]['percent_esp_product_a']) .'%</td>
				</tr>';
			 
			 echo '<tr>
			 		<td style=" background:#fff;  text-align:left; padding-left:10px; padding-bottom:10px;color: #ffa101;">Industria</td>
					<td style=" background:#fff; color:#444; text-align:right; padding-right:10px;  padding-bottom:10px;">'.str_replace(".",",",$array_dades[0]['percent_esp_product_i']) .'%</td>
				</tr>';
			 
			 echo '<tr>
			 		<td style=" background:#fff;  text-align:left; padding-left:10px; padding-bottom:10px;color: #ffa101;">Construcción</td>
					<td style=" background:#fff; color:#444; text-align:right; padding-right:10px; padding-bottom:10px; ">'.str_replace(".",",",$array_dades[0]['percent_esp_product_c']) .'%</td>
				</tr>';
			 
			 echo '<tr>
			 		<td style=" background:#fff;  text-align:left;padding-bottom:10px; padding-left:10px;color: #ffa101;">Servicios</td>
					<td style=" background:#fff; color:#444; padding-bottom:10px; text-align:right; padding-right:10px; ">'.str_replace(".",",",$array_dades[0]['percent_esp_product_s']) .'%</td>
				</tr>';
	
	
			 //echo '<tr><td colspan="2"><div id="container_central" style="min-width: 280px; height: 200px; max-width: 600px; width: 400px; margin: 0 auto;"></div></td></tr>';
			 
			 echo '<tr><td colspan="2" class="subtitol_taula">Trabajo</td></tr>';
			 
			 echo '<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:#fff solid 1px;">Ocupados</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:#fff solid 1px;">'.number_format($array_dades[0]['ocupats_total'], 0, '.', '.') .'</td></tr>';
	
			//if($id==72 || $id==71 || $id==70 || $id==69 || $id==68){
				//gràfic formatge
				 echo '<tr><td colspan="2" style="border-bottom:1px solid #444;"><div id="container_treball_central" class="pbox container_chart" style="min-width: 280px; height: 200px; max-width: 600px; width: 400px; margin: 0 auto;"></div></td></tr>';
				 //Gràfic línees
				 echo '<tr id="a_container_linea_treball_central">
			 			<td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:#fff solid 1px;">
							Evolución temporal
						</td>
						<td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:#fff solid 1px;">
				 			<a class="enllas_taronja" href="#" onclick="alterna_visibilitat(\'container_linea_treball_central\',\'divlt_central\',\'textlt_central\');return false;">
								<div id ="divlt_central">[+]</div>
							</a>
				 		</td>
					</tr>';
					echo '<tr class="pbox" id="textlt_central"><td colspan="2">
							<span style="color:#ffa101; font-size:13px; position:absolute; font-style:italic; margin-top:-10px; margin-bottom:10px; padding-left:10px;">% var. anual</span>
					</td></tr>';
				  echo '<tr><td colspan="2"><div id="container_linea_treball_central" class="pbox" style="min-width: 280px; height: 200px; max-width: 600px; width: 400px; margin-top:15px;"></div></td></tr>';
			 //}
			 
			 echo '<tr><td colspan="2" class="subtitol_taula">Tejido empresarial</td></tr>';
			 
			 echo '<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:#fff solid 1px;">Empresas</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:#fff solid 1px;">'.number_format(round(str_replace(',','.',$array_dades[0]['empreses_total']),0), 0, '.', '.') .'</td></tr>';
	
			//if($id==72 || $id==71 || $id==70 || $id==69 || $id==68){
				 echo '<tr><td colspan="2" style="border-bottom:1px solid #444;"><div id="container_teixit_central" class="pbox container_chart" style="min-width: 280px; height: 200px; max-width: 600px; width: 400px; margin: 0 auto;"></div></td></tr>';
				 //Gràfic línees
				 echo '<tr id="a_container_linea_teixit_central">
			 			<td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:#fff solid 1px;">
							Evolución temporal
						</td>
						<td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:#fff solid 1px;">
				 			<a class="enllas_taronja" href="#" onclick="alterna_visibilitat(\'container_linea_teixit_central\',\'divlte_central\',\'textlte_central\');return false;">
								<div id ="divlte_central">[+]</div>
							</a>
				 		</td>
					</tr>';
					echo '<tr class="pbox" id="textlte_central"><td colspan="2">
							<span style="color:#ffa101; font-size:13px; position:absolute; font-style:italic; margin-top:-10px; margin-bottom:10px; padding-left:10px;">% var. anual</span>
					</td></tr>';
				  echo '<tr><td colspan="2"><div id="container_linea_teixit_central" class="pbox" style="min-width: 280px; height: 200px; max-width: 600px; width: 400px; margin-top:15px;"></div></td></tr>';
			 //}
			 
			 if($id==72 /*|| $id==71 || $id==70 || $id==69 || $id==68*/){
			 echo '<tr><td colspan="2" class="subtitol_taula">Orientaci&oacute;n exterior</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:#ffa101 solid 0px;">Demanda externa</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:#ffa101 solid 0px;">';
			 
			 if (!contiene($array_dades[0]['demanda_externa_total'],',')) {
			 
			 	echo $array_dades[0]['demanda_externa_total'].',0%';
			 
			 }else{
			 	echo substr($array_dades[0]['demanda_externa_total'],0,4).'%';
			 }
			 
			 
			 echo '</td></tr>';
			 }
			 
			 /*echo '<tr><td colspan="2" style=" background:#444; color: #fff; padding:10px;">&iquest;Deseas localizar sobre el archipi&eacute;lago la presencia de los diferentes sectores?
			 		<p>&bull; <a href="//www.impulsabalears.org/index.php/mapas-interactivos-y-especializacion-islas" class="enllas_blanc" target="'.($fitxa!="" ? "_blank" : "_parent").'">Por isla</a><br>
					   &bull; <a href="//www.impulsabalears.org/index.php/recursos/i-herramientas/i-especializaci%C3%B3n/mapas-interactivos-i-especializacion" class="enllas_blanc" target="'.($fitxa!="" ? "_blank" : "_parent").'">Por municipio</a></p>
					</td></tr>';
			 if($id==72){
			 echo '<tr><td colspan="2" style=" background:#444; color: #fff; padding:10px; margin-top:10px"><a href="//www.impulsabalears.org/index.php/recursos/i-herramientas/i-especializaci%C3%B3n/mapas-interregionales" class="enllas_blanc" target="'.($fitxa!="" ? "_blank" : "_parent").'">&iquest;Deseas situar en el entramado regional europeo el grado de especializaci&oacute;n de Balears en los diferentes sectores?</a>
					</td></tr>';
			}	*/	
			 echo '</table>'; ?>
</div>
<!--Fi central-->
<!--Fi sectors-->

<!--Subsector Serveis-->
<?php 
$array_titols_serveis=array('Comercio y reparaciones','Transporte y almacenaje','Alojamiento y restauración','Información y comunicaciones','Act. financieras y de seguros','Act. inmobiliarias','Act profesionales, científicas y técnicas','Act. administrativas y auxiliares','Adm. pública, defensa y seguridad social','Educación','Sanidad y servicios sociales','Act. artísticas, recreativas y de entretenimiento','Otros servicios','Act. de los hogares (servicios domésticos y autoproducción)','Act. de organizaciones y organismos extraterritoriales');
$array_titols_industria=array('Industria extractiva','Industria manufacturera','Suministro energético','Suministro de agua, saneamiento y reciclaje');

	$cont=1;
	$cont_1=0;
	for($y=8;$y<23;$y++){
echo '<div class="pbox" id="div'.$y.'"><table style=" width:100%"><tr><td colspan="2" class="cap_taula">'.$array_titols_serveis[$cont_1].'</td></tr>';

			 echo '<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB '; if($id==72){echo "regional";}else if($id==71 || $id==70 || $id==69 || $id==68){echo "insular";}else{echo "municipal";} echo '</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['percent_esp_product_s'.$cont.''],',')) {
			 
			 	echo $array_dades[0]['percent_esp_product_s'.$cont.''].',0%';
			 }elseif ($array_dades[0]['percent_esp_product_s'.$cont.'']=="0,0"){
			 	echo '< 0,1%';
			 }else{
			 	echo substr($array_dades[0]['percent_esp_product_s'.$cont.''],0,4).'%';
			 }
			 
			 
			 echo '</td></tr>';
			 
			 echo '<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB servicios</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			  if (!contiene($array_dades[0]['percent_esp_product_2_s'.$cont.''],',')) {
			 
			 	echo $array_dades[0]['percent_esp_product_2_s'.$cont.''].',0%';
			 }elseif ($array_dades[0]['percent_esp_product_2_s'.$cont.'']=="0,0"){
			 	echo '< 0,1%';
			 
			 }else{
			 	echo substr($array_dades[0]['percent_esp_product_2_s'.$cont.''],0,4).'%';
			 }
			 
			 
			 
			 echo '</td></tr>';
			 
			
			if($id==72 || $id==71 || $id==70 || $id==69 || $id==68){
			 echo '<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">VAB</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">'.number_format($array_dades[0]['eur_vab_s'.$cont.''], 0, '.', '.') .' &euro;</td></tr>';
			 }
			 
			 
			 echo '<tr><td colspan="2"><div id="container_'.$y.'" class="container_chart" style="min-width: 280px; height: 200px; max-width: 600px; width: 400px; margin: 0 auto;"></div></td></tr>';
			 
			 //if($id==72 || $id==71 || $id==70 || $id==69 || $id==68){
				 echo '<tr><td colspan="2"><div id="container_branques_'.$y.'"  class="container_chart" style="min-width: 280px; height: 200px; max-width: 600px; width: 400px; margin: 0 auto;"></div></td></tr>';
			 //}
			 
			 echo '<tr><td colspan="2" class="subtitol_taula">Trabajo</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% Empleo '; if($id==72){echo "regional";}else if($id==71 || $id==70 || $id==69 || $id==68){echo "insular";}else{echo "municipal";} echo '</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 
			 if (number_format($array_dades[0]['ocupats_s'.$cont], 0, '.', '.')==0) {
				echo "0,0%";
			}elseif (!contiene($array_dades[0]['percent_ocupacio_s'.$cont.''],',')) {
			 
			 	echo $array_dades[0]['percent_ocupacio_s'.$cont.''].',0%';
			 
			 }else{
			 	echo substr($array_dades[0]['percent_ocupacio_s'.$cont.''],0,4).'%';
			 }
			 
			 
			 echo '</td></tr>';
			
			 echo '
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% Empleo servicios</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 
			 if (number_format($array_dades[0]['ocupats_s'.$cont], 0, '.', '.')==0) {
				echo "0,0%";
			}elseif (!contiene($array_dades[0]['percent_ocupacio_2_s'.$cont.''],',')) {
			 
			 	echo $array_dades[0]['percent_ocupacio_2_s'.$cont.''].',0%';
				
			 }else{
			 	echo substr($array_dades[0]['percent_ocupacio_2_s'.$cont.''],0,4).'%';
			 }
			 
			 echo '</td></tr>';
			 
			 echo '<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:#fff solid 1px;">Ocupados</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:#fff solid 1px;">'.number_format($array_dades[0]['ocupats_s'.$cont.''], 0, '.', '.') .'</td></tr>';
		
			 //if($id==72 || $id==71 || $id==70 || $id==69 || $id==68){
				 //Gràfic formatge
				 echo '<tr id="a_container_treball_'.$y.'">
			 			<td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-top:1px solid #444;">
							Distribución por ramas de actividad
						</td>
						<td style=" background:#fff; color:#444; padding:10px; text-align:right; border-top:1px solid #444;">
				 			<a class="enllas_taronja" href="#" onclick="alterna_visibilitat(\'container_treball_'.$y.'\',\'divt_'.$y.'\');return false;">
								<div id ="divt_'.$y.'">[+]</div>
							</a>
				 		</td>
					</tr>';
				 echo '<tr><td colspan="2" style="border-bottom:1px solid #444;"><div id="container_treball_'.$y.'" class="pbox container_chart" style="min-width: 280px; height: 170px; max-width: 600px; width: 400px; margin: 0 auto;"></div></td></tr>';
				 //Gràfic línees
				 echo '<tr id="a_container_linea_treball_'.$y.'">
			 			<td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:#fff solid 1px;">
							Evolución temporal
						</td>
						<td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:#fff solid 1px;">
				 			<a class="enllas_taronja" href="#" onclick="alterna_visibilitat(\'container_linea_treball_'.$y.'\',\'divlt_'.$y.'\',\'textlt_'.$y.'\');return false;">
								<div id ="divlt_'.$y.'">[+]</div>
							</a>
				 		</td>

					</tr>';
					echo '<tr class="pbox" id="textlt_'.$y.'"><td colspan="2">
							<span style="color:#ffa101; font-size:13px; position:absolute; font-style:italic; margin-top:-10px; margin-bottom:10px; padding-left:10px;">% var. anual</span>
					</td></tr>';
				  echo '<tr><td colspan="2"><div id="container_linea_treball_'.$y.'" class="pbox container_chart" style="min-width: 280px; height: 200px; max-width: 600px; width: 400px; margin-top:15px;"></div></td></tr>';
			 //}
			 
			 echo '<tr><td colspan="2" class="subtitol_taula">Tejido empresarial</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left;border-bottom:1px solid #444;">% Empresas '; if($id==72){echo "regional";}else if($id==71 || $id==70 || $id==69 || $id==68){echo "insular";}else{echo "municipal";} echo '</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 
			 if($cont==9){
			 
			 	echo "n.d.";
				
			 }else{
				 if (number_format(round(str_replace(',','.',$array_dades[0]['empreses_s'.$cont]),0), 0, ',', '.')==0) {
				echo "0,0%";
			}elseif (!contiene($array_dades[0]['percent_empreses_s'.$cont.''],',')) {
				 
					echo $array_dades[0]['percent_empreses_s'.$cont.''].',0%';
				 
				 }else{
					echo substr($array_dades[0]['percent_empreses_s'.$cont.''],0,4).'%';
				 }
			}
			
			 echo '</td></tr>';
			 
			 echo '<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% Empresas servicios</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if($cont==9){
			 
			 	echo "n.d.";
				
			 }else{
				 if (number_format(round(str_replace(',','.',$array_dades[0]['empreses_s'.$cont]),0), 0, '.', '.')==0) {
				echo "0,0%";
			}elseif (!contiene($array_dades[0]['percent_empreses_2_s'.$cont.''],',')) {
				 
					echo $array_dades[0]['percent_empreses_2_s'.$cont.''].',0%';
				 
				 }else{
					echo substr($array_dades[0]['percent_empreses_2_s'.$cont.''],0,4).'%';
				 }
			}
			 
			 echo '</td></tr>';
			 
			 echo '<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:#fff solid 1px;">Empresas</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:#fff solid 1px;">';
			 
			 if($cont==9){
			 
			 	echo "n.d.";
				
			 }else{
				 echo number_format(str_replace(',','.',$array_dades[0]['empreses_s'.$cont]), 0, '.', '.');
				
			 }
			 
			 echo '</td></tr>';
		
			//if($id==72 || $id==71 || $id==70 || $id==69 || $id==68){
				//gràfic formatge
				 echo '<tr id="a_container_teixit_'.$y.'">
			 			<td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-top:1px solid #444;">
							Distribución por ramas de actividad
						</td>
						<td style=" background:#fff; color:#444; padding:10px; text-align:right; border-top:1px solid #444;">
				 			<a class="enllas_taronja" href="#" onclick="alterna_visibilitat(\'container_teixit_'.$y.'\',\'divte_'.$y.'\');return false;">
								<div id ="divte_'.$y.'">[+]</div>
							</a>
				 		</td>

					</tr>';
				//Hem de comprovar que no tengui evolució temporal
				if ($cont!=9) {
					$query_temp  = "select var_emp_2018_s".$cont." as emp_2018, var_emp_2019_s".$cont." as emp_2019, var_emp_2020_s".$cont." as emp_2020, var_emp_2021_s".$cont." as emp_2021, var_emp_2022_s".$cont." as emp_2022 from taula_taxes_2024 WHERE id = " . $id;
					$linea_temporal = mysqli_fetch_array(mysqli_query($mysqli,$query_temp));
					if (number_format(str_replace(',','.',$array_dades[0]['empreses_s'.$cont]), 0, '.', '.')!=0 || 
						(number_format(str_replace(',','.',$array_dades[0]['empreses_s'.$cont]), 0, '.', '.')==0 
							&& ($linea_temporal["emp_2018"]!=0 || $linea_temporal["emp_2019"]!=0 || $linea_temporal["emp_2020"]!=0 || $linea_temporal["emp_2021"]!=0)))
						 echo '<tr><td id="td_teixit_'.$y.'" colspan="2" style="'.($cont!=9 ? 'border-bottom:1px solid #444;' : '').'"><div id="container_teixit_'.$y.'" class="pbox" style="min-width: 280px; height: 170px; max-width: 600px; width: 400px; margin: 0 auto;"></div></td></tr>';
				}
				 //Gràfic línees
				 echo '<tr id="a_container_linea_teixit_'.$y.'">
			 			<td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:#fff solid 1px;">
							Evolución temporal
						</td>
						<td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:#fff solid 1px;">
				 			<a class="enllas_taronja" href="#" onclick="alterna_visibilitat(\'container_linea_teixit_'.$y.'\',\'divlte_'.$y.'\',\'textlte_'.$y.'\');return false;">
								<div id ="divlte_'.$y.'">[+]</div>
							</a>
				 		</td>
					</tr>';
					echo '<tr class="pbox" id="textlte_'.$y.'"><td colspan="2">
							<span style="color:#ffa101; font-size:13px; position:absolute; font-style:italic; margin-top:-10px; margin-bottom:10px; padding-left:10px;">% var. anual</span>
					</td></tr>';
				  echo '<tr><td colspan="2"><div id="container_linea_teixit_'.$y.'" class="pbox container_chart" style="min-width: 280px; height: 200px; max-width: 600px; width: 400px; margin-top:15px;"></div></td></tr>';
			 //}
			 
			 if($id==72){
			 echo '<tr><td colspan="2" class="subtitol_taula">Orientaci&oacute;n exterior</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">Demanda externa</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
				 if($array_dades[0]['demanda_externa_s'.$cont.'']=='-'){
					echo 'n.d.';
				 }else{
				 	if (!contiene($array_dades[0]['demanda_externa_s'.$cont.''],',')) {
					 
							echo $array_dades[0]['demanda_externa_s'.$cont.''].',0%';
					 
					 	}else{
							echo substr($array_dades[0]['demanda_externa_s'.$cont.''],0,4).'%';
					 	}
					
				 }
				  if($array_dades[0]['demanda_externa_s'.$cont.'']=='-'){
					echo '</td></tr>';
				 }else{
				 	echo '</td></tr>';
				 }
			 }/*elseif($id==71 || $id==70 || $id==69 || $id==68){
			 echo '<tr><td colspan="2" class="subtitol_taula">Orientaci&oacute;n exterior</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left;">Demanda externa</td><td style=" background:#fff; color:#444; padding:10px; text-align:right;">';
			 
				 if($array_dades[0]['demanda_externa_s'.$cont.'']=='-'){
					echo 'n.d.';
				 }else{
				 	if (!contiene($array_dades[0]['demanda_externa_s'.$cont.''],',')) {
					 
							echo $array_dades[0]['demanda_externa_s'.$cont.''].',0%';
					 
					 	}else{
							echo substr($array_dades[0]['demanda_externa_s'.$cont.''],0,4).'%';
					 	}
					
				 }
				  if($array_dades[0]['demanda_externa_s'.$cont.'']=='-'){
					echo '</td></tr>';
				 }else{
				 	echo '</td></tr>';
				 }
			 }*/
			 if($id==72){
			 echo '<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:#fff solid 1px;">% Inversi&oacute;n extranjera</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:#fff solid 1px;">';
			 
			 if (!contiene($array_dades[0]['ied_s'.$cont.''],',')) {
				 
					echo $array_dades[0]['ied_s'.$cont.''].',0%';
				 
				 }else{
					echo substr($array_dades[0]['ied_s'.$cont.''],0,4).'%';
				 }
			 
			 
			 
			 echo '</td></tr>';
			 }
			 
			 /*echo '<tr><td colspan="2" style=" background:#444; color: #fff; padding:10px;">&iquest;Deseas localizar sobre el archipi&eacute;lago la presencia de este sector?
			 		<p>&bull; <a href="//www.impulsabalears.org/index.php/mapas-interactivos-y-especializacion-islas?sector='.$y.'" class="enllas_blanc" target="'.($fitxa!="" ? "_blank" : "_parent").'">Por isla</a><br>
					   &bull; <a href="//www.impulsabalears.org/index.php/recursos/i-herramientas/i-especializaci%C3%B3n/mapas-interactivos-i-especializacion?sector='.$y.'" class="enllas_blanc" target="'.($fitxa!="" ? "_blank" : "_parent").'">Por municipio</a></p>
					</td></tr>';
			if($id==72){
			echo '<tr><td colspan="2" style=" background:#444; color: #fff; padding:10px; margin-top:10px"><a href="//www.impulsabalears.org/index.php/recursos/i-herramientas/i-especializaci%C3%B3n/mapas-interregionales?sector='.$y.'" class="enllas_blanc" target="'.($fitxa!="" ? "_blank" : "_parent").'">&iquest;Deseas situar en el entramado regional europeo el grado de especializaci&oacute;n de Balears en este sector?</a>
					</td></tr>';
			 }*/
			 echo '</table></div>';
			 $cont++;
			 $cont_1++;
}
; ?>

<!--Fi Subsector Serveis-->


<!--Subsector Indústria-->
<?php 
	$cont2=1;
	$cont_2=0;
	for($y2=23;$y2<27;$y2++){
echo '<div class="pbox" id="div'.$y2.'"><table style=" width:100%"><tr><td colspan="2" class="cap_taula">'.$array_titols_industria[$cont_2].'</td></tr>';

			 echo '<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB '; if($id==72){echo "regional";}else if($id==71 || $id==70 || $id==69 || $id==68){echo "insular";}else{echo "municipal";} echo '</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['percent_esp_product_i'.$cont2.''],',')) {
				 
					echo $array_dades[0]['percent_esp_product_i'.$cont2.''].',0%';
			 }elseif ($array_dades[0]['percent_esp_product_i'.$cont2.'']=="0,0"){
			 	echo '< 0,1%';
				 
				 }else{
					echo substr($array_dades[0]['percent_esp_product_i'.$cont2.''],0,4).'%';
				 }
			 
			 
			 echo '</td></tr>';
			 
			 echo '<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% VAB industria</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['percent_esp_product_2_i'.$cont2.''],',')) {
				 
					echo $array_dades[0]['percent_esp_product_2_i'.$cont2.''].',0%';
			 }elseif ($array_dades[0]['percent_esp_product_2_i'.$cont2.'']=="0,0"){
			 	echo '< 0,1%';
				 
				 }else{
					echo $array_dades[0]['percent_esp_product_2_i'.$cont2.''].'%';
				 }
			 
			 echo '</td></tr>';
			 
			
			if($id==72 || $id==71 || $id==70 || $id==69 || $id==68){
			 echo '<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">VAB</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">'.number_format($array_dades[0]['eur_vab_i'.$cont2.''], 0, '.', '.') .' &euro;</td></tr>';
			 }
			 
			 
			 echo '<tr><td colspan="2"><div id="container_'.$y2.'" class="container_chart" style="min-width: 280px; height: 200px; max-width: 600px; width: 400px; margin: 0 auto;"></div></td></tr>';
			 
			 //if($id==72 || $id==71 || $id==70 || $id==69 || $id==68){
				 echo '<tr><td colspan="2"><div id="container_branques_'.$y2.'" style="min-width: 280px; height: 200px; max-width: 600px; width: 400px; margin: 0 auto;"></div></td></tr>';
			 //}
			 
			 echo '<tr><td colspan="2" class="subtitol_taula">Trabajo</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% Empleo '; if($id==72){echo "regional";}else if($id==71 || $id==70 || $id==69 || $id==68){echo "insular";}else{echo "municipal";} echo '</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (number_format($array_dades[0]['ocupats_i'.$cont2], 0, '.', '.')==0) {
				echo "0,0%";
			}elseif (!contiene($array_dades[0]['percent_ocupacio_i'.$cont2.''],',')) {
					echo $array_dades[0]['percent_ocupacio_i'.$cont2.''].',0%';
			 }elseif ($array_dades[0]['percent_ocupacio_i'.$cont2.''] == "0,0" 
					  && number_format($array_dades[0]['ocupats_i'.$cont2.''], 0, '.', '.')<>0){
						 echo '< 0,1%';
			 }else{
					echo substr($array_dades[0]['percent_ocupacio_i'.$cont2.''],0,4).'%';
			 }
			//echo "ieeeeee".number_format($array_dades[0]['ocupats_i'.$cont2.''], 0, '.', '.');
			 
			 
			 echo '</td></tr>';
			
			 echo '
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% Empleo industria</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			
			 if (number_format($array_dades[0]['ocupats_i'.$cont2], 0, '.', '.')==0) {
				echo "0,0%";
			}elseif (!contiene($array_dades[0]['percent_ocupacio_2_i'.$cont2.''],',')) {
				 
					echo $array_dades[0]['percent_ocupacio_2_i'.$cont2.''].',0%';
				 
			 }elseif ($array_dades[0]['percent_ocupacio_2_i'.$cont2.''] == "0,0" 
					  && number_format($array_dades[0]['ocupats_i'.$cont2.''], 0, '.', '.')<>0){
						 echo '< 0,1%';
			 }else{
					echo $array_dades[0]['percent_ocupacio_2_i'.$cont2.''].'%';
			 }
			
			 
			 echo '</td></tr>';
			 
			 echo '<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:#fff solid 1px;">Ocupados</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:#fff solid 1px;">'.number_format($array_dades[0]['ocupats_i'.$cont2.''], 0, '.', '.') .'</td></tr>';
		
			 //if($id==72 || $id==71 || $id==70 || $id==69 || $id==68){
				 echo '<tr id="a_container_treball_'.$y2.'">
			 			<td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-top:1px solid #444;">
							Distribución por ramas de actividad
						</td>
						<td style=" background:#fff; color:#444; padding:10px; text-align:right; border-top:1px solid #444;">
				 			<a class="enllas_taronja" href="#" onclick="alterna_visibilitat(\'container_treball_'.$y2.'\',\'divt_'.$y2.'\');return false;">
								<div id ="divt_'.$y2.'">[+]</div>
							</a>
				 		</td>
					</tr>';
				 echo '<tr><td colspan="2" style="border-bottom:1px solid #444;"><div id="container_treball_'.$y2.'" class="pbox" style="min-width: 280px; height: 170px; max-width: 600px; width: 400px; margin: 0 auto;"></div></td></tr>';
				 //Gràfic línees
				 echo '<tr id="a_container_linea_treball_'.$y2.'">
			 			<td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:#fff solid 1px;">
							Evolución temporal
						</td>
						<td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:#fff solid 1px;">
				 			<a class="enllas_taronja" href="#" onclick="alterna_visibilitat(\'container_linea_treball_'.$y2.'\',\'divlt_'.$y2.'\',\'textlt_'.$y2.'\');return false;">
								<div id ="divlt_'.$y2.'">[+]</div>
							</a>
				 		</td>
					</tr>';
					echo '<tr class="pbox" id="textlt_'.$y2.'"><td colspan="2">
							<span style="color:#ffa101; font-size:13px; position:absolute; font-style:italic; margin-top:-10px; margin-bottom:10px; padding-left:10px;">% var. anual</span>
					</td></tr>';
				  echo '<tr><td colspan="2"><div id="container_linea_treball_'.$y2.'" class="pbox" style="min-width: 280px; height: 200px; max-width: 600px; width: 400px; margin-top:15px;"></div></td></tr>';
			 //}
			 
			 echo '<tr><td colspan="2" class="subtitol_taula">Tejido empresarial</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% Empresas '; if($id==72){echo "regional";}else if($id==71 || $id==70 || $id==69 || $id==68){echo "insular";}else{echo "municipal";} echo '</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (number_format(round(str_replace(',','.',$array_dades[0]['empreses_i'.$cont2]),0), 0, '.', '.')==0) {
				echo "0,0%";
			}elseif (!contiene($array_dades[0]['percent_empreses_i'.$cont2.''],',')) {
				 
					echo $array_dades[0]['percent_empreses_i'.$cont2.''].',0%';
				 
			 }elseif ($array_dades[0]['percent_empreses_i'.$cont2.''] == "0,0" 
					  && number_format(round(str_replace(',','.',$array_dades[0]['empreses_i'.$cont2]),0), 0, '.', '.')<>0){
						 echo '< 0,1%';
			 }else{
					echo substr($array_dades[0]['percent_empreses_i'.$cont2.''],0,4).'%';
			 }
			 
			 
			 echo '</td></tr>';
			 
			 echo '<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">% Empresas industria</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (number_format(round(str_replace(',','.',$array_dades[0]['empreses_i'.$cont2]),0), 0, '.', '.')==0) {
				echo "0,0%";
			}elseif (!contiene($array_dades[0]['percent_empreses_2_i'.$cont2.''],',')) {
				 
					echo $array_dades[0]['percent_empreses_2_i'.$cont2.''].',0%';
				 
		     }elseif ($array_dades[0]['percent_empreses_2_i'.$cont2.''] == "0,0" 
					  && number_format(round(str_replace(',','.',$array_dades[0]['empreses_i'.$cont2]),0), 0, '.', '.')<>0){
						 echo '< 0,1%';
			 }else{
				 	//if (substr($array_dades[0]['percent_empreses_2_i'.$cont2.''],0,4)=="100,"){
//						echo substr($array_dades[0]['percent_empreses_2_i'.$cont2.''],0,4).'0%';
//					}else{
						echo $array_dades[0]['percent_empreses_2_i'.$cont2.''].'%';
			 		//}
			 }
			 
			 
			 echo '</td></tr>';
			 
			 echo '<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:#fff solid 1px;">Empresas</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:#fff solid 1px;">'.number_format(round(str_replace(',','.',$array_dades[0]['empreses_i'.$cont2]),0), 0, '.', '.') .'</td></tr>';
		
			//if($id==72 || $id==71 || $id==70 || $id==69 || $id==68){
				//gràfic formatge
				echo '<tr id="a_container_teixit_'.$y2.'">
			 			<td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-top:1px solid #444;">
							Distribución por ramas de actividad
						</td>
						<td style=" background:#fff; color:#444; padding:10px; text-align:right; border-top:1px solid #444;">
				 			<a class="enllas_taronja" href="#" onclick="alterna_visibilitat(\'container_teixit_'.$y2.'\',\'divte_'.$y2.'\');return false;">
								<div id ="divte_'.$y2.'">[+]</div>
							</a>
				 		</td>
					</tr>';
		
				//Hem de comprovar que no tengui evolució temporal
				$query_temp  = "select var_emp_2018_i".$cont2." as emp_2018, var_emp_2019_i".$cont2." as emp_2019, var_emp_2020_i".$cont2." as emp_2020, var_emp_2021_i".$cont2." as emp_2021, var_emp_2022_i".$cont2." as emp_2022 from taula_taxes_2024 WHERE id = " . $id;
				$linea_temporal = mysqli_fetch_array(mysqli_query($mysqli,$query_temp));
				if (number_format(str_replace(',','.',$array_dades[0]['empreses_i'.$cont2]), 0, '.', '.')!=0 || 
					(number_format(str_replace(',','.',$array_dades[0]['empreses_i'.$cont2]), 0, '.', '.')==0 
						&& ($linea_temporal["emp_2018"]!=0 || $linea_temporal["emp_2019"]!=0 || $linea_temporal["emp_2020"]!=0 || $linea_temporal["emp_2021"]!=0)))
					 echo '<tr><td colspan="2" style="border-bottom:1px solid #444;"><div id="container_teixit_'.$y2.'" class="pbox" style="min-width: 280px; height: 170px; max-width: 600px; width: 400px; margin: 0 auto;"></div></td></tr>';
		
				 //Gràfic línees
				 echo '<tr id="a_container_linea_teixit_'.$y2.'">
			 			<td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:#fff solid 1px;">
							Evolución temporal
						</td>
						<td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:#fff solid 1px;">
				 			<a class="enllas_taronja" href="#" onclick="alterna_visibilitat(\'container_linea_teixit_'.$y2.'\',\'divlte_'.$y2.'\',\'textlte_'.$y2.'\');return false;">
								<div id ="divlte_'.$y2.'">[+]</div>
							</a>
				 		</td>
					</tr>';
					echo '<tr class="pbox" id="textlte_'.$y2.'"><td colspan="2">
							<span style="color:#ffa101; font-size:13px; position:absolute; font-style:italic; margin-top:-10px; margin-bottom:10px; padding-left:10px;">% var. anual</span>
					</td></tr>';
				  echo '<tr><td colspan="2"><div id="container_linea_teixit_'.$y2.'" class="pbox" style="min-width: 280px; height: 200px; max-width: 600px; width: 400px; margin-top:15px;"></div></td></tr>';
			 //}
			 
			 
			 if($id==72){
			 echo '<tr><td colspan="2" class="subtitol_taula">Orientaci&oacute;n exterior</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:1px solid #444; ">Demanda externa</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:1px solid #444;">';
			 
			 if (!contiene($array_dades[0]['demanda_externa_i'.$cont2.''],',')) {
				 
					echo $array_dades[0]['demanda_externa_i'.$cont2.''].',0%';
				 
				 }else{
					echo substr($array_dades[0]['demanda_externa_i'.$cont2.''],0,4).'%';
			 }
			 
			 
			 echo '</td></tr>';
			 }/*elseif( $id==71 || $id==70 || $id==69 || $id==68){
			 echo '<tr><td colspan="2" class="subtitol_taula">Orientaci&oacute;n exterior</td></tr>
			 <tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left;">Demanda externa</td><td style=" background:#fff; color:#444; padding:10px; text-align:right;">';
			 
			 if (!contiene($array_dades[0]['demanda_externa_i'.$cont2.''],',')) {
				 
					echo $array_dades[0]['demanda_externa_i'.$cont2.''].',0%';
				 
				 }else{
					echo substr($array_dades[0]['demanda_externa_i'.$cont2.''],0,4).'%';
			 }
			 
			 
			 echo '</td></tr>';
			 }*/
			 if($id==72){
			 echo '<tr><td style=" background:#fff;  color:#ffa101; padding:10px; text-align:left; border-bottom:#fff solid 1px;">% Inversi&oacute;n extranjera</td><td style=" background:#fff; color:#444; padding:10px; text-align:right; border-bottom:#fff solid 1px;">';
			 
			 if (!contiene($array_dades[0]['ied_i'.$cont2.''],',')) {
				 
					echo $array_dades[0]['ied_i'.$cont2.''].',0%';
				 
				 }else{
					echo substr($array_dades[0]['ied_i'.$cont2.''],0,4).'%';
			 }
			 
			 
			 echo '</td></tr>';
			 }
			 
			 /* localizar sobre el archipi&eacute;lago la presencia de este sector?
			 		<p>&bull; <a href="//www.impulsabalears.org/index.php/mapas-interactivos-y-especializacion-islas?sector='.$y2.'" class="enllas_blanc" target="'.($fitxa!="" ? "_blank" : "_parent").'">Por isla</a><br>
					   &bull; <a href="//www.impulsabalears.org/index.php/recursos/i-herramientas/i-especializaci%C3%B3n/mapas-interactivos-i-especializacion?sector='.$y2.'" class="enllas_blanc" target="'.($fitxa!="" ? "_blank" : "_parent").'">Por municipio</a></p>
					</td></tr>';
			 
			 if($id==72 && $y2==24){
			echo '<tr><td colspan="2" style=" background:#444; color: #fff; padding:10px; margin-top:10px"><a href="//www.impulsabalears.org/index.php/recursos/i-herramientas/i-especializaci%C3%B3n/mapas-interregionales?sector='.$y2.'" class="enllas_blanc" target="'.($fitxa!="" ? "_blank" : "_parent").'">&iquest;Deseas situar en el entramado regional europeo el grado de especializaci&oacute;n de Balears en este sector?</a>
					</td></tr>';
			 }*/
			 
			 echo '</table></div>';
			 $cont2++;
			 $cont_2++;
}
; ?>

<!--Fi Subsector Indústria-->


</div>





		<div class="serveis_fora" ><div class="serveis_dins" ><ul>
		<div  onMouseOver="javascript:show_grafic('serveis_info');recarrega_grafics();" onMouseOut="javascript:hide('serveis_info');" class="serveis"><span data-id="div7" class="tooltip1"><div style="width:<?php echo str_replace(',','.',$array_dades[0]['diametre_s']);?>px; height:<?php echo str_replace(',','.',$array_dades[0]['diametre_s']);?>px; border-radius:50%; position:relative; top:-40px; right:50%; left:50%; margin-left:-<?php $number; echo $number = (int) str_replace(',','.',$array_dades[0]['diametre_s']) / 2;?>px; margin-right:-<?php $number; echo $number = (int) str_replace(',','.',$array_dades[0]['diametre_s']) / 2;?>px;"></div></span></div >
    
    <li id="serveis" class="a" style=" background-color:#FFA101;" ></li>
    <li class="a"><span class="tooltip1" data-id="div8"><div class="serveis_1" onMouseOver="javascript:show_grafic('serveis1_info');" onMouseOut="javascript:hide('serveis1_info');"></div></span></li>
    <li class="a"><span class="tooltip1" data-id="div9"><div class="serveis_2" onMouseOver="javascript:show_grafic('serveis2_info');" onMouseOut="javascript:hide('serveis2_info');"></div></span></li>
    <li class="a"><span class="tooltip1" data-id="div10"><div class="serveis_3" onMouseOver="javascript:show_grafic('serveis3_info');" onMouseOut="javascript:hide('serveis3_info');"></div></span></li>
    <li class="a"><span class="tooltip1" data-id="div11"><div class="serveis_4" onMouseOver="javascript:show_grafic('serveis4_info');" onMouseOut="javascript:hide('serveis4_info');"></div></span></li>
    <li class="a"><span class="tooltip1" data-id="div12"><div class="serveis_5" onMouseOver="javascript:show_grafic('serveis5_info');" onMouseOut="javascript:hide('serveis5_info');"></div></span></li>
    <li class="a"><span class="tooltip1" data-id="div13"><div class="serveis_6" onMouseOver="javascript:show_grafic('serveis6_info');" onMouseOut="javascript:hide('serveis6_info');"></div></span></li>
    <li class="a"><span class="tooltip1" data-id="div14"><div class="serveis_7" onMouseOver="javascript:show_grafic('serveis7_info');" onMouseOut="javascript:hide('serveis7_info');"></div></span></li>
    <li class="a"><span class="tooltip1" data-id="div15"><div class="serveis_8" onMouseOver="javascript:show_grafic('serveis8_info');" onMouseOut="javascript:hide('serveis8_info');"></div></span></li>
    <li class="a"><span class="tooltip1" data-id="div16"><div class="serveis_9" onMouseOver="javascript:show_grafic('serveis9_info');" onMouseOut="javascript:hide('serveis9_info');"></div></span></li>
    <li class="a"><span class="tooltip1" data-id="div17"><div class="serveis_10" onMouseOver="javascript:show_grafic('serveis10_info');" onMouseOut="javascript:hide('serveis10_info');"></div></span></li>
	<li class="a"><span class="tooltip1" data-id="div18"><div class="serveis_11" onMouseOver="javascript:show_grafic('serveis11_info');" onMouseOut="javascript:hide('serveis11_info');"></div></span></li>
	<li class="a"><span class="tooltip1" data-id="div19"><div class="serveis_12" onMouseOver="javascript:show_grafic('serveis12_info');" onMouseOut="javascript:hide('serveis12_info');"></div></span></li>
	<li class="a"><span class="tooltip1" data-id="div20"><div class="serveis_13" onMouseOver="javascript:show_grafic('serveis13_info');" onMouseOut="javascript:hide('serveis13_info');"></div></span></li>
	<li class="a"><span class="tooltip1" data-id="div21"><div class="serveis_14" onMouseOver="javascript:show_grafic('serveis14_info');" onMouseOut="javascript:hide('serveis14_info');"></div></span></li>
	<li class="a"><span class="tooltip1" data-id="div22"><div class="serveis_15" onMouseOver="javascript:show_grafic('serveis15_info');" onMouseOut="javascript:hide('serveis15_info');"></div></span></li>
</ul></div></div>
<!--<div class="diagonal"></div>
<div class="diagonal2"></div>-->

<div id="balears" style="position:absolute; top:<?php if ($fitxa==1) echo "380px"; else echo "300px"; ?>; left:300px; display:none;">
    <div class="central" onMouseOver="javascript:show_grafic('total_info');" onMouseOut="javascript:hide('total_info');"></div><span data-id="div_central" class="tooltip1" onMouseOver="javascript:show_grafic('total_info');" onMouseOut="javascript:hide('total_info');"  style="top:-70px; left:0px; color:#444; cursor:pointer; font-size:12px;border-radius:50%;"><div style="width:100px; padding:5px; vertical-align:middle"><?php echo str_replace(',','.',$array_dades[0]['municipi']);?></div></span>

	</div>

<div id="agricultura" class="agricultura_fora">
    <div onMouseOver="javascript:show_grafic('agricultura_info');" onMouseOut="javascript:hide('agricultura_info');" class="agricultura"><span data-id="div4" id="agr_div4" style="border-radius:50%; top:0px; position:relative"><div style=" border-radius:50%; height:<?php echo str_replace(',','.',$array_dades[0]['diametre_a']);?>px;
    width:<?php echo str_replace(',','.',$array_dades[0]['diametre_a']);?>px;"></div></span></div>

</div>


<div onMouseOver="javascript:show_grafic('construccio_info');" onMouseOut="javascript:hide('construccio_info');" id="construccio" class="construccio_fora">
    <div class="construccio"><span data-id="div5" id="const_div5" style="border-radius:50%; top:5px; position:relative; cursor:pointer;"><div style=" border-radius:50%; height:<?php echo str_replace(',','.',$array_dades[0]['diametre_c']);?>px;
    width:<?php echo str_replace(',','.',$array_dades[0]['diametre_c']);?>px;"></div></span></div>

</div>

<div class="industria_fora"><ul>
    <li id="industria" class="b" style="width:<?php echo str_replace(',','.',$array_dades[0]['diametre_i']);?>px; height:<?php echo str_replace(',','.',$array_dades[0]['diametre_i']);?>px; border-radius:50%; background-color:#FFC664; top:40px"><span data-id="div6" class="tooltip1" ><div onMouseOver="javascript:show_grafic('industria_info');" onMouseOut="javascript:hide('industria_info');" style=" width:<?php echo str_replace(',','.',$array_dades[0]['diametre_i']);?>px; height:<?php echo str_replace(',','.',$array_dades[0]['diametre_i']);?>px; border-radius:50%; position:relative; top:-45px"></div></span></li>
    <li class="b"><span class="tooltip1" data-id="div23"><div onMouseOver="javascript:show_grafic('industria1_info');" onMouseOut="javascript:hide('industria1_info');" class="industria_1"></div></span></li>
    <li class="b"><span class="tooltip1" data-id="div24"><div onMouseOver="javascript:show_grafic('industria2_info');" onMouseOut="javascript:hide('industria2_info');" class="industria_2"></div></span></li>
    <li class="b"><span class="tooltip1" data-id="div25"><div onMouseOver="javascript:show_grafic('industria3_info');" onMouseOut="javascript:hide('industria3_info');" class="industria_3"></div></span></li>
    <li class="b"><span class="tooltip1" data-id="div26"><div onMouseOver="javascript:show_grafic('industria4_info');" onMouseOut="javascript:hide('industria4_info');" class="industria_4"></div></span></li>

</ul></div>


<div class="llegenda">
<table style="width:100%; border:1px solid #ccc; padding:10px; padding-left: 35px;">
<tr>
<td><div style=" border-radius: 50%; -webkit-1ox-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box; background:#ffa101; height:20px; width:20px"></div></td><td>Servicios </td>
<td><div style=" border-radius: 50%; -webkit-1ox-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box; background:#ccc; height:20px; width:20px"></div></td><td>Construcci&oacute;n </td>
<td><div style=" border-radius: 50%; -webkit-1ox-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box; background:#FFC664; height:20px; width:20px"></div></td><td>Industria </td>
<td><div style=" border-radius: 50%; -webkit-1ox-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box; background:#444; height:20px; width:20px"></div></td><td>Agricultura </td>
</tr>
</table>


</div>

</div>
</center>


<script type="text/javascript">

   
   
   var type_a = 0.8, //circle type - 1 whole, 0.5 half, 0.25 quarter
    radius_a = '200px', //distance from center
    start_a = 85, //shift start from 0
    $elements_a = $('li.a:not(:first-child)'),
    numberOfElements_a = (type_a === 1) ?  $elements_a.length : $elements_a.length - 1, //adj for even distro of elements when not full circle
    slice_a = 360 * type_a / numberOfElements_a;
	
setTimeout(function() {
$elements_a.each(function(i) {
    var $self_a = $(this),
        rotate_a = slice_a * i + start_a,
        rotateReverse_a = rotate_a * -1;
    
    $self_a.css({
        'transform': 'rotate(' + rotate_a + 'deg) translate(' + radius_a + ') rotate(' + rotateReverse_a + 'deg)'
    });
});
}, 2000);

   var type_b = 0.35, //circle type - 1 whole, 0.5 half, 0.25 quarter
    radius_b = '75px', //distance from center
    start_b = -50, //shift start from 0
    $elements_b = $('li.b:not(:first-child)'),
    numberOfElements_b = (type_b === 1) ?  $elements_b.length : $elements_b.length - 1, //adj for even distro of elements when not full circle
    slice_b = 360 * type_b / numberOfElements_b;

setTimeout(function() {
$elements_b.each(function(i) {
    var $self_b = $(this),
        rotate_b = slice_b * i + start_b,
        rotateReverse_b = rotate_b * -1;
    
    $self_b.css({
        'transform': 'rotate(' + rotate_b + 'deg) translate(' + radius_b + ') rotate(' + rotateReverse_b + 'deg)'
    });
});
}, 2000);





</script>


</body>
</html>