// JavaScript Document
function cuantasVecesAparece(cadena, caracter){
  var indices = [];
  for(var i = 0; i < cadena.length; i++) {
    if (cadena[i].toLowerCase() === caracter) indices.push(i);
  }
	return indices.length;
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



$(document).ready(function(){
		
		$('input[type="checkbox"]').on('change', function() {
			if (this.name=="bb1_p6_1[]" || this.name=="bb1_p6_2[]" || this.name=="bb1_p6_3[]" || this.name=="bb1_p6_4[]" || this.name=="bb1_p6_5[]" || this.name=="bb1_p6_6[]" || this.name=="bb1_p6_7[]" ||
			   this.name=="bb1_p4_1[]" || this.name=="bb1_p4_2[]" || this.name=="bb1_p4_3[]" || this.name=="bb1_p4_4[]" || this.name=="bb1_p4_5[]" || 
			   this.name=="bb1_p8_1[]" || this.name=="bb1_p8_2[]" || this.name=="bb1_p8_3[]" || this.name=="bb1_p8_4[]" || this.name=="bb1_p8_5[]" || this.name=="bb1_p8_6[]") {
				$('input[name="' + this.name + '"]').not(this).prop('checked', false);
			}
			
			if ($('#bb1_p3_5').prop('checked')){
				$('input[name="bb1_p3_1"]').prop('checked',false);
				$('input[name="bb1_p3_2"]').prop('checked',false);
				$('input[name="bb1_p3_3"]').prop('checked',false);
				$('input[name="bb1_p3_4"]').prop('checked',false);
			}
		});
	
	
		$('input[name="bb1_p10_2"]').on('change', function() {
			if ($('input[name="bb1_p10_2"]').prop('checked')) {
				$('#bb1_p10_1').prop('disabled',true);$('#bb1_p10_1').css('background-color','#efefef');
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