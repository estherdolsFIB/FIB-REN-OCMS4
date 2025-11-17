<script type="text/javascript">
// JavaScript Document
function cuantasVecesAparece(cadena, caracter){
  var indices = [];
  for(var i = 0; i < cadena.length; i++) {
    if (cadena[i].toLowerCase() === caracter) indices.push(i);
  }
	return indices.length;
}
	
/***** TAULA HOTELS MI COMPAÑÍA *****/	
function save_denominacio() {
	var denominacio = $("#nom_compania").val();
	var taula = $('#taula_establiments');
	console.log(taula);
	var postdata = "tipus=nom&id=0&nom="+denominacio;
	$.ajax({

		type: "POST",
		url: "ajax_taules_usu.php",
		data: postdata,
		success: function(result) {
			alert(result);
			if (result!="ko")  document.location.href='icirchot_form_usu_<?php  echo $idioma; ?>.php?usu_joomla=<?php echo $usu_joomla . ($es_patrono==1 ? ' &es_patrono=1' : "") ?>';
			//else document.getElementById("resultats").innerHTML=result;
			//else document.location="ifinances_resultats.php?id_form="+result;
			else {
					 alert(result);
			}
		}	
	});
}

function edit_taula(id) {
	var nom_est = $("#estnom_"+id).val();
	var hab_est = $("#esthab_"+id).val();
	var per_est = $("#estper_"+id).val();
	var postdata = "tipus=edit&id="+id+"&nom="+nom_est+"&hab="+hab_est+"&per="+per_est;
	$.ajax({

		type: "POST",
		url: "ajax_taules_usu.php",
		data: postdata,
		success: function(result) {
			if (result!="ko")  document.location.href='icirchot_form_usu_<?php  echo $idioma; ?>.php?usu_joomla=<?php echo $usu_joomla.($es_patrono==1 ? ' &es_patrono=1' : ""); ?>';
			//else document.getElementById("resultats").innerHTML=result;
			//else document.location="ifinances_resultats.php?id_form="+result;
			else {
					 alert(result);
			}
		}	
	});
}

function delete_taula(id) {
	var postdata = "tipus=delete&id="+id;
	if (confirm("¿Está seguro que quiere eliminar este establecimiento de su portfolio?")) {
		$.ajax({

			type: "POST",
			url: "ajax_taules_usu.php",
			data: postdata,
			success: function(result) {
				if (result!="ko")  document.location.href='icirchot_form_usu_<?php  echo $idioma; ?>.php?usu_joomla=<?php echo $usu_joomla .($es_patrono==1 ? ' &es_patrono=1' : ""); ?>';
				//else document.getElementById("resultats").innerHTML=result;
				//else document.location="ifinances_resultats.php?id_form="+result;
				else {
						 alert(result);
				}
			}	
		});
	}
}

function add_taula() {
	var nom_est = $("#add_estnom").val();
	var hab_est = $("#add_esthab").val();
	var per_est = $("#add_estper").val();
	var postdata = "tipus=add&id=0&nom="+nom_est+"&hab="+hab_est+"&per="+per_est;
	$.ajax({

		type: "POST",
		url: "ajax_taules_usu.php",
		data: postdata,
		success: function(result) {
			if (result!="ko")  document.location.href='icirchot_form_usu_<?php  echo $idioma; ?>.php?usu_joomla=<?php echo $usu_joomla.($es_patrono==1 ? ' &es_patrono=1' : ""); ?>';
			//else document.getElementById("resultats").innerHTML=result;
			//else document.location="ifinances_resultats.php?id_form="+result;
			else {
					 alert(result);
			}
		}	
	});
}


function fer_calculs(template) {
		$.ajax({

			type: "GET",
			url: "calculs_ind_usu.php",
			data: "id_form=<?php echo $id_form; ?>",
			success: function(result) {
				if (result=="ok") {
					$.ajax({
						type: "GET",
						url: "calculs_ind_template.php",
						data: "id_form="+template,
						success: function(result) {
							if (result.includes("ok")){
								<?php if ($idioma=='es') { ?>
									document.location.href='icirchot_resultats_es.php?usu_joomla=<?php echo $usu_joomla; ?>';
								<?php }else { ?>
									document.location.href='icirchot_resultats_ca.php?usu_joomla=<?php echo $usu_joomla; ?>';
								<?php } ?>
							}else alert(result);
						}
					});
				}else {
						 alert(result);
				}
			}	
		});
}

function tanca_questionari() {
		var plantilla = $("#titol_plantilla").val();
		$.ajax({
			type: "POST",
			url: "ajax_taules_usu.php",
			data: "tipus=tancar_form&id_form=<?php echo $id_form; ?>&plantilla="+plantilla,
			success: function(result) {
				if (result.includes("ok")) {
					let template = result.split("///")[1];
					fer_calculs(template);
				}else {
						 alert(result);
				}
			}	
		});
}


function ajax_elimina_plantilla(id_plantilla){
	$.ajax({
			type: "POST",
			url: "ajax_taules_usu.php",
			data: "tipus=eliminar_template&template_id="+id_plantilla,
			success: function(result) {
				if (result.includes("ok")) document.location.href="icirchot_form_usu_es.php?usu_joomla=<?php echo $usu_joomla. ($terms==1 ? '&terms=ok' : '').($es_patrono==1 ? ' &es_patrono=1' : ""); ?>";
				//else document.getElementById("resultats").innerHTML=result;
				//else document.location="ifinances_resultats.php?id_form="+result;
				else {
						 alert(result);
				}
			}	
		});
}

