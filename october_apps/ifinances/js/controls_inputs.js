// JavaScript Document
function cuantasVecesAparece(cadena, caracter){
  var indices = [];
  for(var i = 0; i < cadena.length; i++) {
    if (cadena[i].toLowerCase() === caracter) indices.push(i);
  }
	return indices.length;
}


$("#actiu_total_esc0").focusout(function() {
		if($("#actiu_total_esc0").val().length > 0){
			var num_punts = cuantasVecesAparece($("#actiu_total_esc0").val(), '.');
			var num_comes = cuantasVecesAparece($("#actiu_total_esc0").val(), ',');
			if (num_punts + num_comes>1){
				$("#actiu_total_esc0").val('NaN');
			}else{
				var num = parseFloat($("#actiu_total_esc0").val().replace(',','.'));
				var new_num = $("#actiu_total_esc0").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				if ($("#actiu_total_esc0").val().length >0  && $("#actiu_total_esc1").val().length >0) {
					if (num==0) {
						$("#var_actiu_total_esc1").val('-');
					}else{
						var esc = parseFloat($("#actiu_total_esc1").val().split('.').join('').replace(',','.'));
						var variacio = ((esc/num)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_actiu_total_esc1").val(final);
					}
				}
				if ($("#actiu_total_esc0").val().length >0  && $("#actiu_total_esc2").val().length >0) {
					if (num==0) {
						$("#var_actiu_total_esc2").val('-');
					}else{
						var esc = parseFloat($("#actiu_total_esc2").val().split('.').join('').replace(',','.'));
						var variacio = ((esc/num)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_actiu_total_esc2").val(final);
					}
				}
				if ($("#actiu_total_esc0").val().length >0  && $("#actiu_total_esc3").val().length >0) {
					if (num==0) {
						$("#var_actiu_total_esc3").val('-');
					}else{
						var esc = parseFloat($("#actiu_total_esc3").val().split('.').join('').replace(',','.'));
						var variacio = ((esc/num)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_actiu_total_esc3").val(final);
					}
				}
			}
		}else{
			$("#var_actiu_total_esc1").val('');
			$("#var_actiu_total_esc2").val('');
			$("#var_actiu_total_esc3").val('');
		}
	});
	$("#actiu_total_esc0").focusin(function() {
		if($("#actiu_total_esc0").val().length > 0){
			$("#actiu_total_esc0").val(parseFloat($("#actiu_total_esc0").val().split('.').join('').replace(',','.')));
		}
	});
	$("#actiu_total_esc1").focusout(function() {
		if($("#actiu_total_esc1").val().length > 0){
			var num_punts = cuantasVecesAparece($("#actiu_total_esc1").val(), '.');
			var num_comes = cuantasVecesAparece($("#actiu_total_esc1").val(), ',');
			if (num_punts + num_comes>1){
				$("#actiu_total_esc1").val('NaN');
			}else{
				var num = parseFloat($("#actiu_total_esc1").val().replace(',','.'));
				var new_num = $("#actiu_total_esc1").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				/** calculam variació ***/
				var actual = parseFloat($("#actiu_total_esc0").val().split('.').join('').replace(',','.'));
				if ($("#actiu_total_esc0").val().length >0  && $("#actiu_total_esc1").val().length >0) {
					if (actual==0) {
						$("#var_actiu_total_esc1").val('-');
					}else{
						console.log(num + '   ' + actual);
						var variacio = ((num/actual)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_actiu_total_esc1").val(final);
					}
				}
			}
		}else{
			$("#var_actiu_total_esc1").val('');
		}
	});
	$("#actiu_total_esc1").focusin(function() {
		if($("#actiu_total_esc1").val().length > 0){
			$("#actiu_total_esc1").val(parseFloat($("#actiu_total_esc1").val().split('.').join('').replace(',','.')));
		}
	});
	$("#actiu_total_esc2").focusout(function() {
		if($("#actiu_total_esc2").val().length > 0){
			var num_punts = cuantasVecesAparece($("#actiu_total_esc2").val(), '.');
			var num_comes = cuantasVecesAparece($("#actiu_total_esc2").val(), ',');
			if (num_punts + num_comes>1){
				$("#actiu_total_esc2").val('NaN');
			}else{
				var num = parseFloat($("#actiu_total_esc2").val().replace(',','.'));
				var new_num = $("#actiu_total_esc2").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				/** calculam variació ***/
				var actual = parseFloat($("#actiu_total_esc0").val().split('.').join('').replace(',','.'));
				if ($("#actiu_total_esc0").val().length >0  && $("#actiu_total_esc2").val().length >0) {
					if (actual==0) {
						$("#var_actiu_total_esc2").val('-');
					}else{
						var variacio = ((num/actual)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_actiu_total_esc2").val(final);
					}
				}
			}
		}else{
			$("#var_actiu_total_esc2").val('');
		}
	});
	$("#actiu_total_esc2").focusin(function() {
		if($("#actiu_total_esc2").val().length > 0){
			$("#actiu_total_esc2").val(parseFloat($("#actiu_total_esc2").val().split('.').join('').replace(',','.')));
		}
	});
	$("#actiu_total_esc3").focusout(function() {
		if($("#actiu_total_esc3").val().length > 0){
			var num_punts = cuantasVecesAparece($("#actiu_total_esc3").val(), '.');
			var num_comes = cuantasVecesAparece($("#actiu_total_esc3").val(), ',');
			if (num_punts + num_comes>1){
				$("#actiu_total_esc3").val('NaN');
			}else{
				var num = parseFloat($("#actiu_total_esc3").val().replace(',','.'));
				var new_num = $("#actiu_total_esc3").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				/** calculam variació ***/
				var actual = parseFloat($("#actiu_total_esc0").val().split('.').join('').replace(',','.'));
				if ($("#actiu_total_esc0").val().length >0  && $("#actiu_total_esc3").val().length >0) {
					if (actual==0) {
						$("#var_actiu_total_esc3").val('-');
					}else{
						var variacio = ((num/actual)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_actiu_total_esc3").val(final);
					}
				}
			}
		}else{
			$("#var_actiu_total_esc3").val('');
		}
	});
	$("#actiu_total_esc3").focusin(function() {

		if($("#actiu_total_esc3").val().length > 0){
			$("#actiu_total_esc3").val(parseFloat($("#actiu_total_esc3").val().split('.').join('').replace(',','.')));
		}
	});
	
	
	
	
	$("#actiu_no_corr_esc0").focusout(function() {
		if($("#actiu_no_corr_esc0").val().length > 0){
			var num_punts = cuantasVecesAparece($("#actiu_no_corr_esc0").val(), '.');
			var num_comes = cuantasVecesAparece($("#actiu_no_corr_esc0").val(), ',');
			if (num_punts + num_comes>1){
				$("#actiu_no_corr_esc0").val('NaN');
			}else{
				var num = parseFloat($("#actiu_no_corr_esc0").val().replace(',','.'));
				var new_num = $("#actiu_no_corr_esc0").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				if ($("#actiu_no_corr_esc0").val().length >0  && $("#actiu_no_corr_esc1").val().length >0) {
					if (num==0) {
						$("#var_actiu_no_corr_esc1").val('-');
					}else{
						var esc = parseFloat($("#actiu_no_corr_esc1").val().split('.').join('').replace(',','.'));
						var variacio = ((esc/num)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_actiu_no_corr_esc1").val(final);
					}
				}
				if ($("#actiu_no_corr_esc0").val().length >0  && $("#actiu_no_corr_esc2").val().length >0) {
					if (num==0) {
						$("#var_actiu_no_corr_esc2").val('-');
					}else{
						var esc = parseFloat($("#actiu_no_corr_esc2").val().split('.').join('').replace(',','.'));
						var variacio = ((esc/num)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_actiu_no_corr_esc2").val(final);
					}
				}
				if ($("#actiu_no_corr_esc0").val().length >0  && $("#actiu_no_corr_esc3").val().length >0) {
					if (num==0) {
						$("#var_actiu_no_corr_esc3").val('-');
					}else{
						var esc = parseFloat($("#actiu_no_corr_esc3").val().split('.').join('').replace(',','.'));
						var variacio = ((esc/num)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_actiu_no_corr_esc3").val(final);
					}
				}
			}
		}else{
			$("#var_actiu_no_corr_esc1").val('');
			$("#var_actiu_no_corr_esc2").val('');
			$("#var_actiu_no_corr_esc3").val('');
		}
	});
	$("#actiu_no_corr_esc0").focusin(function() {
		if($("#actiu_no_corr_esc0").val().length > 0){
			$("#actiu_no_corr_esc0").val(parseFloat($("#actiu_no_corr_esc0").val().split('.').join('').replace(',','.')));
		}
	});
	$("#actiu_no_corr_esc1").focusout(function() {
		if($("#actiu_no_corr_esc1").val().length > 0){
			var num_punts = cuantasVecesAparece($("#actiu_no_corr_esc1").val(), '.');
			var num_comes = cuantasVecesAparece($("#actiu_no_corr_esc1").val(), ',');
			if (num_punts + num_comes>1){
				$("#actiu_no_corr_esc1").val('NaN');
			}else{
				var num = parseFloat($("#actiu_no_corr_esc1").val().replace(',','.'));
				var new_num = $("#actiu_no_corr_esc1").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				/** calculam variació ***/
				var actual = parseFloat($("#actiu_no_corr_esc0").val().split('.').join('').replace(',','.'));
				if ($("#actiu_no_corr_esc0").val().length >0  && $("#actiu_no_corr_esc1").val().length >0) {
					if (actual==0) {
						$("#var_actiu_no_corr_esc1").val('-');
					}else{
						var variacio = ((num/actual)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_actiu_no_corr_esc1").val(final);
					}
				}
			}
		}else{
			$("#var_actiu_no_corr_esc1").val('');
		}
	});
	$("#actiu_no_corr_esc1").focusin(function() {
		if($("#actiu_no_corr_esc1").val().length > 0){
			$("#actiu_no_corr_esc1").val(parseFloat($("#actiu_no_corr_esc1").val().split('.').join('').replace(',','.')));
		}
	});
	$("#actiu_no_corr_esc2").focusout(function() {
		if($("#actiu_no_corr_esc2").val().length > 0){
			var num_punts = cuantasVecesAparece($("#actiu_no_corr_esc2").val(), '.');
			var num_comes = cuantasVecesAparece($("#actiu_no_corr_esc2").val(), ',');
			if (num_punts + num_comes>1){
				$("#actiu_no_corr_esc2").val('NaN');
			}else{
				var num = parseFloat($("#actiu_no_corr_esc2").val().replace(',','.'));
				var new_num = $("#actiu_no_corr_esc2").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				/** calculam variació ***/
				var actual = parseFloat($("#actiu_no_corr_esc0").val().split('.').join('').replace(',','.'));
				if ($("#actiu_no_corr_esc0").val().length >0  && $("#actiu_no_corr_esc2").val().length >0) {
					if (actual==0) {
						$("#var_actiu_no_corr_esc2").val('-');
					}else{
						var variacio = ((num/actual)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_actiu_no_corr_esc2").val(final);
					}
				}
			}
		}else{
			$("#var_actiu_no_corr_esc2").val('');
		}
	});
	$("#actiu_no_corr_esc2").focusin(function() {
		if($("#actiu_no_corr_esc2").val().length > 0){
			$("#actiu_no_corr_esc2").val(parseFloat($("#actiu_no_corr_esc2").val().split('.').join('').replace(',','.')));
		}
	});
	$("#actiu_no_corr_esc3").focusout(function() {
		if($("#actiu_no_corr_esc3").val().length > 0){
			var num_punts = cuantasVecesAparece($("#actiu_no_corr_esc3").val(), '.');
			var num_comes = cuantasVecesAparece($("#actiu_no_corr_esc3").val(), ',');
			if (num_punts + num_comes>1){
				$("#actiu_no_corr_esc3").val('NaN');
			}else{
				var num = parseFloat($("#actiu_no_corr_esc3").val().replace(',','.'));
				var new_num = $("#actiu_no_corr_esc3").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				/** calculam variació ***/
				var actual = parseFloat($("#actiu_no_corr_esc0").val().split('.').join('').replace(',','.'));
				if ($("#actiu_no_corr_esc0").val().length >0  && $("#actiu_no_corr_esc3").val().length >0) {
					if (actual==0) {
						$("#var_actiu_no_corr_esc3").val('-');
					}else{
						var variacio = ((num/actual)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_actiu_no_corr_esc3").val(final);
					}
				}
			}
		}else{
			$("#var_actiu_no_corr_esc3").val('');
		}
	});
	$("#actiu_no_corr_esc3").focusin(function() {
		if($("#actiu_no_corr_esc3").val().length > 0){
			$("#actiu_no_corr_esc3").val(parseFloat($("#actiu_no_corr_esc3").val().split('.').join('').replace(',','.')));
		}
	});
	
	
	
	
	$("#actiu_corr_esc0").focusout(function() {
		if($("#actiu_corr_esc0").val().length > 0){
			var num_punts = cuantasVecesAparece($("#actiu_corr_esc0").val(), '.');
			var num_comes = cuantasVecesAparece($("#actiu_corr_esc0").val(), ',');
			if (num_punts + num_comes>1){
				$("#actiu_corr_esc0").val('NaN');
			}else{
				var num = parseFloat($("#actiu_corr_esc0").val().replace(',','.'));
				var new_num = $("#actiu_corr_esc0").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				if ($("#actiu_corr_esc0").val().length >0  && $("#actiu_corr_esc1").val().length >0) {
					if (num==0) {
						$("#var_actiu_corr_esc1").val('-');
					}else{
						var esc = parseFloat($("#actiu_corr_esc1").val().split('.').join('').replace(',','.'));
						var variacio = ((esc/num)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_actiu_corr_esc1").val(final);
					}
				}
				if ($("#actiu_corr_esc0").val().length >0  && $("#actiu_corr_esc2").val().length >0) {
					if (num==0) {
						$("#var_actiu_corr_esc2").val('-');
					}else{
						var esc = parseFloat($("#actiu_corr_esc2").val().split('.').join('').replace(',','.'));
						var variacio = ((esc/num)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_actiu_corr_esc2").val(final);
					}
				}
				if ($("#actiu_corr_esc0").val().length >0  && $("#actiu_corr_esc3").val().length >0) {
					if (num==0) {
						$("#var_actiu_corr_esc3").val('-');
					}else{
						var esc = parseFloat($("#actiu_corr_esc3").val().split('.').join('').replace(',','.'));
						var variacio = ((esc/num)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_actiu_corr_esc3").val(final);
					}
				}
			}
		}else{
			$("#var_actiu_corr_esc1").val('');
			$("#var_actiu_corr_esc2").val('');
			$("#var_actiu_corr_esc3").val('');
		}
	});
	$("#actiu_corr_esc0").focusin(function() {
		if($("#actiu_corr_esc0").val().length > 0){
			$("#actiu_corr_esc0").val(parseFloat($("#actiu_corr_esc0").val().split('.').join('').replace(',','.')));
		}
	});
	$("#actiu_corr_esc1").focusout(function() {
		if($("#actiu_corr_esc1").val().length > 0){
			var num_punts = cuantasVecesAparece($("#actiu_corr_esc1").val(), '.');
			var num_comes = cuantasVecesAparece($("#actiu_corr_esc1").val(), ',');
			if (num_punts + num_comes>1){
				$("#actiu_corr_esc1").val('NaN');
			}else{
				var num = parseFloat($("#actiu_corr_esc1").val().replace(',','.'));
				var new_num = $("#actiu_corr_esc1").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				/** calculam variació ***/
				var actual = parseFloat($("#actiu_corr_esc0").val().split('.').join('').replace(',','.'));
				if ($("#actiu_corr_esc0").val().length >0  && $("#actiu_corr_esc1").val().length >0) {
					if (actual==0) {
						$("#var_actiu_corr_esc1").val('-');
					}else{
						var variacio = ((num/actual)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_actiu_corr_esc1").val(final);
					}
				}
			}
		}else{
			$("#var_actiu_corr_esc1").val('');
		}
	});
	$("#actiu_corr_esc1").focusin(function() {
		if($("#actiu_corr_esc1").val().length > 0){
			$("#actiu_corr_esc1").val(parseFloat($("#actiu_corr_esc1").val().split('.').join('').replace(',','.')));
		}
	});
	$("#actiu_corr_esc2").focusout(function() {
		if($("#actiu_corr_esc2").val().length > 0){
			var num_punts = cuantasVecesAparece($("#actiu_corr_esc2").val(), '.');
			var num_comes = cuantasVecesAparece($("#actiu_corr_esc2").val(), ',');
			if (num_punts + num_comes>1){
				$("#actiu_corr_esc2").val('NaN');
			}else{
				var num = parseFloat($("#actiu_corr_esc2").val().replace(',','.'));
				var new_num = $("#actiu_corr_esc2").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				/** calculam variació ***/
				var actual = parseFloat($("#actiu_corr_esc0").val().split('.').join('').replace(',','.'));
				if ($("#actiu_corr_esc0").val().length >0  && $("#actiu_corr_esc2").val().length >0) {
					if (actual==0) {
						$("#var_actiu_corr_esc2").val('-');
					}else{
						var variacio = ((num/actual)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_actiu_corr_esc2").val(final);
					}
				}
			}
		}else{
			$("#var_actiu_corr_esc2").val('');
		}
	});
	$("#actiu_corr_esc2").focusin(function() {
		if($("#actiu_corr_esc2").val().length > 0){
			$("#actiu_corr_esc2").val(parseFloat($("#actiu_corr_esc2").val().split('.').join('').replace(',','.')));
		}
	});
	$("#actiu_corr_esc3").focusout(function() {
		if($("#actiu_corr_esc3").val().length > 0){
			var num_punts = cuantasVecesAparece($("#actiu_corr_esc3").val(), '.');
			var num_comes = cuantasVecesAparece($("#actiu_corr_esc3").val(), ',');
			if (num_punts + num_comes>1){
				$("#actiu_corr_esc3").val('NaN');
			}else{
				var num = parseFloat($("#actiu_corr_esc3").val().replace(',','.'));
				var new_num = $("#actiu_corr_esc3").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				/** calculam variació ***/
				var actual = parseFloat($("#actiu_corr_esc0").val().split('.').join('').replace(',','.'));
				if ($("#actiu_corr_esc0").val().length >0  && $("#actiu_corr_esc3").val().length >0) {
					if (actual==0) {
						$("#var_actiu_corr_esc3").val('-');
					}else{
						var variacio = ((num/actual)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_actiu_corr_esc3").val(final);
					}
				}
			}
		}else{
			$("#var_actiu_corr_esc3").val('');
		}
	});
	$("#actiu_corr_esc3").focusin(function() {
		if($("#actiu_corr_esc3").val().length > 0){
			$("#actiu_corr_esc3").val(parseFloat($("#actiu_corr_esc3").val().split('.').join('').replace(',','.')));
		}
	});
	




	$("#patrimoni_net_esc0").focusout(function() {
		if($("#patrimoni_net_esc0").val().length > 0){
			var num_punts = cuantasVecesAparece($("#patrimoni_net_esc0").val(), '.');
			var num_comes = cuantasVecesAparece($("#patrimoni_net_esc0").val(), ',');
			if (num_punts + num_comes>1){
				$("#patrimoni_net_esc0").val('NaN');
			}else{
				var num = parseFloat($("#patrimoni_net_esc0").val().replace(',','.'));
				var new_num = $("#patrimoni_net_esc0").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				if ($("#patrimoni_net_esc0").val().length >0  && $("#patrimoni_net_esc1").val().length >0) {
					if (num==0) {
						$("#var_patrimoni_net_esc1").val('-');
					}else{
						var esc = parseFloat($("#patrimoni_net_esc1").val().split('.').join('').replace(',','.'));
						var variacio = ((esc/num)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_patrimoni_net_esc1").val(final);
					}
				}
				if ($("#patrimoni_net_esc0").val().length >0  && $("#patrimoni_net_esc2").val().length >0) {
					if (num==0) {
						$("#var_patrimoni_net_esc2").val('-');
					}else{
						var esc = parseFloat($("#patrimoni_net_esc2").val().split('.').join('').replace(',','.'));
						var variacio = ((esc/num)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_patrimoni_net_esc2").val(final);
					}
				}
				if ($("#patrimoni_net_esc0").val().length >0  && $("#patrimoni_net_esc3").val().length >0) {
					if (num==0) {
						$("#var_patrimoni_net_esc3").val('-');
					}else{
						var esc = parseFloat($("#patrimoni_net_esc3").val().split('.').join('').replace(',','.'));
						var variacio = ((esc/num)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_patrimoni_net_esc3").val(final);
					}
				}
			}
		}else{
			$("#var_patrimoni_net_esc1").val('');
			$("#var_patrimoni_net_esc2").val('');
			$("#var_patrimoni_net_esc3").val('');
		}
	});
	$("#patrimoni_net_esc0").focusin(function() {
		if($("#patrimoni_net_esc0").val().length > 0){
			$("#patrimoni_net_esc0").val(parseFloat($("#patrimoni_net_esc0").val().split('.').join('').replace(',','.')));
		}
	});
	$("#patrimoni_net_esc1").focusout(function() {
		if($("#patrimoni_net_esc1").val().length > 0){
			var num_punts = cuantasVecesAparece($("#patrimoni_net_esc1").val(), '.');
			var num_comes = cuantasVecesAparece($("#patrimoni_net_esc1").val(), ',');
			if (num_punts + num_comes>1){
				$("#patrimoni_net_esc1").val('NaN');
			}else{
				var num = parseFloat($("#patrimoni_net_esc1").val().replace(',','.'));
				var new_num = $("#patrimoni_net_esc1").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				/** calculam variació ***/
				var actual = parseFloat($("#patrimoni_net_esc0").val().split('.').join('').replace(',','.'));
				if ($("#patrimoni_net_esc0").val().length >0  && $("#patrimoni_net_esc1").val().length >0) {
					if (actual==0) {
						$("#var_patrimoni_net_esc1").val('-');
					}else{
						var variacio = ((num/actual)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_patrimoni_net_esc1").val(final);
					}
				}
			}
		}else{
			$("#var_patrimoni_net_esc1").val('');
		}
	});
	$("#patrimoni_net_esc1").focusin(function() {
		if($("#patrimoni_net_esc1").val().length > 0){
			$("#patrimoni_net_esc1").val(parseFloat($("#patrimoni_net_esc1").val().split('.').join('').replace(',','.')));
		}
	});
	$("#patrimoni_net_esc2").focusout(function() {
		if($("#patrimoni_net_esc2").val().length > 0){
			var num_punts = cuantasVecesAparece($("#patrimoni_net_esc2").val(), '.');
			var num_comes = cuantasVecesAparece($("#patrimoni_net_esc2").val(), ',');
			if (num_punts + num_comes>1){
				$("#patrimoni_net_esc2").val('NaN');
			}else{
				var num = parseFloat($("#patrimoni_net_esc2").val().replace(',','.'));
				var new_num = $("#patrimoni_net_esc2").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				/** calculam variació ***/
				var actual = parseFloat($("#patrimoni_net_esc0").val().split('.').join('').replace(',','.'));
				if ($("#patrimoni_net_esc0").val().length >0  && $("#patrimoni_net_esc2").val().length >0) {
					if (actual==0) {
						$("#var_patrimoni_net_esc2").val('-');
					}else{
						var variacio = ((num/actual)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_patrimoni_net_esc2").val(final);
					}
				}
			}
		}else{
			$("#var_patrimoni_net_esc2").val('');
		}
	});
	$("#patrimoni_net_esc2").focusin(function() {
		if($("#patrimoni_net_esc2").val().length > 0){
			$("#patrimoni_net_esc2").val(parseFloat($("#patrimoni_net_esc2").val().split('.').join('').replace(',','.')));
		}
	});
	$("#patrimoni_net_esc3").focusout(function() {
		if($("#patrimoni_net_esc3").val().length > 0){
			var num_punts = cuantasVecesAparece($("#patrimoni_net_esc3").val(), '.');
			var num_comes = cuantasVecesAparece($("#patrimoni_net_esc3").val(), ',');
			if (num_punts + num_comes>1){
				$("#patrimoni_net_esc3").val('NaN');
			}else{
				var num = parseFloat($("#patrimoni_net_esc3").val().replace(',','.'));
				var new_num = $("#patrimoni_net_esc3").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				/** calculam variació ***/
				var actual = parseFloat($("#patrimoni_net_esc0").val().split('.').join('').replace(',','.'));
				if ($("#patrimoni_net_esc0").val().length >0  && $("#patrimoni_net_esc3").val().length >0) {
					if (actual==0) {
						$("#var_patrimoni_net_esc3").val('-');
					}else{
						var variacio = ((num/actual)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_patrimoni_net_esc3").val(final);
					}
				}
			}
		}else{
			$("#var_patrimoni_net_esc3").val('');
		}
	});
	$("#patrimoni_net_esc3").focusin(function() {
		if($("#patrimoni_net_esc3").val().length > 0){
			$("#patrimoni_net_esc3").val(parseFloat($("#patrimoni_net_esc3").val().split('.').join('').replace(',','.')));
		}
	});
	




	$("#passiu_no_corr_esc0").focusout(function() {
		if($("#passiu_no_corr_esc0").val().length > 0){
			var num_punts = cuantasVecesAparece($("#passiu_no_corr_esc0").val(), '.');
			var num_comes = cuantasVecesAparece($("#passiu_no_corr_esc0").val(), ',');
			if (num_punts + num_comes>1){
				$("#passiu_no_corr_esc0").val('NaN');
			}else{
				var num = parseFloat($("#passiu_no_corr_esc0").val().replace(',','.'));
				var new_num = $("#passiu_no_corr_esc0").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				if ($("#passiu_no_corr_esc0").val().length >0  && $("#passiu_no_corr_esc1").val().length >0) {
					if (num==0) {
						$("#var_passiu_no_corr_esc1").val('-');
					}else{
						var esc = parseFloat($("#passiu_no_corr_esc1").val().split('.').join('').replace(',','.'));
						var variacio = ((esc/num)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_passiu_no_corr_esc1").val(final);
					}
				}
				if ($("#passiu_no_corr_esc0").val().length >0  && $("#passiu_no_corr_esc2").val().length >0) {
					if (num==0) {
						$("#var_passiu_no_corr_esc2").val('-');
					}else{
						var esc = parseFloat($("#passiu_no_corr_esc2").val().split('.').join('').replace(',','.'));
						var variacio = ((esc/num)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_passiu_no_corr_esc2").val(final);
					}
				}
				if ($("#passiu_no_corr_esc0").val().length >0  && $("#passiu_no_corr_esc3").val().length >0) {
					if (num==0) {
						$("#var_passiu_no_corr_esc3").val('-');
					}else{
						var esc = parseFloat($("#passiu_no_corr_esc3").val().split('.').join('').replace(',','.'));
						var variacio = ((esc/num)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_passiu_no_corr_esc3").val(final);
					}
				}
			}
		}else{
			$("#var_passiu_no_corr_esc1").val('');
			$("#var_passiu_no_corr_esc2").val('');
			$("#var_passiu_no_corr_esc3").val('');
		}
	});
	$("#passiu_no_corr_esc0").focusin(function() {
		if($("#passiu_no_corr_esc0").val().length > 0){
			$("#passiu_no_corr_esc0").val(parseFloat($("#passiu_no_corr_esc0").val().split('.').join('').replace(',','.')));
		}
	});
	$("#passiu_no_corr_esc1").focusout(function() {
		if($("#passiu_no_corr_esc1").val().length > 0){
			var num_punts = cuantasVecesAparece($("#passiu_no_corr_esc1").val(), '.');
			var num_comes = cuantasVecesAparece($("#passiu_no_corr_esc1").val(), ',');
			if (num_punts + num_comes>1){
				$("#passiu_no_corr_esc1").val('NaN');
			}else{
				var num = parseFloat($("#passiu_no_corr_esc1").val().replace(',','.'));
				var new_num = $("#passiu_no_corr_esc1").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				/** calculam variació ***/
				var actual = parseFloat($("#passiu_no_corr_esc0").val().split('.').join('').replace(',','.'));
				if ($("#passiu_no_corr_esc0").val().length >0  && $("#passiu_no_corr_esc1").val().length >0) {
					if (actual==0) {
						$("#var_passiu_no_corr_esc1").val('-');
					}else{
						var variacio = ((num/actual)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_passiu_no_corr_esc1").val(final);
					}
				}
			}
		}else{
			$("#var_passiu_no_corr_esc1").val('');
		}
	});
	$("#passiu_no_corr_esc1").focusin(function() {
		if($("#passiu_no_corr_esc1").val().length > 0){
			$("#passiu_no_corr_esc1").val(parseFloat($("#passiu_no_corr_esc1").val().split('.').join('').replace(',','.')));
		}
	});
	$("#passiu_no_corr_esc2").focusout(function() {
		if($("#passiu_no_corr_esc2").val().length > 0){
			var num_punts = cuantasVecesAparece($("#passiu_no_corr_esc2").val(), '.');
			var num_comes = cuantasVecesAparece($("#passiu_no_corr_esc2").val(), ',');
			if (num_punts + num_comes>1){
				$("#passiu_no_corr_esc2").val('NaN');
			}else{
				var num = parseFloat($("#passiu_no_corr_esc2").val().replace(',','.'));
				var new_num = $("#passiu_no_corr_esc2").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				/** calculam variació ***/
				var actual = parseFloat($("#passiu_no_corr_esc0").val().split('.').join('').replace(',','.'));
				if ($("#passiu_no_corr_esc0").val().length >0  && $("#passiu_no_corr_esc2").val().length >0) {
					if (actual==0) {
						$("#var_passiu_no_corr_esc2").val('-');
					}else{
						var variacio = ((num/actual)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_passiu_no_corr_esc2").val(final);
					}
				}
			}
		}else{
			$("#var_passiu_no_corr_esc2").val('');
		}
	});
	$("#passiu_no_corr_esc2").focusin(function() {
		if($("#passiu_no_corr_esc2").val().length > 0){
			$("#passiu_no_corr_esc2").val(parseFloat($("#passiu_no_corr_esc2").val().split('.').join('').replace(',','.')));
		}
	});
	$("#passiu_no_corr_esc3").focusout(function() {
		if($("#passiu_no_corr_esc3").val().length > 0){
			var num_punts = cuantasVecesAparece($("#passiu_no_corr_esc3").val(), '.');
			var num_comes = cuantasVecesAparece($("#passiu_no_corr_esc3").val(), ',');
			if (num_punts + num_comes>1){
				$("#passiu_no_corr_esc3").val('NaN');
			}else{
				var num = parseFloat($("#passiu_no_corr_esc3").val().replace(',','.'));
				var new_num = $("#passiu_no_corr_esc3").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				/** calculam variació ***/
				var actual = parseFloat($("#passiu_no_corr_esc0").val().split('.').join('').replace(',','.'));
				if ($("#passiu_no_corr_esc0").val().length >0  && $("#passiu_no_corr_esc3").val().length >0) {
					if (actual==0) {
						$("#var_passiu_no_corr_esc3").val('-');
					}else{
						var variacio = ((num/actual)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_passiu_no_corr_esc3").val(final);
					}
				}
			}
		}else{
			$("#var_passiu_no_corr_esc3").val('');
		}
	});
	$("#passiu_no_corr_esc3").focusin(function() {
		if($("#passiu_no_corr_esc3").val().length > 0){
			$("#passiu_no_corr_esc3").val(parseFloat($("#passiu_no_corr_esc3").val().split('.').join('').replace(',','.')));
		}
	});
	




	$("#passiu_corr_esc0").focusout(function() {
		if($("#passiu_corr_esc0").val().length > 0){
			var num_punts = cuantasVecesAparece($("#passiu_corr_esc0").val(), '.');
			var num_comes = cuantasVecesAparece($("#passiu_corr_esc0").val(), ',');
			if (num_punts + num_comes>1){
				$("#passiu_corr_esc0").val('NaN');
			}else{
				var num = parseFloat($("#passiu_corr_esc0").val().replace(',','.'));
				var new_num = $("#passiu_corr_esc0").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				if ($("#passiu_corr_esc0").val().length >0  && $("#passiu_corr_esc1").val().length >0) {
					if (num==0) {
						$("#var_passiu_corr_esc1").val('-');
					}else{
						var esc = parseFloat($("#passiu_corr_esc1").val().split('.').join('').replace(',','.'));
						var variacio = ((esc/num)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_passiu_corr_esc1").val(final);
					}
				}
				if ($("#passiu_corr_esc0").val().length >0  && $("#passiu_corr_esc2").val().length >0) {
					if (num==0) {
						$("#var_passiu_corr_esc2").val('-');
					}else{
						var esc = parseFloat($("#passiu_corr_esc2").val().split('.').join('').replace(',','.'));
						var variacio = ((esc/num)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_passiu_corr_esc2").val(final);
					}
				}
				if ($("#passiu_corr_esc0").val().length >0  && $("#passiu_corr_esc3").val().length >0) {
					if (num==0) {
						$("#var_passiu_corr_esc3").val('-');
					}else{
						var esc = parseFloat($("#passiu_corr_esc3").val().split('.').join('').replace(',','.'));
						var variacio = ((esc/num)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_passiu_corr_esc3").val(final);
					}
				}
			}
		}else{
			$("#var_passiu_corr_esc1").val('');
			$("#var_passiu_corr_esc2").val('');
			$("#var_passiu_corr_esc3").val('');
		}
	});
	$("#passiu_corr_esc0").focusin(function() {
		if($("#passiu_corr_esc0").val().length > 0){
			$("#passiu_corr_esc0").val(parseFloat($("#passiu_corr_esc0").val().split('.').join('').replace(',','.')));
		}
	});
	$("#passiu_corr_esc1").focusout(function() {
		if($("#passiu_corr_esc1").val().length > 0){
			var num_punts = cuantasVecesAparece($("#passiu_corr_esc1").val(), '.');
			var num_comes = cuantasVecesAparece($("#passiu_corr_esc1").val(), ',');
			if (num_punts + num_comes>1){
				$("#passiu_corr_esc1").val('NaN');
			}else{
				var num = parseFloat($("#passiu_corr_esc1").val().replace(',','.'));
				var new_num = $("#passiu_corr_esc1").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				/** calculam variació ***/
				var actual = parseFloat($("#passiu_corr_esc0").val().split('.').join('').replace(',','.'));
				if ($("#passiu_corr_esc0").val().length >0  && $("#passiu_corr_esc1").val().length >0) {
					if (actual==0) {
						$("#var_passiu_corr_esc1").val('-');
					}else{
						var variacio = ((num/actual)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_passiu_corr_esc1").val(final);
					}
				}
			}
		}else{
			$("#var_passiu_corr_esc1").val('');
		}
	});
	$("#passiu_corr_esc1").focusin(function() {
		if($("#passiu_corr_esc1").val().length > 0){
			$("#passiu_corr_esc1").val(parseFloat($("#passiu_corr_esc1").val().split('.').join('').replace(',','.')));
		}
	});
	$("#passiu_corr_esc2").focusout(function() {
		if($("#passiu_corr_esc2").val().length > 0){
			var num_punts = cuantasVecesAparece($("#passiu_corr_esc2").val(), '.');
			var num_comes = cuantasVecesAparece($("#passiu_corr_esc2").val(), ',');
			if (num_punts + num_comes>1){
				$("#passiu_corr_esc2").val('NaN');
			}else{
				var num = parseFloat($("#passiu_corr_esc2").val().replace(',','.'));
				var new_num = $("#passiu_corr_esc2").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				/** calculam variació ***/
				var actual = parseFloat($("#passiu_corr_esc0").val().split('.').join('').replace(',','.'));
				if ($("#passiu_corr_esc0").val().length >0  && $("#passiu_corr_esc2").val().length >0) {
					if (actual==0) {
						$("#var_passiu_corr_esc2").val('-');
					}else{
						var variacio = ((num/actual)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_passiu_corr_esc2").val(final);
					}
				}
			}
		}else{
			$("#var_passiu_corr_esc2").val('');
		}
	});
	$("#passiu_corr_esc2").focusin(function() {
		if($("#passiu_corr_esc2").val().length > 0){
			$("#passiu_corr_esc2").val(parseFloat($("#passiu_corr_esc2").val().split('.').join('').replace(',','.')));
		}
	});
	$("#passiu_corr_esc3").focusout(function() {
		if($("#passiu_corr_esc3").val().length > 0){
			var num_punts = cuantasVecesAparece($("#passiu_corr_esc3").val(), '.');
			var num_comes = cuantasVecesAparece($("#passiu_corr_esc3").val(), ',');
			if (num_punts + num_comes>1){
				$("#passiu_corr_esc3").val('NaN');
			}else{
				var num = parseFloat($("#passiu_corr_esc3").val().replace(',','.'));
				var new_num = $("#passiu_corr_esc3").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				/** calculam variació ***/
				var actual = parseFloat($("#passiu_corr_esc0").val().split('.').join('').replace(',','.'));
				if ($("#passiu_corr_esc0").val().length >0  && $("#passiu_corr_esc3").val().length >0) {
					if (actual==0) {
						$("#var_passiu_corr_esc3").val('-');
					}else{
						var variacio = ((num/actual)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_passiu_corr_esc3").val(final);
					}
				}
			}
		}else{
			$("#var_passiu_corr_esc3").val('');
		}
	});
	$("#passiu_corr_esc3").focusin(function() {
		if($("#passiu_corr_esc3").val().length > 0){
			$("#passiu_corr_esc3").val(parseFloat($("#passiu_corr_esc3").val().split('.').join('').replace(',','.')));
		}
	});
	




	$("#efectiu_esc0").focusout(function() {
		if($("#efectiu_esc0").val().length > 0){
			var num_punts = cuantasVecesAparece($("#efectiu_esc0").val(), '.');
			var num_comes = cuantasVecesAparece($("#efectiu_esc0").val(), ',');
			if (num_punts + num_comes>1){
				$("#efectiu_esc0").val('NaN');
			}else{
				var num = parseFloat($("#efectiu_esc0").val().replace(',','.'));
				var new_num = $("#efectiu_esc0").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				if ($("#efectiu_esc0").val().length >0  && $("#efectiu_esc1").val().length >0) {
					if (num==0) {
						$("#var_efectiu_esc1").val('-');
					}else{
						var esc = parseFloat($("#efectiu_esc1").val().split('.').join('').replace(',','.'));
						var variacio = ((esc/num)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_efectiu_esc1").val(final);
					}
				}
				if ($("#efectiu_esc0").val().length >0  && $("#efectiu_esc2").val().length >0) {
					if (num==0) {
						$("#var_efectiu_esc2").val('-');
					}else{
						var esc = parseFloat($("#efectiu_esc2").val().split('.').join('').replace(',','.'));
						var variacio = ((esc/num)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_efectiu_esc2").val(final);
					}
				}
				if ($("#efectiu_esc0").val().length >0  && $("#efectiu_esc3").val().length >0) {
					if (num==0) {
						$("#var_efectiu_esc3").val('-');
					}else{
						var esc = parseFloat($("#efectiu_esc3").val().split('.').join('').replace(',','.'));
						var variacio = ((esc/num)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_efectiu_esc3").val(final);
					}
				}
			}
		}else{
			$("#var_efectiu_esc1").val('');
			$("#var_efectiu_esc2").val('');
			$("#var_efectiu_esc3").val('');
		}
	});
	$("#efectiu_esc0").focusin(function() {
		if($("#efectiu_esc0").val().length > 0){
			$("#efectiu_esc0").val(parseFloat($("#efectiu_esc0").val().split('.').join('').replace(',','.')));
		}
	});
	$("#efectiu_esc1").focusout(function() {
		if($("#efectiu_esc1").val().length > 0){
			var num_punts = cuantasVecesAparece($("#efectiu_esc1").val(), '.');
			var num_comes = cuantasVecesAparece($("#efectiu_esc1").val(), ',');
			if (num_punts + num_comes>1){
				$("#efectiu_esc1").val('NaN');
			}else{
				var num = parseFloat($("#efectiu_esc1").val().replace(',','.'));
				var new_num = $("#efectiu_esc1").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				/** calculam variació ***/
				var actual = parseFloat($("#efectiu_esc0").val().split('.').join('').replace(',','.'));
				if ($("#efectiu_esc0").val().length >0  && $("#efectiu_esc1").val().length >0) {
					if (actual==0) {
						$("#var_efectiu_esc1").val('-');
					}else{
						var variacio = ((num/actual)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_efectiu_esc1").val(final);
					}
				}
			}
		}else{
			$("#var_efectiu_esc1").val('');
		}
	});
	$("#efectiu_esc1").focusin(function() {
		if($("#efectiu_esc1").val().length > 0){
			$("#efectiu_esc1").val(parseFloat($("#efectiu_esc1").val().split('.').join('').replace(',','.')));
		}
	});
	$("#efectiu_esc2").focusout(function() {
		if($("#efectiu_esc2").val().length > 0){
			var num_punts = cuantasVecesAparece($("#efectiu_esc2").val(), '.');
			var num_comes = cuantasVecesAparece($("#efectiu_esc2").val(), ',');
			if (num_punts + num_comes>1){
				$("#efectiu_esc2").val('NaN');
			}else{
				var num = parseFloat($("#efectiu_esc2").val().replace(',','.'));
				var new_num = $("#efectiu_esc2").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				/** calculam variació ***/
				var actual = parseFloat($("#efectiu_esc0").val().split('.').join('').replace(',','.'));
				if ($("#efectiu_esc0").val().length >0  && $("#efectiu_esc2").val().length >0) {
					if (actual==0) {
						$("#var_efectiu_esc2").val('-');
					}else{
						var variacio = ((num/actual)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_efectiu_esc2").val(final);
					}
				}
			}
		}else{
			$("#var_efectiu_esc2").val('');
		}
	});
	$("#efectiu_esc2").focusin(function() {
		if($("#efectiu_esc2").val().length > 0){
			$("#efectiu_esc2").val(parseFloat($("#efectiu_esc2").val().split('.').join('').replace(',','.')));
		}
	});
	$("#efectiu_esc3").focusout(function() {
		if($("#efectiu_esc3").val().length > 0){
			var num_punts = cuantasVecesAparece($("#efectiu_esc3").val(), '.');
			var num_comes = cuantasVecesAparece($("#efectiu_esc3").val(), ',');
			if (num_punts + num_comes>1){
				$("#efectiu_esc3").val('NaN');
			}else{
				var num = parseFloat($("#efectiu_esc3").val().replace(',','.'));
				var new_num = $("#efectiu_esc3").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				/** calculam variació ***/
				var actual = parseFloat($("#efectiu_esc0").val().split('.').join('').replace(',','.'));
				if ($("#efectiu_esc0").val().length >0  && $("#efectiu_esc3").val().length >0) {
					if (actual==0) {
						$("#var_efectiu_esc3").val('-');
					}else{
						var variacio = ((num/actual)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_efectiu_esc3").val(final);
					}
				}
			}
		}else{
			$("#var_efectiu_esc3").val('');
		}
	});
	$("#efectiu_esc3").focusin(function() {
		if($("#efectiu_esc3").val().length > 0){
			$("#efectiu_esc3").val(parseFloat($("#efectiu_esc3").val().split('.').join('').replace(',','.')));
		}
	});
	




	$("#existencies_esc0").focusout(function() {
		if($("#existencies_esc0").val().length > 0){
			var num_punts = cuantasVecesAparece($("#existencies_esc0").val(), '.');
			var num_comes = cuantasVecesAparece($("#existencies_esc0").val(), ',');
			if (num_punts + num_comes>1){
				$("#existencies_esc0").val('NaN');
			}else{
				var num = parseFloat($("#existencies_esc0").val().replace(',','.'));
				var new_num = $("#existencies_esc0").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				if ($("#existencies_esc0").val().length >0  && $("#existencies_esc1").val().length >0) {
					if (num==0) {
						$("#var_existencies_esc1").val('-');
					}else{
						var esc = parseFloat($("#existencies_esc1").val().split('.').join('').replace(',','.'));
						var variacio = ((esc/num)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_existencies_esc1").val(final);
					}
				}
				if ($("#existencies_esc0").val().length >0  && $("#existencies_esc2").val().length >0) {
					if (num==0) {
						$("#var_existencies_esc2").val('-');
					}else{
						var esc = parseFloat($("#existencies_esc2").val().split('.').join('').replace(',','.'));
						var variacio = ((esc/num)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_existencies_esc2").val(final);
					}
				}
				if ($("#existencies_esc0").val().length >0  && $("#existencies_esc3").val().length >0) {
					if (num==0) {
						$("#var_existencies_esc3").val('-');
					}else{
						var esc = parseFloat($("#existencies_esc3").val().split('.').join('').replace(',','.'));
						var variacio = ((esc/num)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_existencies_esc3").val(final);
					}
				}
			}
		}else{
			$("#var_existencies_esc1").val('');
			$("#var_existencies_esc2").val('');
			$("#var_existencies_esc3").val('');
		}
	});
	$("#existencies_esc0").focusin(function() {
		if($("#existencies_esc0").val().length > 0){
			$("#existencies_esc0").val(parseFloat($("#existencies_esc0").val().split('.').join('').replace(',','.')));
		}
	});
	$("#existencies_esc1").focusout(function() {
		if($("#existencies_esc1").val().length > 0){
			var num_punts = cuantasVecesAparece($("#existencies_esc1").val(), '.');
			var num_comes = cuantasVecesAparece($("#existencies_esc1").val(), ',');
			if (num_punts + num_comes>1){
				$("#existencies_esc1").val('NaN');
			}else{
				var num = parseFloat($("#existencies_esc1").val().replace(',','.'));
				var new_num = $("#existencies_esc1").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				/** calculam variació ***/
				var actual = parseFloat($("#existencies_esc0").val().split('.').join('').replace(',','.'));
				if ($("#existencies_esc0").val().length >0  && $("#existencies_esc1").val().length >0) {
					if (actual==0) {
						$("#var_existencies_esc1").val('-');
					}else{
						var variacio = ((num/actual)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_existencies_esc1").val(final);
					}
				}
			}
		}else{
			$("#var_existencies_esc1").val('');
		}
	});
	$("#existencies_esc1").focusin(function() {
		if($("#existencies_esc1").val().length > 0){
			$("#existencies_esc1").val(parseFloat($("#existencies_esc1").val().split('.').join('').replace(',','.')));
		}
	});
	$("#existencies_esc2").focusout(function() {
		if($("#existencies_esc2").val().length > 0){
			var num_punts = cuantasVecesAparece($("#existencies_esc2").val(), '.');
			var num_comes = cuantasVecesAparece($("#existencies_esc2").val(), ',');
			if (num_punts + num_comes>1){
				$("#existencies_esc2").val('NaN');
			}else{
				var num = parseFloat($("#existencies_esc2").val().replace(',','.'));
				var new_num = $("#existencies_esc2").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				/** calculam variació ***/
				var actual = parseFloat($("#existencies_esc0").val().split('.').join('').replace(',','.'));
				if ($("#existencies_esc0").val().length >0  && $("#existencies_esc2").val().length >0) {
					if (actual==0) {
						$("#var_existencies_esc2").val('-');
					}else{
						var variacio = ((num/actual)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_existencies_esc2").val(final);
					}
				}
			}
		}else{
			$("#var_existencies_esc2").val('');
		}
	});
	$("#existencies_esc2").focusin(function() {
		if($("#existencies_esc2").val().length > 0){
			$("#existencies_esc2").val(parseFloat($("#existencies_esc2").val().split('.').join('').replace(',','.')));
		}
	});
	$("#existencies_esc3").focusout(function() {
		if($("#existencies_esc3").val().length > 0){
			var num_punts = cuantasVecesAparece($("#existencies_esc3").val(), '.');
			var num_comes = cuantasVecesAparece($("#existencies_esc3").val(), ',');
			if (num_punts + num_comes>1){
				$("#existencies_esc3").val('NaN');
			}else{
				var num = parseFloat($("#existencies_esc3").val().replace(',','.'));
				var new_num = $("#existencies_esc3").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				/** calculam variació ***/
				var actual = parseFloat($("#existencies_esc0").val().split('.').join('').replace(',','.'));
				if ($("#existencies_esc0").val().length >0  && $("#existencies_esc3").val().length >0) {
					if (actual==0) {
						$("#var_existencies_esc3").val('-');
					}else{
						var variacio = ((num/actual)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_existencies_esc3").val(final);
					}
				}
			}
		}else{
			$("#var_existencies_esc3").val('');
		}
	});
	$("#existencies_esc3").focusin(function() {
		if($("#existencies_esc3").val().length > 0){
			$("#existencies_esc3").val(parseFloat($("#existencies_esc3").val().split('.').join('').replace(',','.')));
		}
	});
	




	$("#deutors_com_esc0").focusout(function() {
		if($("#deutors_com_esc0").val().length > 0){
			var num_punts = cuantasVecesAparece($("#deutors_com_esc0").val(), '.');
			var num_comes = cuantasVecesAparece($("#deutors_com_esc0").val(), ',');
			if (num_punts + num_comes>1){
				$("#deutors_com_esc0").val('NaN');
			}else{
				var num = parseFloat($("#deutors_com_esc0").val().replace(',','.'));
				var new_num = $("#deutors_com_esc0").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				if ($("#deutors_com_esc0").val().length >0  && $("#deutors_com_esc1").val().length >0) {
					if (num==0) {
						$("#var_deutors_com_esc1").val('-');
					}else{
						var esc = parseFloat($("#deutors_com_esc1").val().split('.').join('').replace(',','.'));
						var variacio = ((esc/num)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_deutors_com_esc1").val(final);
					}
				}
				if ($("#deutors_com_esc0").val().length >0  && $("#deutors_com_esc2").val().length >0) {
					if (num==0) {
						$("#var_deutors_com_esc2").val('-');
					}else{
						var esc = parseFloat($("#deutors_com_esc2").val().split('.').join('').replace(',','.'));
						var variacio = ((esc/num)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_deutors_com_esc2").val(final);
					}
				}
				if ($("#deutors_com_esc0").val().length >0  && $("#deutors_com_esc3").val().length >0) {
					if (num==0) {
						$("#var_deutors_com_esc3").val('-');
					}else{
						var esc = parseFloat($("#deutors_com_esc3").val().split('.').join('').replace(',','.'));
						var variacio = ((esc/num)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_deutors_com_esc3").val(final);
					}
				}
			}
		}else{
			$("#var_deutors_com_esc1").val('');
			$("#var_deutors_com_esc2").val('');
			$("#var_deutors_com_esc3").val('');
		}
	});
	$("#deutors_com_esc0").focusin(function() {
		if($("#deutors_com_esc0").val().length > 0){
			$("#deutors_com_esc0").val(parseFloat($("#deutors_com_esc0").val().split('.').join('').replace(',','.')));
		}
	});
	$("#deutors_com_esc1").focusout(function() {
		if($("#deutors_com_esc1").val().length > 0){
			var num_punts = cuantasVecesAparece($("#deutors_com_esc1").val(), '.');
			var num_comes = cuantasVecesAparece($("#deutors_com_esc1").val(), ',');
			if (num_punts + num_comes>1){
				$("#deutors_com_esc1").val('NaN');
			}else{
				var num = parseFloat($("#deutors_com_esc1").val().replace(',','.'));
				var new_num = $("#deutors_com_esc1").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				/** calculam variació ***/
				var actual = parseFloat($("#deutors_com_esc0").val().split('.').join('').replace(',','.'));
				if ($("#deutors_com_esc0").val().length >0  && $("#deutors_com_esc1").val().length >0) {
					if (actual==0) {
						$("#var_deutors_com_esc1").val('-');
					}else{
						var variacio = ((num/actual)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_deutors_com_esc1").val(final);
					}
				}
			}
		}else{
			$("#var_deutors_com_esc1").val('');
		}
	});
	$("#deutors_com_esc1").focusin(function() {
		if($("#deutors_com_esc1").val().length > 0){
			$("#deutors_com_esc1").val(parseFloat($("#deutors_com_esc1").val().split('.').join('').replace(',','.')));
		}
	});
	$("#deutors_com_esc2").focusout(function() {
		if($("#deutors_com_esc2").val().length > 0){
			var num_punts = cuantasVecesAparece($("#deutors_com_esc2").val(), '.');
			var num_comes = cuantasVecesAparece($("#deutors_com_esc2").val(), ',');
			if (num_punts + num_comes>1){
				$("#deutors_com_esc2").val('NaN');
			}else{
				var num = parseFloat($("#deutors_com_esc2").val().replace(',','.'));
				var new_num = $("#deutors_com_esc2").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				/** calculam variació ***/
				var actual = parseFloat($("#deutors_com_esc0").val().split('.').join('').replace(',','.'));
				if ($("#deutors_com_esc0").val().length >0  && $("#deutors_com_esc2").val().length >0) {
					if (actual==0) {
						$("#var_deutors_com_esc2").val('-');
					}else{
						var variacio = ((num/actual)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_deutors_com_esc2").val(final);
					}
				}
			}
		}else{
			$("#var_deutors_com_esc2").val('');
		}
	});
	$("#deutors_com_esc2").focusin(function() {
		if($("#deutors_com_esc2").val().length > 0){
			$("#deutors_com_esc2").val(parseFloat($("#deutors_com_esc2").val().split('.').join('').replace(',','.')));
		}
	});
	$("#deutors_com_esc3").focusout(function() {
		if($("#deutors_com_esc3").val().length > 0){
			var num_punts = cuantasVecesAparece($("#deutors_com_esc3").val(), '.');
			var num_comes = cuantasVecesAparece($("#deutors_com_esc3").val(), ',');
			if (num_punts + num_comes>1){
				$("#deutors_com_esc3").val('NaN');
			}else{
				var num = parseFloat($("#deutors_com_esc3").val().replace(',','.'));
				var new_num = $("#deutors_com_esc3").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				/** calculam variació ***/
				var actual = parseFloat($("#deutors_com_esc0").val().split('.').join('').replace(',','.'));
				if ($("#deutors_com_esc0").val().length >0  && $("#deutors_com_esc3").val().length >0) {
					if (actual==0) {
						$("#var_deutors_com_esc3").val('-');
					}else{
						var variacio = ((num/actual)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_deutors_com_esc3").val(final);
					}
				}
			}
		}else{
			$("#var_deutors_com_esc3").val('');
		}
	});
	$("#deutors_com_esc3").focusin(function() {
		if($("#deutors_com_esc3").val().length > 0){
			$("#deutors_com_esc3").val(parseFloat($("#deutors_com_esc3").val().split('.').join('').replace(',','.')));
		}
	});
	




	$("#deuta_ord_esc0").focusout(function() {
		if($("#deuta_ord_esc0").val().length > 0){
			var num_punts = cuantasVecesAparece($("#deuta_ord_esc0").val(), '.');
			var num_comes = cuantasVecesAparece($("#deuta_ord_esc0").val(), ',');
			if (num_punts + num_comes>1){
				$("#deuta_ord_esc0").val('NaN');
			}else{
				var num = parseFloat($("#deuta_ord_esc0").val().replace(',','.'));
				var new_num = $("#deuta_ord_esc0").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				if ($("#deuta_ord_esc0").val().length >0  && $("#deuta_ord_esc1").val().length >0) {
					if (num==0) {
						$("#var_deuta_ord_esc1").val('-');
					}else{
						var esc = parseFloat($("#deuta_ord_esc1").val().split('.').join('').replace(',','.'));
						var variacio = ((esc/num)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_deuta_ord_esc1").val(final);
					}
				}
				if ($("#deuta_ord_esc0").val().length >0  && $("#deuta_ord_esc2").val().length >0) {
					if (num==0) {
						$("#var_deuta_ord_esc2").val('-');
					}else{
						var esc = parseFloat($("#deuta_ord_esc2").val().split('.').join('').replace(',','.'));
						var variacio = ((esc/num)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_deuta_ord_esc2").val(final);
					}
				}
				if ($("#deuta_ord_esc0").val().length >0  && $("#deuta_ord_esc3").val().length >0) {
					if (num==0) {
						$("#var_deuta_ord_esc3").val('-');
					}else{
						var esc = parseFloat($("#deuta_ord_esc3").val().split('.').join('').replace(',','.'));
						var variacio = ((esc/num)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_deuta_ord_esc3").val(final);
					}
				}
			}
		}else{
			$("#var_deuta_ord_esc1").val('');
			$("#var_deuta_ord_esc2").val('');
			$("#var_deuta_ord_esc3").val('');
		}
	});
	$("#deuta_ord_esc0").focusin(function() {
		if($("#deuta_ord_esc0").val().length > 0){
			$("#deuta_ord_esc0").val(parseFloat($("#deuta_ord_esc0").val().split('.').join('').replace(',','.')));
		}
	});
	$("#deuta_ord_esc1").focusout(function() {
		if($("#deuta_ord_esc1").val().length > 0){
			var num_punts = cuantasVecesAparece($("#deuta_ord_esc1").val(), '.');
			var num_comes = cuantasVecesAparece($("#deuta_ord_esc1").val(), ',');
			if (num_punts + num_comes>1){
				$("#deuta_ord_esc1").val('NaN');
			}else{
				var num = parseFloat($("#deuta_ord_esc1").val().replace(',','.'));
				var new_num = $("#deuta_ord_esc1").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				/** calculam variació ***/
				var actual = parseFloat($("#deuta_ord_esc0").val().split('.').join('').replace(',','.'));
				if ($("#deuta_ord_esc0").val().length >0  && $("#deuta_ord_esc1").val().length >0) {
					if (actual==0) {
						$("#var_deuta_ord_esc1").val('-');
					}else{
						var variacio = ((num/actual)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_deuta_ord_esc1").val(final);
					}
				}
			}
		}else{
			$("#var_deuta_ord_esc1").val('');
		}
	});
	$("#deuta_ord_esc1").focusin(function() {
		if($("#deuta_ord_esc1").val().length > 0){
			$("#deuta_ord_esc1").val(parseFloat($("#deuta_ord_esc1").val().split('.').join('').replace(',','.')));
		}
	});
	$("#deuta_ord_esc2").focusout(function() {
		if($("#deuta_ord_esc2").val().length > 0){
			var num_punts = cuantasVecesAparece($("#deuta_ord_esc2").val(), '.');
			var num_comes = cuantasVecesAparece($("#deuta_ord_esc2").val(), ',');
			if (num_punts + num_comes>1){
				$("#deuta_ord_esc2").val('NaN');
			}else{
				var num = parseFloat($("#deuta_ord_esc2").val().replace(',','.'));
				var new_num = $("#deuta_ord_esc2").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				/** calculam variació ***/
				var actual = parseFloat($("#deuta_ord_esc0").val().split('.').join('').replace(',','.'));
				if ($("#deuta_ord_esc0").val().length >0  && $("#deuta_ord_esc2").val().length >0) {
					if (actual==0) {
						$("#var_deuta_ord_esc2").val('-');
					}else{
						var variacio = ((num/actual)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_deuta_ord_esc2").val(final);
					}
				}
			}
		}else{
			$("#var_deuta_ord_esc2").val('');
		}
	});
	$("#deuta_ord_esc2").focusin(function() {
		if($("#deuta_ord_esc2").val().length > 0){
			$("#deuta_ord_esc2").val(parseFloat($("#deuta_ord_esc2").val().split('.').join('').replace(',','.')));
		}
	});
	$("#deuta_ord_esc3").focusout(function() {
		if($("#deuta_ord_esc3").val().length > 0){
			var num_punts = cuantasVecesAparece($("#deuta_ord_esc3").val(), '.');
			var num_comes = cuantasVecesAparece($("#deuta_ord_esc3").val(), ',');
			if (num_punts + num_comes>1){
				$("#deuta_ord_esc3").val('NaN');
			}else{
				var num = parseFloat($("#deuta_ord_esc3").val().replace(',','.'));
				var new_num = $("#deuta_ord_esc3").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				/** calculam variació ***/
				var actual = parseFloat($("#deuta_ord_esc0").val().split('.').join('').replace(',','.'));
				if ($("#deuta_ord_esc0").val().length >0  && $("#deuta_ord_esc3").val().length >0) {
					if (actual==0) {
						$("#var_deuta_ord_esc3").val('-');
					}else{
						var variacio = ((num/actual)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_deuta_ord_esc3").val(final);
					}
				}
			}
		}else{
			$("#var_deuta_ord_esc3").val('');
		}
	});
	$("#deuta_ord_esc3").focusin(function() {
		if($("#deuta_ord_esc3").val().length > 0){
			$("#deuta_ord_esc3").val(parseFloat($("#deuta_ord_esc3").val().split('.').join('').replace(',','.')));
		}
	});
	




	$("#res_abans_imp_esc0").focusout(function() {
		if($("#res_abans_imp_esc0").val().length > 0){
			var num_punts = cuantasVecesAparece($("#res_abans_imp_esc0").val(), '.');
			var num_comes = cuantasVecesAparece($("#res_abans_imp_esc0").val(), ',');
			if (num_punts + num_comes>1){
				$("#res_abans_imp_esc0").val('NaN');
			}else{
				var num = parseFloat($("#res_abans_imp_esc0").val().replace(',','.'));
				var new_num = $("#res_abans_imp_esc0").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				if ($("#res_abans_imp_esc0").val().length >0  && $("#res_abans_imp_esc1").val().length >0) {
					if (num==0) {
						$("#var_res_abans_imp_esc1").val('-');
					}else{
						var esc = parseFloat($("#res_abans_imp_esc1").val().split('.').join('').replace(',','.'));
						var variacio = ((esc/num)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_res_abans_imp_esc1").val(final);
					}
				}
				if ($("#res_abans_imp_esc0").val().length >0  && $("#res_abans_imp_esc2").val().length >0) {
					if (num==0) {
						$("#var_res_abans_imp_esc2").val('-');
					}else{
						var esc = parseFloat($("#res_abans_imp_esc2").val().split('.').join('').replace(',','.'));
						var variacio = ((esc/num)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_res_abans_imp_esc2").val(final);
					}
				}
				if ($("#res_abans_imp_esc0").val().length >0  && $("#res_abans_imp_esc3").val().length >0) {
					if (num==0) {
						$("#var_res_abans_imp_esc3").val('-');
					}else{
						var esc = parseFloat($("#res_abans_imp_esc3").val().split('.').join('').replace(',','.'));
						var variacio = ((esc/num)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_res_abans_imp_esc3").val(final);
					}
				}
			}
		}else{
			$("#var_res_abans_imp_esc1").val('');
			$("#var_res_abans_imp_esc2").val('');
			$("#var_res_abans_imp_esc3").val('');
		}
	});
	$("#res_abans_imp_esc0").focusin(function() {
		if($("#res_abans_imp_esc0").val().length > 0){
			$("#res_abans_imp_esc0").val(parseFloat($("#res_abans_imp_esc0").val().split('.').join('').replace(',','.')));
		}
	});
	$("#res_abans_imp_esc1").focusout(function() {
		if($("#res_abans_imp_esc1").val().length > 0){
			var num_punts = cuantasVecesAparece($("#res_abans_imp_esc1").val(), '.');
			var num_comes = cuantasVecesAparece($("#res_abans_imp_esc1").val(), ',');
			if (num_punts + num_comes>1){
				$("#res_abans_imp_esc1").val('NaN');
			}else{
				var num = parseFloat($("#res_abans_imp_esc1").val().replace(',','.'));
				var new_num = $("#res_abans_imp_esc1").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				/** calculam variació ***/
				var actual = parseFloat($("#res_abans_imp_esc0").val().split('.').join('').replace(',','.'));
				if ($("#res_abans_imp_esc0").val().length >0  && $("#res_abans_imp_esc1").val().length >0) {
					if (actual==0) {
						$("#var_res_abans_imp_esc1").val('-');
					}else{
						var variacio = ((num/actual)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_res_abans_imp_esc1").val(final);
					}
				}
			}
		}else{
			$("#var_res_abans_imp_esc1").val('');
		}
	});
	$("#res_abans_imp_esc1").focusin(function() {
		if($("#res_abans_imp_esc1").val().length > 0){
			$("#res_abans_imp_esc1").val(parseFloat($("#res_abans_imp_esc1").val().split('.').join('').replace(',','.')));
		}
	});
	$("#res_abans_imp_esc2").focusout(function() {
		if($("#res_abans_imp_esc2").val().length > 0){
			var num_punts = cuantasVecesAparece($("#res_abans_imp_esc2").val(), '.');
			var num_comes = cuantasVecesAparece($("#res_abans_imp_esc2").val(), ',');
			if (num_punts + num_comes>1){
				$("#res_abans_imp_esc2").val('NaN');
			}else{
				var num = parseFloat($("#res_abans_imp_esc2").val().replace(',','.'));
				var new_num = $("#res_abans_imp_esc2").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				/** calculam variació ***/
				var actual = parseFloat($("#res_abans_imp_esc0").val().split('.').join('').replace(',','.'));
				if ($("#res_abans_imp_esc0").val().length >0  && $("#res_abans_imp_esc2").val().length >0) {
					if (actual==0) {
						$("#var_res_abans_imp_esc2").val('-');
					}else{
						var variacio = ((num/actual)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_res_abans_imp_esc2").val(final);
					}
				}
			}
		}else{
			$("#var_res_abans_imp_esc2").val('');
		}
	});
	$("#res_abans_imp_esc2").focusin(function() {
		if($("#res_abans_imp_esc2").val().length > 0){
			$("#res_abans_imp_esc2").val(parseFloat($("#res_abans_imp_esc2").val().split('.').join('').replace(',','.')));
		}
	});
	$("#res_abans_imp_esc3").focusout(function() {
		if($("#res_abans_imp_esc3").val().length > 0){
			var num_punts = cuantasVecesAparece($("#res_abans_imp_esc3").val(), '.');
			var num_comes = cuantasVecesAparece($("#res_abans_imp_esc3").val(), ',');
			if (num_punts + num_comes>1){
				$("#res_abans_imp_esc3").val('NaN');
			}else{
				var num = parseFloat($("#res_abans_imp_esc3").val().replace(',','.'));
				var new_num = $("#res_abans_imp_esc3").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				/** calculam variació ***/
				var actual = parseFloat($("#res_abans_imp_esc0").val().split('.').join('').replace(',','.'));
				if ($("#res_abans_imp_esc0").val().length >0  && $("#res_abans_imp_esc3").val().length >0) {
					if (actual==0) {
						$("#var_res_abans_imp_esc3").val('-');
					}else{
						var variacio = ((num/actual)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_res_abans_imp_esc3").val(final);
					}
				}
			}
		}else{
			$("#var_res_abans_imp_esc3").val('');
		}
	});
	$("#res_abans_imp_esc3").focusin(function() {
		if($("#res_abans_imp_esc3").val().length > 0){
			$("#res_abans_imp_esc3").val(parseFloat($("#res_abans_imp_esc3").val().split('.').join('').replace(',','.')));
		}
	});
	




	$("#desp_finan_esc0").focusout(function() {
		if($("#desp_finan_esc0").val().length > 0){
			var num_punts = cuantasVecesAparece($("#desp_finan_esc0").val(), '.');
			var num_comes = cuantasVecesAparece($("#desp_finan_esc0").val(), ',');
			if (num_punts + num_comes>1){
				$("#desp_finan_esc0").val('NaN');
			}else{
				var num = parseFloat($("#desp_finan_esc0").val().replace(',','.'));
				var new_num = $("#desp_finan_esc0").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				if ($("#desp_finan_esc0").val().length >0  && $("#desp_finan_esc1").val().length >0) {
					if (num==0) {
						$("#var_desp_finan_esc1").val('-');
					}else{
						var esc = parseFloat($("#desp_finan_esc1").val().split('.').join('').replace(',','.'));
						var variacio = ((esc/num)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_desp_finan_esc1").val(final);
					}
				}
				if ($("#desp_finan_esc0").val().length >0  && $("#desp_finan_esc2").val().length >0) {
					if (num==0) {
						$("#var_desp_finan_esc2").val('-');
					}else{
						var esc = parseFloat($("#desp_finan_esc2").val().split('.').join('').replace(',','.'));
						var variacio = ((esc/num)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_desp_finan_esc2").val(final);
					}
				}
				if ($("#desp_finan_esc0").val().length >0  && $("#desp_finan_esc3").val().length >0) {
					if (num==0) {
						$("#var_desp_finan_esc3").val('-');
					}else{
						var esc = parseFloat($("#desp_finan_esc3").val().split('.').join('').replace(',','.'));
						var variacio = ((esc/num)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_desp_finan_esc3").val(final);
					}
				}
			}
		}else{
			$("#var_desp_finan_esc1").val('');
			$("#var_desp_finan_esc2").val('');
			$("#var_desp_finan_esc3").val('');
		}
	});
	$("#desp_finan_esc0").focusin(function() {
		if($("#desp_finan_esc0").val().length > 0){
			$("#desp_finan_esc0").val(parseFloat($("#desp_finan_esc0").val().split('.').join('').replace(',','.')));
		}
	});
	$("#desp_finan_esc1").focusout(function() {
		if($("#desp_finan_esc1").val().length > 0){
			var num_punts = cuantasVecesAparece($("#desp_finan_esc1").val(), '.');
			var num_comes = cuantasVecesAparece($("#desp_finan_esc1").val(), ',');
			if (num_punts + num_comes>1){
				$("#desp_finan_esc1").val('NaN');
			}else{
				var num = parseFloat($("#desp_finan_esc1").val().replace(',','.'));
				var new_num = $("#desp_finan_esc1").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				/** calculam variació ***/
				var actual = parseFloat($("#desp_finan_esc0").val().split('.').join('').replace(',','.'));
				if ($("#desp_finan_esc0").val().length >0  && $("#desp_finan_esc1").val().length >0) {
					if (actual==0) {
						$("#var_desp_finan_esc1").val('-');
					}else{
						var variacio = ((num/actual)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_desp_finan_esc1").val(final);
					}
				}
			}
		}else{
			$("#var_desp_finan_esc1").val('');
		}
	});
	$("#desp_finan_esc1").focusin(function() {
		if($("#desp_finan_esc1").val().length > 0){
			$("#desp_finan_esc1").val(parseFloat($("#desp_finan_esc1").val().split('.').join('').replace(',','.')));
		}
	});
	$("#desp_finan_esc2").focusout(function() {
		if($("#desp_finan_esc2").val().length > 0){
			var num_punts = cuantasVecesAparece($("#desp_finan_esc2").val(), '.');
			var num_comes = cuantasVecesAparece($("#desp_finan_esc2").val(), ',');
			if (num_punts + num_comes>1){
				$("#desp_finan_esc2").val('NaN');
			}else{
				var num = parseFloat($("#desp_finan_esc2").val().replace(',','.'));
				var new_num = $("#desp_finan_esc2").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				/** calculam variació ***/
				var actual = parseFloat($("#desp_finan_esc0").val().split('.').join('').replace(',','.'));
				if ($("#desp_finan_esc0").val().length >0  && $("#desp_finan_esc2").val().length >0) {
					if (actual==0) {
						$("#var_desp_finan_esc2").val('-');
					}else{
						var variacio = ((num/actual)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_desp_finan_esc2").val(final);
					}
				}
			}
		}else{
			$("#var_desp_finan_esc2").val('');
		}
	});
	$("#desp_finan_esc2").focusin(function() {
		if($("#desp_finan_esc2").val().length > 0){
			$("#desp_finan_esc2").val(parseFloat($("#desp_finan_esc2").val().split('.').join('').replace(',','.')));
		}
	});
	$("#desp_finan_esc3").focusout(function() {
		if($("#desp_finan_esc3").val().length > 0){
			var num_punts = cuantasVecesAparece($("#desp_finan_esc3").val(), '.');
			var num_comes = cuantasVecesAparece($("#desp_finan_esc3").val(), ',');
			if (num_punts + num_comes>1){
				$("#desp_finan_esc3").val('NaN');
			}else{
				var num = parseFloat($("#desp_finan_esc3").val().replace(',','.'));
				var new_num = $("#desp_finan_esc3").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				/** calculam variació ***/
				var actual = parseFloat($("#desp_finan_esc0").val().split('.').join('').replace(',','.'));
				if ($("#desp_finan_esc0").val().length >0  && $("#desp_finan_esc3").val().length >0) {
					if (actual==0) {
						$("#var_desp_finan_esc3").val('-');
					}else{
						var variacio = ((num/actual)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_desp_finan_esc3").val(final);
					}
				}
			}
		}else{
			$("#var_desp_finan_esc3").val('');
		}
	});
	$("#desp_finan_esc3").focusin(function() {
		if($("#desp_finan_esc3").val().length > 0){
			$("#desp_finan_esc3").val(parseFloat($("#desp_finan_esc3").val().split('.').join('').replace(',','.')));
		}
	});
	




	$("#ebit_esc0").focusout(function() {
		if($("#ebit_esc0").val().length > 0){
			var num = parseFloat($("#ebit_esc0").val().replace(',','.'));
			var new_num = $("#ebit_esc0").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
			if ($("#ebit_esc0").val().length >0  && $("#ebit_esc1").val().length >0) {
				var esc = parseFloat($("#ebit_esc1").val().split('.').join('').replace(',','.'));
				var variacio = esc - num;
				var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+' pp';
				$("#var_ebit_esc1").val(final);
			}
			if ($("#ebit_esc0").val().length >0  && $("#ebit_esc2").val().length >0) {
				var esc = parseFloat($("#ebit_esc2").val().split('.').join('').replace(',','.'));
				var variacio = esc - num;
				var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+' pp';
				$("#var_ebit_esc2").val(final);
			}
			if ($("#ebit_esc0").val().length >0  && $("#ebit_esc3").val().length >0) {
				var esc = parseFloat($("#ebit_esc3").val().split('.').join('').replace(',','.'));
				var variacio = esc - num;
				var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+' pp';
				$("#var_ebit_esc3").val(final);
			}
		}else{
			$("#var_ebit_esc1").val('');
			$("#var_ebit_esc2").val('');
			$("#var_ebit_esc3").val('');
		}
	});
	$("#ebit_esc0").focusin(function() {
		if($("#ebit_esc0").val().length > 0){
			$("#ebit_esc0").val(parseFloat($("#ebit_esc0").val().split('.').join('').replace(',','.')));
		}
	});
	$("#ebit_esc1").focusout(function() {
		if($("#ebit_esc1").val().length > 0){
			var num = parseFloat($("#ebit_esc1").val().replace(',','.'));
			var new_num = $("#ebit_esc1").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
			/** calculam variació ***/
			var actual = parseFloat($("#ebit_esc0").val().split('.').join('').replace(',','.'));
			if ($("#ebit_esc0").val().length >0  && $("#ebit_esc1").val().length >0) {
				var variacio = num - actual;
				var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+' pp';
				$("#var_ebit_esc1").val(final);
			}
		}else{
			$("#var_ebit_esc1").val('');
		}
	});
	$("#ebit_esc1").focusin(function() {
		if($("#ebit_esc1").val().length > 0){
			$("#ebit_esc1").val(parseFloat($("#ebit_esc1").val().split('.').join('').replace(',','.')));
		}
	});
	$("#ebit_esc2").focusout(function() {
		if($("#ebit_esc2").val().length > 0){
			var num = parseFloat($("#ebit_esc2").val().replace(',','.'));
			var new_num = $("#ebit_esc2").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
			/** calculam variació ***/
			var actual = parseFloat($("#ebit_esc0").val().split('.').join('').replace(',','.'));
			if ($("#ebit_esc0").val().length >0  && $("#ebit_esc2").val().length >0) {
				var variacio = num - actual;
				var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+' pp';
				$("#var_ebit_esc2").val(final);
			}
		}else{
			$("#var_ebit_esc2").val('');
		}
	});
	$("#ebit_esc2").focusin(function() {
		if($("#ebit_esc2").val().length > 0){
			$("#ebit_esc2").val(parseFloat($("#ebit_esc2").val().split('.').join('').replace(',','.')));
		}
	});
	$("#ebit_esc3").focusout(function() {
		if($("#ebit_esc3").val().length > 0){
			var num = parseFloat($("#ebit_esc3").val().replace(',','.'));
			var new_num = $("#ebit_esc3").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
			/** calculam variació ***/
			var actual = parseFloat($("#ebit_esc0").val().split('.').join('').replace(',','.'));
			if ($("#ebit_esc0").val().length >0  && $("#ebit_esc3").val().length >0) {
				var variacio = num - actual;
				var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+' pp';
				$("#var_ebit_esc3").val(final);
			}
		}else{
			$("#var_ebit_esc3").val('');
		}
	});
	$("#ebit_esc3").focusin(function() {
		if($("#ebit_esc3").val().length > 0){
			$("#ebit_esc3").val(parseFloat($("#ebit_esc3").val().split('.').join('').replace(',','.')));
		}
	});
	




	$("#xifra_neg_esc0").focusout(function() {
		if($("#xifra_neg_esc0").val().length > 0){
			var num_punts = cuantasVecesAparece($("#xifra_neg_esc0").val(), '.');
			var num_comes = cuantasVecesAparece($("#xifra_neg_esc0").val(), ',');
			if (num_punts + num_comes>1){
				$("#xifra_neg_esc0").val('NaN');
			}else{
				var num = parseFloat($("#xifra_neg_esc0").val().replace(',','.'));
				var new_num = $("#xifra_neg_esc0").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				if ($("#xifra_neg_esc0").val().length >0  && $("#xifra_neg_esc1").val().length >0) {
					if (num==0) {
						$("#var_xifra_neg_esc1").val('-');
					}else{
						var esc = parseFloat($("#xifra_neg_esc1").val().split('.').join('').replace(',','.'));
						var variacio = ((esc/num)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_xifra_neg_esc1").val(final);
					}
				}
				if ($("#xifra_neg_esc0").val().length >0  && $("#xifra_neg_esc2").val().length >0) {
					if (num==0) {
						$("#var_xifra_neg_esc2").val('-');
					}else{
						var esc = parseFloat($("#xifra_neg_esc2").val().split('.').join('').replace(',','.'));
						var variacio = ((esc/num)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_xifra_neg_esc2").val(final);
					}
				}
				if ($("#xifra_neg_esc0").val().length >0  && $("#xifra_neg_esc3").val().length >0) {
					if (num==0) {
						$("#var_xifra_neg_esc3").val('-');
					}else{
						var esc = parseFloat($("#xifra_neg_esc3").val().split('.').join('').replace(',','.'));
						var variacio = ((esc/num)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_xifra_neg_esc3").val(final);
					}
				}
			}
		}else{
			$("#var_xifra_neg_esc1").val('');
			$("#var_xifra_neg_esc2").val('');
			$("#var_xifra_neg_esc3").val('');
		}
	});
	$("#xifra_neg_esc0").focusin(function() {
		if($("#xifra_neg_esc0").val().length > 0){
			$("#xifra_neg_esc0").val(parseFloat($("#xifra_neg_esc0").val().split('.').join('').replace(',','.')));
		}
	});
	$("#xifra_neg_esc1").focusout(function() {
		if($("#xifra_neg_esc1").val().length > 0){
			var num_punts = cuantasVecesAparece($("#xifra_neg_esc1").val(), '.');
			var num_comes = cuantasVecesAparece($("#xifra_neg_esc1").val(), ',');
			if (num_punts + num_comes>1){
				$("#xifra_neg_esc1").val('NaN');
			}else{
				var num = parseFloat($("#xifra_neg_esc1").val().replace(',','.'));
				var new_num = $("#xifra_neg_esc1").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				/** calculam variació ***/
				var actual = parseFloat($("#xifra_neg_esc0").val().split('.').join('').replace(',','.'));
				if ($("#xifra_neg_esc0").val().length >0  && $("#xifra_neg_esc1").val().length >0) {
					if (actual==0) {
						$("#var_xifra_neg_esc1").val('-');
					}else{
						var variacio = ((num/actual)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_xifra_neg_esc1").val(final);
					}
				}
			}
		}else{
			$("#var_xifra_neg_esc1").val('');
		}
	});
	$("#xifra_neg_esc1").focusin(function() {
		if($("#xifra_neg_esc1").val().length > 0){
			$("#xifra_neg_esc1").val(parseFloat($("#xifra_neg_esc1").val().split('.').join('').replace(',','.')));
		}
	});
	$("#xifra_neg_esc2").focusout(function() {
		if($("#xifra_neg_esc2").val().length > 0){
			var num_punts = cuantasVecesAparece($("#xifra_neg_esc2").val(), '.');
			var num_comes = cuantasVecesAparece($("#xifra_neg_esc2").val(), ',');
			if (num_punts + num_comes>1){
				$("#xifra_neg_esc2").val('NaN');
			}else{
				var num = parseFloat($("#xifra_neg_esc2").val().replace(',','.'));
				var new_num = $("#xifra_neg_esc2").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				/** calculam variació ***/
				var actual = parseFloat($("#xifra_neg_esc0").val().split('.').join('').replace(',','.'));
				if ($("#xifra_neg_esc0").val().length >0  && $("#xifra_neg_esc2").val().length >0) {
					if (actual==0) {
						$("#var_xifra_neg_esc2").val('-');
					}else{
						var variacio = ((num/actual)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_xifra_neg_esc2").val(final);
					}
				}
			}
		}else{
			$("#var_xifra_neg_esc2").val('');
		}
	});
	$("#xifra_neg_esc2").focusin(function() {
		if($("#xifra_neg_esc2").val().length > 0){
			$("#xifra_neg_esc2").val(parseFloat($("#xifra_neg_esc2").val().split('.').join('').replace(',','.')));
		}
	});
	$("#xifra_neg_esc3").focusout(function() {
		if($("#xifra_neg_esc3").val().length > 0){
			var num_punts = cuantasVecesAparece($("#xifra_neg_esc3").val(), '.');
			var num_comes = cuantasVecesAparece($("#xifra_neg_esc3").val(), ',');
			if (num_punts + num_comes>1){
				$("#xifra_neg_esc3").val('NaN');
			}else{
				var num = parseFloat($("#xifra_neg_esc3").val().replace(',','.'));
				var new_num = $("#xifra_neg_esc3").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				/** calculam variació ***/
				var actual = parseFloat($("#xifra_neg_esc0").val().split('.').join('').replace(',','.'));
				if ($("#xifra_neg_esc0").val().length >0  && $("#xifra_neg_esc3").val().length >0) {
					if (actual==0) {
						$("#var_xifra_neg_esc3").val('-');
					}else{
						var variacio = ((num/actual)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_xifra_neg_esc3").val(final);
					}
				}
			}
		}else{
			$("#var_xifra_neg_esc3").val('');
		}
	});
	$("#xifra_neg_esc3").focusin(function() {
		if($("#xifra_neg_esc3").val().length > 0){
			$("#xifra_neg_esc3").val(parseFloat($("#xifra_neg_esc3").val().split('.').join('').replace(',','.')));
		}
	});
	




	$("#xifra_neg_var_esc0").focusout(function() {
		if($("#xifra_neg_var_esc0").val().length > 0){
			var num = parseFloat($("#xifra_neg_var_esc0").val().replace(',','.'));
			var new_num = $("#xifra_neg_var_esc0").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
			if ($("#xifra_neg_var_esc0").val().length >0  && $("#xifra_neg_var_esc1").val().length >0) {
				var esc = parseFloat($("#xifra_neg_var_esc1").val().split('.').join('').replace(',','.'));
				var variacio = esc - num;
				var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+' pp';
				$("#var_xifra_neg_var_esc1").val(final);
			}
			if ($("#xifra_neg_var_esc0").val().length >0  && $("#xifra_neg_var_esc2").val().length >0) {
				var esc = parseFloat($("#xifra_neg_var_esc2").val().split('.').join('').replace(',','.'));
				var variacio = esc - num;
				var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+' pp';
				$("#var_xifra_neg_var_esc2").val(final);
			}
			if ($("#xifra_neg_var_esc0").val().length >0  && $("#xifra_neg_var_esc3").val().length >0) {
				var esc = parseFloat($("#xifra_neg_var_esc3").val().split('.').join('').replace(',','.'));
				var variacio = esc - num;
				var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+' pp';
				$("#var_xifra_neg_var_esc3").val(final);
			}
		}else{
			$("#var_xifra_neg_var_esc1").val('');
			$("#var_xifra_neg_var_esc2").val('');
			$("#var_xifra_neg_var_esc3").val('');
		}
	});
	$("#xifra_neg_var_esc0").focusin(function() {
		if($("#xifra_neg_var_esc0").val().length > 0){
			$("#xifra_neg_var_esc0").val(parseFloat($("#xifra_neg_var_esc0").val().split('.').join('').replace(',','.')));
		}
	});
	$("#xifra_neg_var_esc1").focusout(function() {
		if($("#xifra_neg_var_esc1").val().length > 0){
			var num = parseFloat($("#xifra_neg_var_esc1").val().replace(',','.'));
			var new_num = $("#xifra_neg_var_esc1").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
			/** calculam variació ***/
			var actual = parseFloat($("#xifra_neg_var_esc0").val().split('.').join('').replace(',','.'));
			if ($("#xifra_neg_var_esc0").val().length >0  && $("#xifra_neg_var_esc1").val().length >0) {
				var variacio = num - actual;
				var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+' pp';
				$("#var_xifra_neg_var_esc1").val(final);
			}
		}else{
			$("#var_xifra_neg_var_esc1").val('');
		}
	});
	$("#xifra_neg_var_esc1").focusin(function() {
		if($("#xifra_neg_var_esc1").val().length > 0){
			$("#xifra_neg_var_esc1").val(parseFloat($("#xifra_neg_var_esc1").val().split('.').join('').replace(',','.')));
		}
	});
	$("#xifra_neg_var_esc2").focusout(function() {
		if($("#xifra_neg_var_esc2").val().length > 0){
			var num = parseFloat($("#xifra_neg_var_esc2").val().replace(',','.'));
			var new_num = $("#xifra_neg_var_esc2").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
			/** calculam variació ***/
			var actual = parseFloat($("#xifra_neg_var_esc0").val().split('.').join('').replace(',','.'));
			if ($("#xifra_neg_var_esc0").val().length >0  && $("#xifra_neg_var_esc2").val().length >0) {
				var variacio = num - actual;
				var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+' pp';
				$("#var_xifra_neg_var_esc2").val(final);
			}
		}else{
			$("#var_xifra_neg_var_esc2").val('');
		}
	});
	$("#xifra_neg_var_esc2").focusin(function() {
		if($("#xifra_neg_var_esc2").val().length > 0){
			$("#xifra_neg_var_esc2").val(parseFloat($("#xifra_neg_var_esc2").val().split('.').join('').replace(',','.')));
		}
	});
	$("#xifra_neg_var_esc3").focusout(function() {
		if($("#xifra_neg_var_esc3").val().length > 0){
			var num = parseFloat($("#xifra_neg_var_esc3").val().replace(',','.'));
			var new_num = $("#xifra_neg_var_esc3").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
			/** calculam variació ***/
			var actual = parseFloat($("#xifra_neg_var_esc0").val().split('.').join('').replace(',','.'));
			if ($("#xifra_neg_var_esc0").val().length >0  && $("#xifra_neg_var_esc3").val().length >0) {
				var variacio = num - actual;
				var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+' pp';
				$("#var_xifra_neg_var_esc3").val(final);
			}
		}else{
			$("#var_xifra_neg_var_esc3").val('');
		}
	});
	$("#xifra_neg_var_esc3").focusin(function() {
		if($("#xifra_neg_var_esc3").val().length > 0){
			$("#xifra_neg_var_esc3").val(parseFloat($("#xifra_neg_var_esc3").val().split('.').join('').replace(',','.')));
		}
	});
	




	$("#cashflow_esc0").focusout(function() {
		if($("#cashflow_esc0").val().length > 0){
			var num_punts = cuantasVecesAparece($("#cashflow_esc0").val(), '.');
			var num_comes = cuantasVecesAparece($("#cashflow_esc0").val(), ',');
			if (num_punts + num_comes>1){
				$("#cashflow_esc0").val('NaN');
			}else{
				var num = parseFloat($("#cashflow_esc0").val().replace(',','.'));
				var new_num = $("#cashflow_esc0").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				if ($("#cashflow_esc0").val().length >0  && $("#cashflow_esc1").val().length >0) {
					if (num==0) {
						$("#var_cashflow_esc1").val('-');
					}else{
						var esc = parseFloat($("#cashflow_esc1").val().split('.').join('').replace(',','.'));
						var variacio = ((esc/num)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_cashflow_esc1").val(final);
					}
				}
				if ($("#cashflow_esc0").val().length >0  && $("#cashflow_esc2").val().length >0) {
					if (num==0) {
						$("#var_cashflow_esc2").val('-');
					}else{
						var esc = parseFloat($("#cashflow_esc2").val().split('.').join('').replace(',','.'));
						var variacio = ((esc/num)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_cashflow_esc2").val(final);
					}
				}
				if ($("#cashflow_esc0").val().length >0  && $("#cashflow_esc3").val().length >0) {
					if (num==0) {
						$("#var_cashflow_esc3").val('-');
					}else{
						var esc = parseFloat($("#cashflow_esc3").val().split('.').join('').replace(',','.'));
						var variacio = ((esc/num)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_cashflow_esc3").val(final);
					}
				}
			}
		}else{
			$("#var_cashflow_esc1").val('');
			$("#var_cashflow_esc2").val('');
			$("#var_cashflow_esc3").val('');
		}
	});
	$("#cashflow_esc0").focusin(function() {
		if($("#cashflow_esc0").val().length > 0){
			$("#cashflow_esc0").val(parseFloat($("#cashflow_esc0").val().split('.').join('').replace(',','.')));
		}
	});
	$("#cashflow_esc1").focusout(function() {
		if($("#cashflow_esc1").val().length > 0){
			var num_punts = cuantasVecesAparece($("#cashflow_esc1").val(), '.');
			var num_comes = cuantasVecesAparece($("#cashflow_esc1").val(), ',');
			if (num_punts + num_comes>1){
				$("#cashflow_esc1").val('NaN');
			}else{
				var num = parseFloat($("#cashflow_esc1").val().replace(',','.'));
				var new_num = $("#cashflow_esc1").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				/** calculam variació ***/
				var actual = parseFloat($("#cashflow_esc0").val().split('.').join('').replace(',','.'));
				if ($("#cashflow_esc0").val().length >0  && $("#cashflow_esc1").val().length >0) {
					if (actual==0) {
						$("#var_cashflow_esc1").val('-');
					}else{
						var variacio = ((num/actual)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_cashflow_esc1").val(final);
					}
				}
			}
		}else{
			$("#var_cashflow_esc1").val('');
		}
	});
	$("#cashflow_esc1").focusin(function() {
		if($("#cashflow_esc1").val().length > 0){
			$("#cashflow_esc1").val(parseFloat($("#cashflow_esc1").val().split('.').join('').replace(',','.')));
		}
	});
	$("#cashflow_esc2").focusout(function() {
		if($("#cashflow_esc2").val().length > 0){
			var num_punts = cuantasVecesAparece($("#cashflow_esc2").val(), '.');
			var num_comes = cuantasVecesAparece($("#cashflow_esc2").val(), ',');
			if (num_punts + num_comes>1){
				$("#cashflow_esc2").val('NaN');
			}else{
				var num = parseFloat($("#cashflow_esc2").val().replace(',','.'));
				var new_num = $("#cashflow_esc2").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				/** calculam variació ***/
				var actual = parseFloat($("#cashflow_esc0").val().split('.').join('').replace(',','.'));
				if ($("#cashflow_esc0").val().length >0  && $("#cashflow_esc2").val().length >0) {
					if (actual==0) {
						$("#var_cashflow_esc2").val('-');
					}else{
						var variacio = ((num/actual)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_cashflow_esc2").val(final);
					}
				}
			}
		}else{
			$("#var_cashflow_esc2").val('');
		}
	});
	$("#cashflow_esc2").focusin(function() {
		if($("#cashflow_esc2").val().length > 0){
			$("#cashflow_esc2").val(parseFloat($("#cashflow_esc2").val().split('.').join('').replace(',','.')));
		}
	});
	$("#cashflow_esc3").focusout(function() {
		if($("#cashflow_esc3").val().length > 0){
			var num_punts = cuantasVecesAparece($("#cashflow_esc3").val(), '.');
			var num_comes = cuantasVecesAparece($("#cashflow_esc3").val(), ',');
			if (num_punts + num_comes>1){
				$("#cashflow_esc3").val('NaN');
			}else{
				var num = parseFloat($("#cashflow_esc3").val().replace(',','.'));
				var new_num = $("#cashflow_esc3").val(punts_milers(num.toFixed(2).toString().replace('.',',')));
				/** calculam variació ***/
				var actual = parseFloat($("#cashflow_esc0").val().split('.').join('').replace(',','.'));
				if ($("#cashflow_esc0").val().length >0  && $("#cashflow_esc3").val().length >0) {
					if (actual==0) {
						$("#var_cashflow_esc3").val('-');
					}else{
						var variacio = ((num/actual)-1) * 100;
						var final = punts_milers(variacio.toFixed(2).toString().replace('.',',')) +''+'%';
						$("#var_cashflow_esc3").val(final);
					}
				}
			}
		}else{
			$("#var_cashflow_esc3").val('');
		}
	});
	$("#cashflow_esc3").focusin(function() {
		if($("#cashflow_esc3").val().length > 0){
			$("#cashflow_esc3").val(parseFloat($("#cashflow_esc3").val().split('.').join('').replace(',','.')));
		}
	});