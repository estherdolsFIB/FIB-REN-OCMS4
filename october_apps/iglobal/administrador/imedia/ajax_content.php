<?php
$page = $_GET['p'];
$mitja = $_GET['mitja'];
$any = $_GET['any'];
$topic = $_GET['topic'];
$start = ($page-1)*10;

require_once('config.php');
$mysqli->query("SET NAMES utf8");	

  $subquery_topic = "select group_concat(topic.value) as topics, topic.item_id from impulsa_fields_values topic where topic.field_id=4 and topic.value <>'' group by topic.item_id";
  if ($topic!=-1)
	   $subquery_topic = "select topic.value as topics, topic.item_id from impulsa_fields_values topic where topic.field_id=4 and topic.value <> '' and topic.value = ".$topic . " group by topic.item_id";

   $query = "select articles.id,articles.title,articles.alias,articles.introtext, ADDDATE(data.value, INTERVAL 1 DAY) as publish_up, mitja.value,topics.topics 
	   		from impulsa_content articles 
   			left join impulsa_fields_values as mitja
   				on mitja.item_id = articles.Id
                and mitja.field_id = 1
            left join impulsa_fields_values as data
   				on data.item_id = articles.Id
                and data.field_id = 3
			left join (".$subquery_topic.") topics
				on topics.item_id = articles.Id
   			where articles.catID = 123 and articles.state = 1";
   if ($mitja!="" && $mitja!=-1)
   		$query .= " and mitja.value = '" . $mitja . "'";
   if ($any !="0")
   		$query .= " and year(data.value)=".$any;
	if ($topic != -1)
		$query .=" and topics.topics =".$topic;

$query .= " order by data.value desc limit " . $start . ", 10";

$sql = $mysqli -> query($query);

$num_rows = mysqli_num_rows($sql);
$arr = array();
    
