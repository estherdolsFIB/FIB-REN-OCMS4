
function goToByScroll(id){
	$('html,body').animate({scrollTop: $("#"+id).offset().top},'slow');
}

function sendHeight(tab){
  var height = $('#'+tab).height()+10;
  //window.parent.postMessage({"height": height}, "*");
  parent.frame_prensa.height=height + 300;
}

var loadcontent = function loadcontent(p, num_total, mitja, any, topic){
	
	$("#carrega_mes").remove();
	var num = ((p - 1) * 10) + 1;
	var pag = p + 1;
	var num_ini = num;
	
	$.ajax({
		type: "POST",
		url : 'ajax_content_ca.php?p='+p+'&mitja='+mitja+'&any='+any+'&topic='+topic,
		async: true,
		success : function (datos){
			//var dataJson = eval(datos);
			var dataJson = $.parseJSON(datos);
			for(var i = 0; i < dataJson.length; i++){
				$("#articles").append('<div class="inner-mix" style="border-bottom: 1px dashed #ccc;" id="div_' + num +'">' +
					'<h3><a href="javascript:parent.location=\'http://www.impulsabalears.org/index.php/ca/premsa/i-media/123-imedia/prensa/artículos/'+dataJson[i].id+'-'+dataJson[i].alias+'?idioma=CA&mitja='+mitja+'&any='+any+'&topic='+topic+'\'">'+dataJson[i].title+'</a></h3>'+
    				'<p class="mix-introtext">'+dataJson[i].introtext+'...</p>' +
       				'<a style="font-size:15px;" href="'+dataJson[i].url+'" target="_blank" rel="noopener noreferrer">&copy '+dataJson[i].mitja_comunicacio+'</a>'+
					'<span style="float:right; color:#ffa101; font-size:13px; color:#777; text-transform: uppercase;">'+dataJson[i].dia+', '+dataJson[i].day+' '+dataJson[i].mes+' 20'+dataJson[i].year+'</span><br/>'+dataJson[i].topics+'<br/><br/></div>');	
				num++;
			}
			
			if(num < num_total && !$.isEmptyObject(dataJson)){
				
				/*$("#div_mes").append('<div id="div_mes" style="text-align:center;">' +
					'<a href="#" id="carrega_mes" class="btn" onclick="loadcontent('+ pag +','+ num_total +',' + mitja + ',' + any + ')">Cargar más ...</a>' +
           			'</li>');*/
				$("#div_mes").append('<div id="div_mes" style="text-align:center;">' +
									'<img src="/images/newsletter/fons_mes.gif" id="carrega_mes" onclick="loadcontent('+ pag +','+ num_total +',' + mitja + ',' + any + ','+ topic + ')"/>' +
									'</div>');
					
			}
			sendHeight("tab0");
			goToByScroll("div_"+num_ini);
		}
	});
	
	return false;	
}