// BB1
$("#bb1_p1_1").focusin(function() {
	if($("#bb1_p1_1").val().length > 0){
		$("#bb1_p1_1").val(parseFloat($("#bb1_p1_1").val().split('.').join('').replace(',','.')));
	}
});

$("#bb1_p1_1").focusout(function() {
	if($("#bb1_p1_1").val().length > 0){
		var num = parseFloat($("#bb1_p1_1").val().replace(',','.'));
		var new_num = $("#bb1_p1_1").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
	}
});


$("#bb1_p1_2").focusin(function() {
	if($("#bb1_p1_2").val().length > 0){
		$("#bb1_p1_2").val(parseFloat($("#bb1_p1_2").val().split('.').join('').replace(',','.')));
	}
});

$("#bb1_p1_2").focusout(function() {
	if($("#bb1_p1_2").val().length > 0){
		var num = parseFloat($("#bb1_p1_2").val().replace(',','.'));
		var new_num = $("#bb1_p1_2").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
	}
});


$("#bb1_p1_3").focusin(function() {
	if($("#bb1_p1_3").val().length > 0){
		$("#bb1_p1_3").val(parseFloat($("#bb1_p1_3").val().split('.').join('').replace(',','.')));
	}
});

$("#bb1_p1_3").focusout(function() {
	if($("#bb1_p1_3").val().length > 0){
		var num = parseFloat($("#bb1_p1_3").val().replace(',','.'));
		var new_num = $("#bb1_p1_3").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
	}
});

$("#bb1_p2_1").focusin(function() {
	if($("#bb1_p2_1").val().length > 0){
		$("#bb1_p2_1").val(parseFloat($("#bb1_p2_1").val().split('.').join('').replace(',','.')));
	}
});

$("#bb1_p2_1").focusout(function() {
	if($("#bb1_p2_1").val().length > 0){
		var num = parseFloat($("#bb1_p2_1").val().replace(',','.'));
		var new_num = $("#bb1_p2_1").val(punts_milers(num.toFixed(1).toString().replace('.',',')));
	}
});


$("#bb1_p2_2").focusin(function() {
	if($("#bb1_p2_2").val().length > 0){
		$("#bb1_p2_2").val(parseFloat($("#bb1_p2_2").val().split('.').join('').replace(',','.')));
	}
});

$("#bb1_p2_2").focusout(function() {
	if($("#bb1_p2_2").val().length > 0){
		var num = parseFloat($("#bb1_p2_2").val().replace(',','.'));
		var new_num = $("#bb1_p2_2").val(punts_milers(num.toFixed(1).toString().replace('.',',')));
	}
});


$("#bb1_p2_3").focusin(function() {
	if($("#bb1_p2_3").val().length > 0){
		$("#bb1_p2_3").val(parseFloat($("#bb1_p2_3").val().split('.').join('').replace(',','.')));
	}
});

$("#bb1_p2_3").focusout(function() {
	if($("#bb1_p2_3").val().length > 0){
		var num = parseFloat($("#bb1_p2_3").val().replace(',','.'));
		var new_num = $("#bb1_p2_3").val(punts_milers(num.toFixed(1).toString().replace('.',',')));
	}
});

$("#bb1_p5_1").focusin(function() {
	if($("#bb1_p5_1").val().length > 0){
		$("#bb1_p5_1").val(parseFloat($("#bb1_p5_1").val().split('.').join('').replace(',','.')));
	}
});

$("#bb1_p5_1").focusout(function() {
	if($("#bb1_p5_1").val().length > 0){
		var num = parseFloat($("#bb1_p5_1").val().replace(',','.'));
		var new_num = $("#bb1_p5_1").val(punts_milers(num.toFixed(1).toString().replace('.',',')));
	}
});

$("#bb1_p7_1").focusin(function() {
	if($("#bb1_p7_1").val().length > 0){
		$("#bb1_p7_1").val(parseFloat($("#bb1_p7_1").val().split('.').join('').replace(',','.')));
	}
});

$("#bb1_p7_1").focusout(function() {
	if($("#bb1_p7_1").val().length > 0){
		var num = parseFloat($("#bb1_p7_1").val().replace(',','.'));
		var new_num = $("#bb1_p7_1").val(punts_milers(num.toFixed(1).toString().replace('.',',')));
	}
});

$("#bb1_p9_1").focusin(function() {
	if($("#bb1_p9_1").val().length > 0){
		$("#bb1_p9_1").val(parseFloat($("#bb1_p9_1").val().split('.').join('').replace(',','.')));
	}
});

$("#bb1_p9_1").focusout(function() {
	if($("#bb1_p9_1").val().length > 0){
		var num = parseFloat($("#bb1_p9_1").val().replace(',','.'));
		var new_num = $("#bb1_p9_1").val(punts_milers(num.toFixed(1).toString().replace('.',',')));
	}
});