if($num_rows > 0){
	while($articleItem = mysqli_fetch_assoc($sql)){
		 $introtext = strip_tags(get_string_between($articleItem["introtext"], '<p id="text">', '</p>'));
		 if ($articleItem["value"]=="0") $mitja_comunicacio = "El Económico · Última Hora";
		 else if ($articleItem["value"]=="1") $mitja_comunicacio = "Ara Balears";
		 else if ($articleItem["value"]=="2") $mitja_comunicacio = "Diario de Mallorca";
		 else if ($articleItem["value"]=="3") $mitja_comunicacio = "Economía de Mallorca";
		 else if ($articleItem["value"]=="4") $mitja_comunicacio = "Mallorca Diario";
		 else if ($articleItem["value"]=="5") $mitja_comunicacio = "Ibeconomia";
		 else if ($articleItem["value"]=="6") $mitja_comunicacio = "Canal 4 Diario";
		 else if ($articleItem["value"]=="7") $mitja_comunicacio = "El Mundo";
		 else if ($articleItem["value"]=="8") $mitja_comunicacio = "El Temps";
		 else if ($articleItem["value"]=="9") $mitja_comunicacio = "Hosteltur";
		 else if ($articleItem["value"]=="10") $mitja_comunicacio = "Europa Press";
		 else if ($articleItem["value"]=="11") $mitja_comunicacio = "Menorca.info";
		 else if ($articleItem["value"]=="12") $mitja_comunicacio = "Periódico Ibiza";
		 else if ($articleItem["value"]=="13") $mitja_comunicacio = "20 minutos";
		 else if ($articleItem["value"]=="14") $mitja_comunicacio = "EcoDiario.es";
		 else if ($articleItem["value"]=="15") $mitja_comunicacio = "Finanzas";
		 else if ($articleItem["value"]=="16") $mitja_comunicacio = "ABC";
		 else if ($articleItem["value"]=="17") $mitja_comunicacio = "Ara.cat";
		 else if ($articleItem["value"]=="18") $mitja_comunicacio = "Hospitality & Health";

		 $dayofweek = date('w', strtotime($articleItem["publish_up"]));
		 $day = date('d', strtotime($articleItem["publish_up"]));
		 $month = date('m', strtotime($articleItem["publish_up"]));
		 $year = date('y', strtotime($articleItem["publish_up"]));
		 //$result    = date('Y-m-d', strtotime(($day - $dayofweek).' day', strtotime($date)));
		 $dia="Lunes";
		 switch ($dayofweek){
		 case 1: $dia = "Lunes";break;
		 case 2: $dia = "Martes";break;
		 case 3: $dia = "Miércoles";break;
		 case 4: $dia = "Jueves";break;
		 case 5: $dia = "Viernes";break;
		 case 6: $dia = "Sábado";break;
		 case 7: $dia = "Domingo";break;
		 case 0: $dia = "Domingo";break;
		 };
		 switch ($month) {
		 case 1: $mes = "Enero";break;
		 case 2: $mes = "Febrero";break;
		 case 3: $mes = "Marzo";break;
		 case 4: $mes = "Abril";break;
		 case 5: $mes = "Mayo";break;
		 case 6: $mes = "Junio";break;
		 case 7: $mes = "Julio";break;
		 case 8: $mes = "Agosto";break;
		 case 9: $mes = "Septiembre";break;
		 case 10: $mes = "Octubre";break;
		 case 11: $mes = "Noviembre";break;
		 case 12: $mes = "Diciembre";break;
		 }
		
		 $topics = array();
		 $str_topics = "";
		 $desc_topic = "";
		 $topics_bbdd = $articleItem['topics'];
		 if ($topic !='-1') {
			 $query_topics = $mysqli -> query("select group_concat(topic.value) as topics, topic.item_id from impulsa_fields_values topic where topic.field_id=4 and topic.value <>'' and topic.item_id = ".$articleItem["id"]." group by topic.item_id");
			 $result_topics = mysqli_fetch_assoc($query_topics);
			 $topics_bbdd = $result_topics["topics"];
		 }
		 if ($topics_bbdd!='' && $topics_bbdd!=null) {
			$topics = explode(",",$topics_bbdd);
			 for ($j=0;$j<count($topics);$j++) {
				 switch ($topics[$j]){
					 case 0: $desc_topic = "Posicionamiento competitivo y factores críticos"; break;
					 case 1: $desc_topic = "Estructura productiva y clusterización"; break;
					 case 2: $desc_topic = "Dinámica empresarial"; break;
					 case 3: $desc_topic = "Capacidad exportadora"; break;
					 case 4: $desc_topic = "Activación de palancas estratégicas"; break;
					 case 5: $desc_topic = "i|ICG"; break;
					 case 6: $desc_topic = "i|global"; break;
					 case 7: $desc_topic = "i|especialización"; break;
					 case 8: $desc_topic = "i|clúster"; break;
					 case 9: $desc_topic = "i|exporta"; break;
					 case 10: $desc_topic = "i|empresa"; break;
					 case 11: $desc_topic = "i|rating"; break;
					 case 12: $desc_topic = "i|talento"; break;
					 case 13: $desc_topic = "Patronato"; break;
					 case 14: $desc_topic = "Unidad de inteligencia económica"; break;
					 case 15: $desc_topic = "Unidad de estrategia"; break;
					 case 16: $desc_topic = "Ágora-Impulsa"; break;
					 case 17: $desc_topic = "i|meeting"; break;
					 case 18: $desc_topic = "i|conferencia"; break;
				 };
				if ($j==(count($topics)-1))
					$str_topics .= $desc_topic;
				 else
					$str_topics .= $desc_topic . ", "; 
			 }
			 $str_topics = '<span style="color:#777; font-size:15px;">[' . $str_topics . ']</span><br/>';
		 }
		$query_url = $mysqli -> query("select value as value_url from impulsa_fields_values where field_id = 2 and item_id=".$articleItem["id"]);
        $url = mysqli_fetch_assoc($query_url);
		$arr[] = array( 
				"url" => $url['value_url'],
				"id" => $articleItem['id'],
				"introtext" => substr($introtext, 0, strpos($introtext, ' ', 200)),
				"alias" => $articleItem["alias"],
				"title" => $articleItem["title"],
				"mitja_comunicacio" => $mitja_comunicacio,
				"dia" => $dia,
				"day" => $day,
				"mes" => $mes,
				"year" => $year,
				"topics" => $str_topics
		);
	}	
	echo ''. json_encode($arr) .'';
}
	
?>
