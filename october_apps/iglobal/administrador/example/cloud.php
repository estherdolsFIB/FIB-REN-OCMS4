<?php

//PARAULES EXCLOSES ES
//a abajo acaso ahi ahora al alli alrededor antes aprisa aqui arriba asi aunque ayer bastante bien casi cerca cierto como con cuando de del dentro deprisa desde despacio despues e el en entonces es fin fuera hoy la largo lejos lo luego mal manana mas menos mucho muy ni no nunca o para per pero poco por porque pronto pues puesto que quizas se si siempre sino sola solo solos tal tambien tampoco tan tanto tarde u un una unas uno unos vez y los las

//PARAULES EXCLOSES CA
//a abans ahi ahir aixi al alla alli als amb aquest aquesta aquests aqui ara aviat avui baix be cada cal cap cas cert com d d'intelligencia d'un d'una dalt de del dels des despres doncs el els en entre es fi forca fos gairebe ha i ja l l'dintre la les llarg llavors lluny mai mal mateix mati menys mes molt ni no nomes o per pero perque poc pot potser pressa prop punt qual quals quan que se sempre si sino sobre sola sols son tal tambe tampoc tan tant tard temps tot traves un una unes uns vegada vista voltant

function getInbetweenStrings($start, $end, $str){
    $matches = array();
    $regex = "/$start([a-zA-Z0-9_]*)$end/";
    preg_match_all($regex, $str, $matches);
    return $matches[1];
}

$lorem = '<div id="htmltagcloud"> <span id="0" class="wrd tagcloud4"><a href="#tagcloud">bienes</a></span> <span id="1" class="wrd tagcloud2"><a href="#tagcloud">cadenas</a></span> <span id="2" class="wrd tagcloud1"><a href="#tagcloud">competitividad</a></span> <span id="3" class="wrd tagcloud0"><a href="#tagcloud">conocimiento</a></span> <span id="4" class="wrd tagcloud1"><a href="#tagcloud">cooperacion</a></span> <span id="5" class="wrd tagcloud1"><a href="#tagcloud">creacion</a></span> <span id="6" class="wrd tagcloud1"><a href="#tagcloud">empresarial</a></span> <span id="7" class="wrd tagcloud3"><a href="#tagcloud">empresas</a></span> <span id="8" class="wrd tagcloud3"><a href="#tagcloud">exterior</a></span> <span id="9" class="wrd tagcloud1"><a href="#tagcloud">globales</a></span> <span id="10" class="wrd tagcloud1"><a href="#tagcloud">iniciativa</a></span> <span id="11" class="wrd tagcloud10"><a href="#tagcloud">internacionalizacion</a></span> <span id="12" class="wrd tagcloud0"><a href="#tagcloud">interseccion</a></span> <span id="13" class="wrd tagcloud1"><a href="#tagcloud">materia</a></span> <span id="14" class="wrd tagcloud3"><a href="#tagcloud">mercados</a></span> <span id="15" class="wrd tagcloud0"><a href="#tagcloud">nuevas</a></span> <span id="16" class="wrd tagcloud0"><a href="#tagcloud">nuevos</a></span> <span id="17" class="wrd tagcloud0"><a href="#tagcloud">paises</a></span> <span id="18" class="wrd tagcloud3"><a href="#tagcloud">servicios</a></span> <span id="19" class="wrd tagcloud7"><a href="#tagcloud">valor</a></span> </div>';


$text = strip_tags($lorem);
$part_array_paraules = explode(' ',$text);
$array_paraules_1 = array();
$array_paraules = array();
$array_subst = array();

for($i=1;$i<=count($part_array_paraules);$i++){
	$array_paraules_1[$i] = $part_array_paraules[$i];
	if($i<(count($part_array_paraules)-1)){
	$array_paraules[$i] = '#tagcloud">'.$part_array_paraules[$i];
	$array_subst[$i] = 'http://www.impulsabalears.org/index.php/component/search/?searchword='.$part_array_paraules[$i].'">'.$part_array_paraules[$i];
	}

}
echo htmlentities(str_replace($array_paraules,$array_subst,$lorem));

/*$url = 'https://somedomain.com/somesite/';
$content = file_get_contents($url);
$first_step = explode( '<div id="thediv">' , $content );
$second_step = explode("</div>" , $first_step[1] );

echo $second_step[0];*/

?>