$("#bb2_p2_1").focusin(function() {
	if($("#bb2_p2_1").val().length > 0){
		$("#bb2_p2_1").val(parseFloat($("#bb2_p2_1").val().split('.').join('').replace(',','.')));
	}
});

$("#bb2_p2_1").focusout(function() {
	if($("#bb2_p2_1").val().length > 0){
		var num = parseFloat($("#bb2_p2_1").val().replace(',','.'));
		var new_num = $("#bb2_p2_1").val(punts_milers(num.toFixed(1).toString().replace('.',',')));
	}
});

$("#bb2_p4_1").focusout(function() {
	if($("#bb2_p4_1").val().length > 0){
		var num = parseFloat($("#bb2_p4_1").val().replace(',','.'));
		var new_num = $("#bb2_p4_1").val(punts_milers(num.toFixed(1).toString().replace('.',',')));
	}
});

$("#bb2_p5_1").focusout(function() {
	if($("#bb2_p5_1").val().length > 0){
		var num = parseFloat($("#bb2_p5_1").val().replace(',','.'));
		var new_num = $("#bb2_p5_1").val(punts_milers(num.toFixed(1).toString().replace('.',',')));
	}
});

$("#bb2_p5_2").focusout(function() {
	if($("#bb2_p5_2").val().length > 0){
		var num = parseFloat($("#bb2_p5_2").val().replace(',','.'));
		var new_num = $("#bb2_p5_2").val(punts_milers(num.toFixed(1).toString().replace('.',',')));
	}
});

$("#bb2_p5_3").focusout(function() {
	if($("#bb2_p5_3").val().length > 0){
		var num = parseFloat($("#bb2_p5_3").val().replace(',','.'));
		var new_num = $("#bb2_p5_3").val(punts_milers(num.toFixed(1).toString().replace('.',',')));
	}
});

$("#bb2_p5_4").focusout(function() {
	if($("#bb2_p5_4").val().length > 0){
		var num = parseFloat($("#bb2_p5_4").val().replace(',','.'));
		var new_num = $("#bb2_p5_4").val(punts_milers(num.toFixed(1).toString().replace('.',',')));
	}
});

$("#bb2_p8_1").focusout(function() {
	if($("#bb2_p8_1").val().length > 0){
		var num = parseFloat($("#bb2_p8_1").val().replace(',','.'));
		var new_num = $("#bb2_p8_1").val(punts_milers(num.toFixed(1).toString().replace('.',',')));
	}
});

$("#bb2_p8_2").focusout(function() {
	if($("#bb2_p8_2").val().length > 0){
		var num = parseFloat($("#bb2_p8_2").val().replace(',','.'));
		var new_num = $("#bb2_p8_2").val(punts_milers(num.toFixed(1).toString().replace('.',',')));
	}
});

$("#bb2_p8_3").focusout(function() {
	if($("#bb2_p8_3").val().length > 0){
		var num = parseFloat($("#bb2_p8_3").val().replace(',','.'));
		var new_num = $("#bb2_p8_3").val(punts_milers(num.toFixed(1).toString().replace('.',',')));
	}
});

$("#bb2_p8_4").focusout(function() {
	if($("#bb2_p8_4").val().length > 0){
		var num = parseFloat($("#bb2_p8_4").val().replace(',','.'));
		var new_num = $("#bb2_p8_4").val(punts_milers(num.toFixed(1).toString().replace('.',',')));
	}
});

$("#bb3_p2_1").focusout(function() {
	if($("#bb3_p2_1").val().length > 0){
		var num = parseFloat($("#bb3_p2_1").val().replace(',','.'));
		var new_num = $("#bb3_p2_1").val(punts_milers(num.toFixed(1).toString().replace('.',',')));
	}
});

$("#bb3_p2_2").focusout(function() {
	if($("#bb3_p2_2").val().length > 0){
		var num = parseFloat($("#bb3_p2_2").val().replace(',','.'));
		var new_num = $("#bb3_p2_2").val(punts_milers(num.toFixed(1).toString().replace('.',',')));
	}
});

$("#bb3_p2_3").focusout(function() {
	if($("#bb3_p2_3").val().length > 0){
		var num = parseFloat($("#bb3_p2_3").val().replace(',','.'));
		var new_num = $("#bb3_p2_3").val(punts_milers(num.toFixed(1).toString().replace('.',',')));
	}
});

$("#bb3_p2_4").focusout(function() {
	if($("#bb3_p2_4").val().length > 0){
		var num = parseFloat($("#bb3_p2_4").val().replace(',','.'));
		var new_num = $("#bb3_p2_4").val(punts_milers(num.toFixed(1).toString().replace('.',',')));
	}
});

$("#bb3_p5_1").focusout(function() {
	if($("#bb3_p5_1").val().length > 0){
		var num = parseFloat($("#bb3_p5_1").val().replace(',','.'));
		var new_num = $("#bb3_p5_1").val(punts_milers(num.toFixed(1).toString().replace('.',',')));
	}
});

$("#bb3_p5_2").focusout(function() {
	if($("#bb3_p5_2").val().length > 0){
		var num = parseFloat($("#bb3_p5_2").val().replace(',','.'));
		var new_num = $("#bb3_p5_2").val(punts_milers(num.toFixed(1).toString().replace('.',',')));
	}
});
	
<?php for ($i=0; $i<count($array_hotels); $i++) { ?>
	
	$("#est_bb1_p2_1_<?php echo $array_hotels[$i]["id"]; ?>").focusin(function() {
		if($("#est_bb1_p2_1_<?php echo $array_hotels[$i]["id"]; ?>").val().length > 0){
			$("#est_bb1_p2_1_<?php echo $array_hotels[$i]["id"]; ?>").val(parseFloat($("#est_bb1_p2_1_<?php echo $array_hotels[$i]["id"]; ?>").val().split('.').join('').replace(',','.')));
		}
	});

	$("#est_bb1_p2_1_<?php echo $array_hotels[$i]["id"]; ?>").focusout(function() {
		if($("#est_bb1_p2_1_<?php echo $array_hotels[$i]["id"]; ?>").val().length > 0){
			var num = parseFloat($("#est_bb1_p2_1_<?php echo $array_hotels[$i]["id"]; ?>").val().replace(',','.'));
			var new_num = $("#est_bb1_p2_1_<?php echo $array_hotels[$i]["id"]; ?>").val(punts_milers(num.toFixed(1).toString().replace('.',',')));
		}
	});
	
	$("#est_bb1_p2_2_<?php echo $array_hotels[$i]["id"]; ?>").focusin(function() {
		if($("#est_bb1_p2_2_<?php echo $array_hotels[$i]["id"]; ?>").val().length > 0){
			$("#est_bb1_p2_2_<?php echo $array_hotels[$i]["id"]; ?>").val(parseFloat($("#est_bb1_p2_2_<?php echo $array_hotels[$i]["id"]; ?>").val().split('.').join('').replace(',','.')));
		}
	});

	$("#est_bb1_p2_2_<?php echo $array_hotels[$i]["id"]; ?>").focusout(function() {
		if($("#est_bb1_p2_2_<?php echo $array_hotels[$i]["id"]; ?>").val().length > 0){
			var num = parseFloat($("#est_bb1_p2_2_<?php echo $array_hotels[$i]["id"]; ?>").val().replace(',','.'));
			var new_num = $("#est_bb1_p2_2_<?php echo $array_hotels[$i]["id"]; ?>").val(punts_milers(num.toFixed(1).toString().replace('.',',')));
		}
	});
	
	$("#est_bb1_p2_3_<?php echo $array_hotels[$i]["id"]; ?>").focusin(function() {
		if($("#est_bb1_p2_3_<?php echo $array_hotels[$i]["id"]; ?>").val().length > 0){
			$("#est_bb1_p2_3_<?php echo $array_hotels[$i]["id"]; ?>").val(parseFloat($("#est_bb1_p2_3_<?php echo $array_hotels[$i]["id"]; ?>").val().split('.').join('').replace(',','.')));
		}
	});

	$("#est_bb1_p2_3_<?php echo $array_hotels[$i]["id"]; ?>").focusout(function() {
		if($("#est_bb1_p2_3_<?php echo $array_hotels[$i]["id"]; ?>").val().length > 0){
			var num = parseFloat($("#est_bb1_p2_3_<?php echo $array_hotels[$i]["id"]; ?>").val().replace(',','.'));
			var new_num = $("#est_bb1_p2_3_<?php echo $array_hotels[$i]["id"]; ?>").val(punts_milers(num.toFixed(1).toString().replace('.',',')));
		}
	});
	
	$("#est_bb2_p6_1_<?php echo $array_hotels[$i]["id"]; ?>").focusin(function() {
		if($("#est_bb2_p6_1_<?php echo $array_hotels[$i]["id"]; ?>").val().length > 0){
			$("#est_bb2_p6_1_<?php echo $array_hotels[$i]["id"]; ?>").val(parseFloat($("#est_bb2_p6_1_<?php echo $array_hotels[$i]["id"]; ?>").val().split('.').join('').replace(',','.')));
		}
	});

	$("#est_bb2_p6_1_<?php echo $array_hotels[$i]["id"]; ?>").focusout(function() {
		if($("#est_bb2_p6_1_<?php echo $array_hotels[$i]["id"]; ?>").val().length > 0){
			var num = parseFloat($("#est_bb2_p6_1_<?php echo $array_hotels[$i]["id"]; ?>").val().replace(',','.'));
			var new_num = $("#est_bb2_p6_1_<?php echo $array_hotels[$i]["id"]; ?>").val(punts_milers(num.toFixed(1).toString().replace('.',',')));
		}
	});
	
	$("#est_bb2_p6_2_<?php echo $array_hotels[$i]["id"]; ?>").focusin(function() {
		if($("#est_bb2_p6_2_<?php echo $array_hotels[$i]["id"]; ?>").val().length > 0){
			$("#est_bb2_p6_2_<?php echo $array_hotels[$i]["id"]; ?>").val(parseFloat($("#est_bb2_p6_2_<?php echo $array_hotels[$i]["id"]; ?>").val().split('.').join('').replace(',','.')));
		}
	});

	$("#est_bb2_p6_2_<?php echo $array_hotels[$i]["id"]; ?>").focusout(function() {
		if($("#est_bb2_p6_2_<?php echo $array_hotels[$i]["id"]; ?>").val().length > 0){
			var num = parseFloat($("#est_bb2_p6_2_<?php echo $array_hotels[$i]["id"]; ?>").val().replace(',','.'));
			var new_num = $("#est_bb2_p6_2_<?php echo $array_hotels[$i]["id"]; ?>").val(punts_milers(num.toFixed(1).toString().replace('.',',')));
		}
	});
	
	$("#est_bb2_p6_3_<?php echo $array_hotels[$i]["id"]; ?>").focusin(function() {
		if($("#est_bb2_p6_3_<?php echo $array_hotels[$i]["id"]; ?>").val().length > 0){
			$("#est_bb2_p6_3_<?php echo $array_hotels[$i]["id"]; ?>").val(parseFloat($("#est_bb2_p6_3_<?php echo $array_hotels[$i]["id"]; ?>").val().split('.').join('').replace(',','.')));
		}
	});

	$("#est_bb2_p6_3_<?php echo $array_hotels[$i]["id"]; ?>").focusout(function() {
		if($("#est_bb2_p6_3_<?php echo $array_hotels[$i]["id"]; ?>").val().length > 0){
			var num = parseFloat($("#est_bb2_p6_3_<?php echo $array_hotels[$i]["id"]; ?>").val().replace(',','.'));
			var new_num = $("#est_bb2_p6_3_<?php echo $array_hotels[$i]["id"]; ?>").val(punts_milers(num.toFixed(1).toString().replace('.',',')));
		}
	});

	
	$("#est_bb2_p12_1_<?php echo $array_hotels[$i]["id"]; ?>").focusin(function() {
		if($("#est_bb2_p12_1_<?php echo $array_hotels[$i]["id"]; ?>").val().length > 0){
			$("#est_bb2_p12_1_<?php echo $array_hotels[$i]["id"]; ?>").val(parseFloat($("#est_bb2_p12_1_<?php echo $array_hotels[$i]["id"]; ?>").val().split('.').join('').replace(',','.')));
		}
	});

	$("#est_bb2_p12_1_<?php echo $array_hotels[$i]["id"]; ?>").focusout(function() {
		if($("#est_bb2_p12_1_<?php echo $array_hotels[$i]["id"]; ?>").val().length > 0){
			var num = parseFloat($("#est_bb2_p12_1_<?php echo $array_hotels[$i]["id"]; ?>").val().replace(',','.'));
			var new_num = $("#est_bb2_p12_1_<?php echo $array_hotels[$i]["id"]; ?>").val(punts_milers(num.toFixed(1).toString().replace('.',',')));
		}
	});
	
	
	$("#est_bb2_p12_2_<?php echo $array_hotels[$i]["id"]; ?>").focusin(function() {
		if($("#est_bb2_p12_2_<?php echo $array_hotels[$i]["id"]; ?>").val().length > 0){
			$("#est_bb2_p12_2_<?php echo $array_hotels[$i]["id"]; ?>").val(parseFloat($("#est_bb2_p12_2_<?php echo $array_hotels[$i]["id"]; ?>").val().split('.').join('').replace(',','.')));
		}
	});

	$("#est_bb2_p12_2_<?php echo $array_hotels[$i]["id"]; ?>").focusout(function() {
		if($("#est_bb2_p12_2_<?php echo $array_hotels[$i]["id"]; ?>").val().length > 0){
			var num = parseFloat($("#est_bb2_p12_2_<?php echo $array_hotels[$i]["id"]; ?>").val().replace(',','.'));
			var new_num = $("#est_bb2_p12_2_<?php echo $array_hotels[$i]["id"]; ?>").val(punts_milers(num.toFixed(1).toString().replace('.',',')));
		}
	});
	
		
	$("#est_bb3_p2_2_<?php echo $array_hotels[$i]["id"]; ?>").focusin(function() {
		if($("#est_bb3_p2_2_<?php echo $array_hotels[$i]["id"]; ?>").val().length > 0){
			$("#est_bb3_p2_2_<?php echo $array_hotels[$i]["id"]; ?>").val(parseFloat($("#est_bb3_p2_2_<?php echo $array_hotels[$i]["id"]; ?>").val().split('.').join('').replace(',','.')));
		}
	});

	$("#est_bb3_p2_2_<?php echo $array_hotels[$i]["id"]; ?>").focusout(function() {
		if($("#est_bb3_p2_2_<?php echo $array_hotels[$i]["id"]; ?>").val().length > 0){
			var num = parseFloat($("#est_bb3_p2_2_<?php echo $array_hotels[$i]["id"]; ?>").val().replace(',','.'));
			var new_num = $("#est_bb3_p2_2_<?php echo $array_hotels[$i]["id"]; ?>").val(punts_milers(num.toFixed(1).toString().replace('.',',')));
		}
	});
	
	$("#est_bb3_p2_3_<?php echo $array_hotels[$i]["id"]; ?>").focusin(function() {
		if($("#est_bb3_p2_3_<?php echo $array_hotels[$i]["id"]; ?>").val().length > 0){
			$("#est_bb3_p2_3_<?php echo $array_hotels[$i]["id"]; ?>").val(parseFloat($("#est_bb3_p2_3_<?php echo $array_hotels[$i]["id"]; ?>").val().split('.').join('').replace(',','.')));
		}
	});

	$("#est_bb3_p2_3_<?php echo $array_hotels[$i]["id"]; ?>").focusout(function() {
		if($("#est_bb3_p2_3_<?php echo $array_hotels[$i]["id"]; ?>").val().length > 0){
			var num = parseFloat($("#est_bb3_p2_3_<?php echo $array_hotels[$i]["id"]; ?>").val().replace(',','.'));
			var new_num = $("#est_bb3_p2_3_<?php echo $array_hotels[$i]["id"]; ?>").val(punts_milers(num.toFixed(1).toString().replace('.',',')));
		}
	});

	$("#est_bb3_p2_4_<?php echo $array_hotels[$i]["id"]; ?>").focusin(function() {
		if($("#est_bb3_p2_4_<?php echo $array_hotels[$i]["id"]; ?>").val().length > 0){
			$("#est_bb3_p2_4_<?php echo $array_hotels[$i]["id"]; ?>").val(parseFloat($("#est_bb3_p2_4_<?php echo $array_hotels[$i]["id"]; ?>").val().split('.').join('').replace(',','.')));
		}
	});

	$("#est_bb3_p2_4_<?php echo $array_hotels[$i]["id"]; ?>").focusout(function() {
		if($("#est_bb3_p2_4_<?php echo $array_hotels[$i]["id"]; ?>").val().length > 0){
			var num = parseFloat($("#est_bb3_p2_4_<?php echo $array_hotels[$i]["id"]; ?>").val().replace(',','.'));
			var new_num = $("#est_bb3_p2_4_<?php echo $array_hotels[$i]["id"]; ?>").val(punts_milers(num.toFixed(1).toString().replace('.',',')));
		}
	});
	
	$("#est_bb2_p10_1_<?php echo $array_hotels[$i]["id"]; ?>").focusin(function() {
		if($("#est_bb2_p10_1_<?php echo $array_hotels[$i]["id"]; ?>").val().length > 0){
			$("#est_bb2_p10_1_<?php echo $array_hotels[$i]["id"]; ?>").val(parseFloat($("#est_bb2_p10_1_<?php echo $array_hotels[$i]["id"]; ?>").val().split('.').join('').replace(',','.')));
		}
	});

	$("#est_bb2_p10_1_<?php echo $array_hotels[$i]["id"]; ?>").focusout(function() {
		if($("#est_bb2_p10_1_<?php echo $array_hotels[$i]["id"]; ?>").val().length > 0){
			var num = parseFloat($("#est_bb2_p10_1_<?php echo $array_hotels[$i]["id"]; ?>").val().replace(',','.'));
			var new_num = $("#est_bb2_p10_1_<?php echo $array_hotels[$i]["id"]; ?>").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
		}
	});
	
	$("#est_bb2_p10_2_<?php echo $array_hotels[$i]["id"]; ?>").focusin(function() {
		if($("#est_bb2_p10_2_<?php echo $array_hotels[$i]["id"]; ?>").val().length > 0){
			$("#est_bb2_p10_2_<?php echo $array_hotels[$i]["id"]; ?>").val(parseFloat($("#est_bb2_p10_2_<?php echo $array_hotels[$i]["id"]; ?>").val().split('.').join('').replace(',','.')));
		}
	});

	$("#est_bb2_p10_2_<?php echo $array_hotels[$i]["id"]; ?>").focusout(function() {
		if($("#est_bb2_p10_2_<?php echo $array_hotels[$i]["id"]; ?>").val().length > 0){
			var num = parseFloat($("#est_bb2_p10_2_<?php echo $array_hotels[$i]["id"]; ?>").val().replace(',','.'));
			var new_num = $("#est_bb2_p10_2_<?php echo $array_hotels[$i]["id"]; ?>").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
		}
	});
	
	$("#est_bb2_p10_3_<?php echo $array_hotels[$i]["id"]; ?>").focusin(function() {
		if($("#est_bb2_p10_3_<?php echo $array_hotels[$i]["id"]; ?>").val().length > 0){
			$("#est_bb2_p10_3_<?php echo $array_hotels[$i]["id"]; ?>").val(parseFloat($("#est_bb2_p10_3_<?php echo $array_hotels[$i]["id"]; ?>").val().split('.').join('').replace(',','.')));
		}
	});

	$("#est_bb2_p10_3_<?php echo $array_hotels[$i]["id"]; ?>").focusout(function() {
		if($("#est_bb2_p10_3_<?php echo $array_hotels[$i]["id"]; ?>").val().length > 0){
			var num = parseFloat($("#est_bb2_p10_3_<?php echo $array_hotels[$i]["id"]; ?>").val().replace(',','.'));
			var new_num = $("#est_bb2_p10_3_<?php echo $array_hotels[$i]["id"]; ?>").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
		}
	});
	
	$("#est_bb2_p10_4_<?php echo $array_hotels[$i]["id"]; ?>").focusin(function() {
		if($("#est_bb2_p10_4_<?php echo $array_hotels[$i]["id"]; ?>").val().length > 0){
			$("#est_bb2_p10_4_<?php echo $array_hotels[$i]["id"]; ?>").val(parseFloat($("#est_bb2_p10_4_<?php echo $array_hotels[$i]["id"]; ?>").val().split('.').join('').replace(',','.')));
		}
	});

	$("#est_bb2_p10_4_<?php echo $array_hotels[$i]["id"]; ?>").focusout(function() {
		if($("#est_bb2_p10_4_<?php echo $array_hotels[$i]["id"]; ?>").val().length > 0){
			var num = parseFloat($("#est_bb2_p10_4_<?php echo $array_hotels[$i]["id"]; ?>").val().replace(',','.'));
			var new_num = $("#est_bb2_p10_4_<?php echo $array_hotels[$i]["id"]; ?>").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
		}
	});
	
	$("#est_bb2_p10_5_<?php echo $array_hotels[$i]["id"]; ?>").focusin(function() {
		if($("#est_bb2_p10_5_<?php echo $array_hotels[$i]["id"]; ?>").val().length > 0){
			$("#est_bb2_p10_5_<?php echo $array_hotels[$i]["id"]; ?>").val(parseFloat($("#est_bb2_p10_5_<?php echo $array_hotels[$i]["id"]; ?>").val().split('.').join('').replace(',','.')));
		}
	});

	$("#est_bb2_p10_5_<?php echo $array_hotels[$i]["id"]; ?>").focusout(function() {
		if($("#est_bb2_p10_5_<?php echo $array_hotels[$i]["id"]; ?>").val().length > 0){
			var num = parseFloat($("#est_bb2_p10_5_<?php echo $array_hotels[$i]["id"]; ?>").val().replace(',','.'));
			var new_num = $("#est_bb2_p10_5_<?php echo $array_hotels[$i]["id"]; ?>").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
		}
	});
	
	$("#est_bb2_p10_6_<?php echo $array_hotels[$i]["id"]; ?>").focusin(function() {
		if($("#est_bb2_p10_6_<?php echo $array_hotels[$i]["id"]; ?>").val().length > 0){
			$("#est_bb2_p10_6_<?php echo $array_hotels[$i]["id"]; ?>").val(parseFloat($("#est_bb2_p10_6_<?php echo $array_hotels[$i]["id"]; ?>").val().split('.').join('').replace(',','.')));
		}
	});

	$("#est_bb2_p10_6_<?php echo $array_hotels[$i]["id"]; ?>").focusout(function() {
		if($("#est_bb2_p10_6_<?php echo $array_hotels[$i]["id"]; ?>").val().length > 0){
			var num = parseFloat($("#est_bb2_p10_6_<?php echo $array_hotels[$i]["id"]; ?>").val().replace(',','.'));
			var new_num = $("#est_bb2_p10_6_<?php echo $array_hotels[$i]["id"]; ?>").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
		}
	});

	$("#est_bb2_p11_1_<?php echo $array_hotels[$i]["id"]; ?>").focusout(function() {
		if($("#est_bb2_p11_1_<?php echo $array_hotels[$i]["id"]; ?>").val().length > 0){
			var num = parseFloat($("#est_bb2_p11_1_<?php echo $array_hotels[$i]["id"]; ?>").val().replace(',','.'));
			var new_num = $("#est_bb2_p11_1_<?php echo $array_hotels[$i]["id"]; ?>").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
		}
	});
	
	$("#estper_<?php echo $array_hotels[$i]["id"]; ?>").focusin(function() {
		if($("#estper_<?php echo $array_hotels[$i]["id"]; ?>").val().length > 0){
			$("#estper_<?php echo $array_hotels[$i]["id"]; ?>").val(parseFloat($("#estper_<?php echo $array_hotels[$i]["id"]; ?>").val().split('.').join('').replace(',','.')));
		}
	});

	$("#estper_<?php echo $array_hotels[$i]["id"]; ?>").focusout(function() {
		if($("#estper_<?php echo $array_hotels[$i]["id"]; ?>").val().length > 0){
			var num = parseFloat($("#estper_<?php echo $array_hotels[$i]["id"]; ?>").val().replace(',','.'));
			var new_num = $("#estper_<?php echo $array_hotels[$i]["id"]; ?>").val(punts_milers(num.toFixed(0).toString().replace('.',',')));
		}
	});
	
	$("#esthab_<?php echo $array_hotels[$i]["id"]; ?>").focusin(function() {
		if($("#esthab_<?php echo $array_hotels[$i]["id"]; ?>").val().length > 0){
			$("#esthab_<?php echo $array_hotels[$i]["id"]; ?>").val(parseFloat($("#esthab_<?php echo $array_hotels[$i]["id"]; ?>").val().split('.').join('').replace(',','.')));
		}
	});

	$("#esthab_<?php echo $array_hotels[$i]["id"]; ?>").focusout(function() {
		if($("#esthab_<?php echo $array_hotels[$i]["id"]; ?>").val().length > 0){
			var num = parseFloat($("#esthab_<?php echo $array_hotels[$i]["id"]; ?>").val().replace(',','.'));
			var new_num = $("#esthab_<?php echo $array_hotels[$i]["id"]; ?>").val(punts_milers(num.toFixed(0).toString().replace('.',',')));
		}
	});
<?php } ?>



$(document).ready(function(){
		
		$('input[type="checkbox"]').on('change', function() {
			if (this.name=="bb1_p6_1[]" || this.name=="bb1_p6_2[]" || this.name=="bb1_p6_3[]" || this.name=="bb1_p6_4[]" || this.name=="bb1_p6_5[]" || this.name=="bb1_p6_6[]" || this.name=="bb1_p6_7[]" ||
			   this.name=="bb1_p4_1[]" || this.name=="bb1_p4_2[]" || this.name=="bb1_p4_3[]" || this.name=="bb1_p4_4[]" || this.name=="bb1_p4_5[]" || 
			   this.name=="bb1_p8_1[]" || this.name=="bb1_p8_2[]" || this.name=="bb1_p8_3[]" || this.name=="bb1_p8_4[]" || this.name=="bb1_p8_5[]" || this.name=="bb1_p8_6[]" ||
			   this.name=="bb2_p7_1[]" || this.name=="bb2_p7_2[]" || this.name=="bb2_p7_3[]" || this.name=="bb2_p7_4[]" || this.name=="bb2_p7_5[]" || this.name=="bb2_p7_6[]" || this.name=="bb2_p7_7[]" ||
			   this.name=="bb2_p9_1[]" || this.name=="bb2_p9_2[]" || this.name=="bb2_p9_3[]" || this.name=="bb2_p9_4[]" ||
			   this.name=="bb3_p6_1[]") {
				$('input[name="' + this.name + '"]').not(this).prop('checked', false);
			}
			
			<?php for ($i=0; $i<count($array_hotels); $i++) { ?>
			if (this.name=="bb1_p6_1_<?php echo $array_hotels[$i]["id"]; ?>[]" || this.name=="bb1_p6_2_<?php echo $array_hotels[$i]["id"]; ?>[]" || this.name=="bb1_p6_3_<?php echo $array_hotels[$i]["id"]; ?>[]" || this.name=="bb1_p6_4_<?php echo $array_hotels[$i]["id"]; ?>[]" || this.name=="bb1_p6_5_<?php echo $array_hotels[$i]["id"]; ?>[]" || this.name=="bb1_p6_6_<?php echo $array_hotels[$i]["id"]; ?>[]" || this.name=="bb1_p6_7_<?php echo $array_hotels[$i]["id"]; ?>[]") {
				$('input[name="' + this.name + '"]').not(this).prop('checked', false);
			}
			<?php } ?>
			
			if ($('#bb1_p3_5').prop('checked')){
				$('input[name="bb1_p3_1"]').prop('checked',false);
				$('input[name="bb1_p3_2"]').prop('checked',false);
				$('input[name="bb1_p3_3"]').prop('checked',false);
				$('input[name="bb1_p3_4"]').prop('checked',false);
			}
			
			if ($('#bb3_p3_4').prop('checked')){
				$('input[name="bb3_p3_1"]').prop('checked',false);
				$('input[name="bb3_p3_2"]').prop('checked',false);
				$('input[name="bb3_p3_3"]').prop('checked',false);
			}
			
			if ($('#bb3_p10_4').prop('checked')){
				$('input[name="bb3_p10_1"]').prop('checked',false);
				$('input[name="bb3_p10_2"]').prop('checked',false);
				$('input[name="bb3_p10_3"]').prop('checked',false);
			}
			
			<?php for ($i=0; $i<count($array_hotels); $i++) { ?>
				if ($('#bb2_p1_8_h<?php echo $array_hotels[$i]["id"]; ?>').prop('checked')){
					$('#bb2_p1_1_h<?php echo $array_hotels[$i]["id"]; ?>').prop('checked',false);
					$('#bb2_p1_2_h<?php echo $array_hotels[$i]["id"]; ?>').prop('checked',false);
					$('#bb2_p1_3_h<?php echo $array_hotels[$i]["id"]; ?>').prop('checked',false);
					$('#bb2_p1_4_h<?php echo $array_hotels[$i]["id"]; ?>').prop('checked',false);
					$('#bb2_p1_5_h<?php echo $array_hotels[$i]["id"]; ?>').prop('checked',false);
					$('#bb2_p1_6_h<?php echo $array_hotels[$i]["id"]; ?>').prop('checked',false);
					$('#bb2_p1_7_h<?php echo $array_hotels[$i]["id"]; ?>').prop('checked',false);
				}
			<?php } ?>
		});
	
	
		$('input[name="bb1_p10_2"]').on('change', function() {
			if ($('input[name="bb1_p10_2"]').prop('checked')) {
				$('#bb1_p10_1').prop('disabled',true);$('#bb1_p10_1').css('background-color','#efefef');
				$('#bb1_p10_1').val("");
			}else{
				$('#bb1_p10_1').prop('disabled',false);$('#bb1_p10_1').css('background-color','#fff');
			}	
		});
		
	});

function checkbox_hotels(id_hotel){
	if ($('#bb2_p1_8_h'+id_hotel).prop('checked')){
		$('#bb2_p1_1_h'+id_hotel).prop('checked',false);
		$('#bb2_p1_2_h'+id_hotel).prop('checked',false);
		$('#bb2_p1_3_h'+id_hotel).prop('checked',false);
		$('#bb2_p1_4_h'+id_hotel).prop('checked',false);
		$('#bb2_p1_5_h'+id_hotel).prop('checked',false);
		$('#bb2_p1_6_h'+id_hotel).prop('checked',false);
		$('#bb2_p1_7_h'+id_hotel).prop('checked',false);
	}
}

</script>