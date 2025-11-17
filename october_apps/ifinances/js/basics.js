// JavaScript Document
$( document ).ready( function () {
	window.parent.document.getElementById('frame').height = '500px';

});

function punts_milers(x) {
		return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
	}
		
	function str_replace(search, position, replace, subject) {

		var f = search, r = replace, s = subject, p = position;
		var ra = r instanceof Array, sa = s instanceof Array, f = [].concat(f), r = [].concat(r), i = (s = [].concat(s)).length;

		while (j = 0, i--) {
			if (s[i]) {
				while (s[p] = s[p].split(f[j]).join(ra ? r[j] || "" : r[0]), ++j in f){};
			}		};

		return sa ? s : s[0];

		}


function valida_nif_cif_nie( a ){
	var temp = a.toUpperCase();
	var cadenadni = "TRWAGMYFPDXBNJZSQVHLCKE";
 
	if( temp!= '' )
	{
		//si no tiene un formato valido devuelve error
		if( ( !/^[A-Z]{1}[0-9]{7}[A-Z0-9]{1}$/.test( temp ) && !/^[T]{1}[A-Z0-9]{8}$/.test( temp ) ) && !/^[0-9]{8}[A-Z]{1}$/.test( temp ) )
		{
			return 0;
		}
 
		//comprobacion de NIFs estandar
		if( /^[0-9]{8}[A-Z]{1}$/.test( temp ) )
		{
			posicion = a.substring( 8,0 ) % 23;
			letra = cadenadni.charAt( posicion );
			var letradni = temp.charAt( 8 );
			if( letra == letradni )
			{
				return 1;
			}
			else
			{
				return -1;
			}
		}
 
 
		//algoritmo para comprobacion de codigos tipo CIF
		suma = parseInt(a.charAt(2))+parseInt(a.charAt(4))+parseInt(a.charAt(6));
 
		for( i = 1; i < 8; i += 2 )
		{
			temp1 = 2 * parseInt( a.charAt( i ) );
			temp1 += '';
			temp1 = temp1.substring(0,1);
			temp2 = 2 * parseInt( a.charAt( i ) );
			temp2 += '';
			temp2 = temp2.substring( 1,2 );
			if( temp2 == '' )
			{
				temp2 = '0';
			}
 
			suma += ( parseInt( temp1 ) + parseInt( temp2 ) );
		}
		suma += '';
		n = 10-(parseInt(suma.substring((suma.length-1), suma.length)));
 
		//comprobacion de NIFs especiales (se calculan como CIFs)
		if( /^[KLM]{1}/.test( temp ) )
		{
			if( a.charAt( 8 ) == String.fromCharCode( 64 + n ) )
			{
				return 1;
			}
			else
			{
				return -1;
			}
		}
 
		//comprobacion de CIFs
		if( /^[ABCDEFGHJNPQRSUVW]{1}/.test( temp ) )
		{
			temp = n + '';
			if( a.charAt( 8 ) == String.fromCharCode( 64 + n ) || a.charAt( 8 ) == parseInt( temp.substring( temp.length-1, temp.length ) ) )
			{
				return 2;
			}
			else
			{
				return -2;
			}
		}
 
			//comprobacion de NIEs
		//T
		if (/^[T]{1}[A-Z0-9]{8}$/.test(temp))
		{
		if (a.charAt(8) == /^[T]{1}[A-Z0-9]{8}$/.test(temp))
		{
		return 3;
		}
		else
		{
		return -3;
		}
		}

		//XYZ
		if (/^[XYZ]{1}/.test(temp))
		{

		temp = temp.replace('X','0')
		temp = temp.replace('Y','1')
		temp = temp.replace('Z','2')
		pos = str_replace(['X', 'Y', 'Z'], 0, ['0','1','2'], temp).substring(0, 8) % 23;

		if (a.charAt(8) == cadenadni.substring(pos, pos + 1))
		{
		return 3;
		}
		else
		{
		return -3;
					}
				}
			}

			return 0;
	}

	function permite(elEvento, permitidos) {
		  // Variables que definen los caracteres permitidos
		  var numeros = "0123456789-,.";
		  var caracteres = " abcdefghijklmnñopqrstuvwxyzABCDEFGHIJKLMNÑOPQRSTUVWXYZ";
		  var numeros_caracteres = numeros + caracteres;
		  var teclas_especiales = [/*8, 37, 39, 46, 9*/];
		  // 8 = BackSpace, 46 = Supr, 37 = flecha izquierda, 39 = flecha derecha


		  // Seleccionar los caracteres a partir del parámetro de la función
		  switch(permitidos) {
			case 'num':
			  permitidos = numeros;
			  break;
			case 'car':
			  permitidos = caracteres;
			  break;
			case 'num_car':
			  permitidos = numeros_caracteres;
			  break;
		  }
		
		  // Obtener la tecla pulsada 
		  var evento = elEvento || window.event;
		  var codigoCaracter = evento.charCode || evento.keyCode;
		  var caracter = String.fromCharCode(codigoCaracter);
			//alert(permitidos);
		  // Comprobar si la tecla pulsada es alguna de las teclas especiales
		  // (teclas de borrado y flechas horizontales)
		  var tecla_especial = false;
		  for(var i in teclas_especiales) {
			if(codigoCaracter == teclas_especiales[i]) {
			  tecla_especial = true;
			  break;
			}
		  }

		  // Comprobar si la tecla pulsada se encuentra en los caracteres permitidos
		  // o si es una tecla especial
		 /*if (caracter==".") {
		  return true;
		 } else {  */
		  return permitidos.indexOf(caracter) != -1 || tecla_especial;
 		//}
}

	
	function show(id) {
		document.getElementById(id).style.visibility = "visible";
	}
	function hide(id) {
		document.getElementById(id).style.visibility = "hidden";
	}



$(document).ready(function(){
			  $(document).mousemove(function(e){
					var y = e.pageY-360;
					var x = e.pageX+0;
				  	if (x>800){
						x=e.pageX-100;
					}
				  	/*if (y>900){
						y = e.pagey-300;
					}*/
					$('.caselles').css('top', y).css('left', x);
				  $('.caselles2').css('top', y).css('left', e.pageX);

			  });
		});
	 
	 /**** FUNCIONS PER EDITAR DESCRIPCIÓ DELS ESCENARIS ****/
	 $(function () {
            //Loop through all Labels with class 'editable'.
            $(".editable").each(function () {
                //Reference the Label.
                var label = $('#esc0_desc');

                //Add a TextBox next to the Label.
                label.after("<input id='llevar' class='width-20' type = 'text' style = 'display:none; border: solid 1px #ffa101; padding:18.5px; border-radius:0px;' />");

                //Reference the TextBox.
                var textbox = $('#llevar');

                //Set the name attribute of the TextBox.
                textbox[0].name = this.id.replace("lbl", "txt");

                //Assign the value of Label to TextBox.
                textbox.val(label.html());

                //When Label is clicked, hide Label and show TextBox.
                $(".editable").click(function () {
                    $('#esc0_desc').hide();
                    $('#esc0_desc').next().show();
                });

                //When focus is lost from TextBox, hide TextBox and show Label.
                textbox.focusout(function () {
                    $('#llevar').hide();
					if (textbox.val()=='') {
						if ($('#idioma').val()=='ca') {
							label.html('Situació de partida');
							textbox.val('Situació de partida');
						}else{
							label.html('Situación de partida');
							textbox.val('Situación de partida');
						}
					}else
						label.html(textbox.val());
                    $('#esc0_desc').show();
                });
            });
	 
	 		//Loop through all Labels with class 'editable'.
            $(".editable1").each(function () {
                //Reference the Label.
                var label = $('#esc1_desc');

                //Add a TextBox next to the Label.
                label.after("<input id='llevar1' class='width-20' type = 'text' style = 'display:none; border: solid 1px #444; padding:18.5px; border-radius:0px;' />");

                //Reference the TextBox.
                var textbox = $('#llevar1');

                //Set the name attribute of the TextBox.
                textbox[0].name = this.id.replace("lbl", "txt");

                //Assign the value of Label to TextBox.
                textbox.val(label.html());

                //When Label is clicked, hide Label and show TextBox.
                $(".editable1").click(function () {
                    $('#esc1_desc').hide();
                    $('#esc1_desc').next().show();
                });

                //When focus is lost from TextBox, hide TextBox and show Label.
                textbox.focusout(function () {
                    $('#llevar1').hide();
					if (textbox.val()=='') {
						if ($('#idioma').val()=='ca') {
							label.html('Escenari 1');
							textbox.val('Escenari 1');
						}else{
							label.html('Escenario 1');
							textbox.val('Escenario 1');
						}
					}else
						label.html(textbox.val());
                    $('#esc1_desc').show();
                });
            });
		 
		 //Loop through all Labels with class 'editable'.
            $(".editable2").each(function () {
                //Reference the Label.
                var label = $('#esc2_desc');

                //Add a TextBox next to the Label.
                label.after("<input id='llevar2' class='width-20' type = 'text' style = 'display:none; border: solid 1px #444; padding:18.5px; border-radius:0px;' />");

                //Reference the TextBox.
                var textbox = $('#llevar2');

                //Set the name attribute of the TextBox.
                textbox[0].name = this.id.replace("lbl", "txt");

                //Assign the value of Label to TextBox.
                textbox.val(label.html());

                //When Label is clicked, hide Label and show TextBox.
                $(".editable2").click(function () {
                    $('#esc2_desc').hide();
                    $('#esc2_desc').next().show();
                });

                //When focus is lost from TextBox, hide TextBox and show Label.
                textbox.focusout(function () {
                    $('#llevar2').hide();
					if (textbox.val()=='') {
						if ($('#idioma').val()=='ca') {
							label.html('Escenari 2');
							textbox.val('Escenari 2');
						}else{
							label.html('Escenario 2');
							textbox.val('Escenario 2');
						}
					}else
						label.html(textbox.val());
                    $('#esc2_desc').show();
                });
            });
		 
		 //Loop through all Labels with class 'editable'.
            $(".editable3").each(function () {
                //Reference the Label.
                var label = $('#esc3_desc');

                //Add a TextBox next to the Label.
                label.after("<input id='llevar3' class='width-20' type = 'text' style = 'display:none; border: solid 1px #444; padding:18.5px; border-radius:0px;' />");

                //Reference the TextBox.
                var textbox = $('#llevar3');

                //Set the name attribute of the TextBox.
                textbox[0].name = this.id.replace("lbl", "txt");

                //Assign the value of Label to TextBox.
                textbox.val(label.html());

                //When Label is clicked, hide Label and show TextBox.
                $(".editable3").click(function () {
                    $('#esc3_desc').hide();
                    $('#esc3_desc').next().show();
                });

                //When focus is lost from TextBox, hide TextBox and show Label.
                textbox.focusout(function () {
                    $('#llevar3').hide();
					if (textbox.val()=='') {
						if ($('#idioma').val()=='ca') {
							label.html('Escenari 3');
							textbox.val('Escenari 3');
						}else{
							label.html('Escenario 3');
							textbox.val('Escenario 3');
						}
					}else
						label.html(textbox.val());
                    $('#esc3_desc').show();
                });
            });
        });
	 
	 $(document).ready(function(){
	 	$("#unitat").change(function() {
			$('#unitat option:selected').text();
			$(".unitat").val($('#unitat option:selected').text());
		});
	});

function ajax_formulari (idioma, postdata) {
	$.ajax({

		type: "POST",
		url: "ajax_calculs.php",
		data: postdata,
		success: function(result) {
			if (result=="ko") alert(result);
			//else document.getElementById("resultats").innerHTML=result;
			//else document.location="ifinances_resultats.php?id_form="+result;
			else {
				if (idioma == 'es')
					document.location.href='ifinances_resultats.php?id_form='+result;
				else
					document.location.href='ifinances_resultats_ca.php?id_form='+result;
			}
		}	
	});

}
function validacio_formulari(idioma) {
	var desc_esc0 = $("#esc0_desc").text();
	var desc_esc1 = $("#esc1_desc").text();
	var desc_esc2 = $("#esc2_desc").text();
	var desc_esc3 = $("#esc3_desc").text();
	var unitats = $("#unitat option:selected").val();
	var actiu_total_esc0 = parseFloat($("#actiu_total_esc0").val().split('.').join('').replace(',','.'));
	var actiu_total_esc1 = parseFloat($("#actiu_total_esc1").val().split('.').join('').replace(',','.'));
	var actiu_total_esc2 = parseFloat($("#actiu_total_esc2").val().split('.').join('').replace(',','.'));
	var actiu_total_esc3 = parseFloat($("#actiu_total_esc3").val().split('.').join('').replace(',','.'));
	var actiu_corr_esc0 = parseFloat($("#actiu_corr_esc0").val().split('.').join('').replace(',','.'));
	var actiu_corr_esc1 = parseFloat($("#actiu_corr_esc1").val().split('.').join('').replace(',','.'));
	var actiu_corr_esc2 = parseFloat($("#actiu_corr_esc2").val().split('.').join('').replace(',','.'));
	var actiu_corr_esc3 = parseFloat($("#actiu_corr_esc3").val().split('.').join('').replace(',','.'));
	var actiu_no_corr_esc0 = parseFloat($("#actiu_no_corr_esc0").val().split('.').join('').replace(',','.'));
	var actiu_no_corr_esc1 = parseFloat($("#actiu_no_corr_esc1").val().split('.').join('').replace(',','.'));
	var actiu_no_corr_esc2 = parseFloat($("#actiu_no_corr_esc2").val().split('.').join('').replace(',','.'));
	var actiu_no_corr_esc3 = parseFloat($("#actiu_no_corr_esc3").val().split('.').join('').replace(',','.'));
	var patrimoni_net_esc0 = parseFloat($("#patrimoni_net_esc0").val().split('.').join('').replace(',','.'));
	var patrimoni_net_esc1 = parseFloat($("#patrimoni_net_esc1").val().split('.').join('').replace(',','.'));
	var patrimoni_net_esc2 = parseFloat($("#patrimoni_net_esc2").val().split('.').join('').replace(',','.'));
	var patrimoni_net_esc3 = parseFloat($("#patrimoni_net_esc3").val().split('.').join('').replace(',','.'));
	var passiu_no_corr_esc0 = parseFloat($("#passiu_no_corr_esc0").val().split('.').join('').replace(',','.'));
	var passiu_no_corr_esc1 = parseFloat($("#passiu_no_corr_esc1").val().split('.').join('').replace(',','.'));
	var passiu_no_corr_esc2 = parseFloat($("#passiu_no_corr_esc2").val().split('.').join('').replace(',','.'));
	var passiu_no_corr_esc3 = parseFloat($("#passiu_no_corr_esc3").val().split('.').join('').replace(',','.'));
	var passiu_corr_esc0 = parseFloat($("#passiu_corr_esc0").val().split('.').join('').replace(',','.'));
	var passiu_corr_esc1 = parseFloat($("#passiu_corr_esc1").val().split('.').join('').replace(',','.'));
	var passiu_corr_esc2 = parseFloat($("#passiu_corr_esc2").val().split('.').join('').replace(',','.'));
	var passiu_corr_esc3 = parseFloat($("#passiu_corr_esc3").val().split('.').join('').replace(',','.'));
	var efectiu_esc0 = parseFloat($("#efectiu_esc0").val().split('.').join('').replace(',','.'));
	var efectiu_esc1 = parseFloat($("#efectiu_esc1").val().split('.').join('').replace(',','.'));
	var efectiu_esc2 = parseFloat($("#efectiu_esc2").val().split('.').join('').replace(',','.'));
	var efectiu_esc3 = parseFloat($("#efectiu_esc3").val().split('.').join('').replace(',','.'));
	var existencies_esc0 = parseFloat($("#existencies_esc0").val().split('.').join('').replace(',','.'));
	var existencies_esc1 = parseFloat($("#existencies_esc1").val().split('.').join('').replace(',','.'));
	var existencies_esc2 = parseFloat($("#existencies_esc2").val().split('.').join('').replace(',','.'));
	var existencies_esc3 = parseFloat($("#existencies_esc3").val().split('.').join('').replace(',','.'));
	var deutors_com_esc0 = parseFloat($("#deutors_com_esc0").val().split('.').join('').replace(',','.'));
	var deutors_com_esc1 = parseFloat($("#deutors_com_esc1").val().split('.').join('').replace(',','.'));
	var deutors_com_esc2 = parseFloat($("#deutors_com_esc2").val().split('.').join('').replace(',','.'));
	var deutors_com_esc3 = parseFloat($("#deutors_com_esc3").val().split('.').join('').replace(',','.'));
	var deuta_ord_esc0 = parseFloat($("#deuta_ord_esc0").val().split('.').join('').replace(',','.'));
	var deuta_ord_esc1 = parseFloat($("#deuta_ord_esc1").val().split('.').join('').replace(',','.'));
	var deuta_ord_esc2 = parseFloat($("#deuta_ord_esc2").val().split('.').join('').replace(',','.'));
	var deuta_ord_esc3 = parseFloat($("#deuta_ord_esc3").val().split('.').join('').replace(',','.'));
	var res_abans_imp_esc0 = parseFloat($("#res_abans_imp_esc0").val().split('.').join('').replace(',','.'));
	var res_abans_imp_esc1 = parseFloat($("#res_abans_imp_esc1").val().split('.').join('').replace(',','.'));
	var res_abans_imp_esc2 = parseFloat($("#res_abans_imp_esc2").val().split('.').join('').replace(',','.'));
	var res_abans_imp_esc3 = parseFloat($("#res_abans_imp_esc3").val().split('.').join('').replace(',','.'));
	var desp_finan_esc0 = parseFloat($("#desp_finan_esc0").val().split('.').join('').replace(',','.'));
	var desp_finan_esc1 = parseFloat($("#desp_finan_esc1").val().split('.').join('').replace(',','.'));
	var desp_finan_esc2 = parseFloat($("#desp_finan_esc2").val().split('.').join('').replace(',','.'));
	var desp_finan_esc3 = parseFloat($("#desp_finan_esc3").val().split('.').join('').replace(',','.'));
	var ebit_esc0 = parseFloat($("#ebit_esc0").val().split('.').join('').replace(',','.'));
	var ebit_esc1 = parseFloat($("#ebit_esc1").val().split('.').join('').replace(',','.'));
	var ebit_esc2 = parseFloat($("#ebit_esc2").val().split('.').join('').replace(',','.'));
	var ebit_esc3 = parseFloat($("#ebit_esc3").val().split('.').join('').replace(',','.'));
	var xifra_neg_esc0 = parseFloat($("#xifra_neg_esc0").val().split('.').join('').replace(',','.'));
	var xifra_neg_esc1 = parseFloat($("#xifra_neg_esc1").val().split('.').join('').replace(',','.'));
	var xifra_neg_esc2 = parseFloat($("#xifra_neg_esc2").val().split('.').join('').replace(',','.'));
	var xifra_neg_esc3 = parseFloat($("#xifra_neg_esc3").val().split('.').join('').replace(',','.'));
	var xifra_neg_var_esc0 = parseFloat($("#xifra_neg_var_esc0").val().split('.').join('').replace(',','.'));
	var xifra_neg_var_esc1 = parseFloat($("#xifra_neg_var_esc1").val().split('.').join('').replace(',','.'));
	var xifra_neg_var_esc2 = parseFloat($("#xifra_neg_var_esc2").val().split('.').join('').replace(',','.'));
	var xifra_neg_var_esc3 = parseFloat($("#xifra_neg_var_esc3").val().split('.').join('').replace(',','.'));
	var cashflow_esc0 = parseFloat($("#cashflow_esc0").val().split('.').join('').replace(',','.'));
	var cashflow_esc1 = parseFloat($("#cashflow_esc1").val().split('.').join('').replace(',','.'));
	var cashflow_esc2 = parseFloat($("#cashflow_esc2").val().split('.').join('').replace(',','.'));
	var cashflow_esc3 = parseFloat($("#cashflow_esc3").val().split('.').join('').replace(',','.'));
	
	if ($("#unitat option:selected").val()==0)
		$("#unitat").css('border', '1px solid red');
	else
		$("#unitat").css('border', '1px solid #ffa101');

	if ($("#actiu_total_esc0").val().length === 0)
		$("#actiu_total_esc0").css('border', '1px solid red');
	else
		$("#actiu_total_esc0").css('border', '1px solid #ffa101');

	if ($("#actiu_no_corr_esc0").val().length === 0)
		$("#actiu_no_corr_esc0").css('border', '1px solid red');
	else
		$("#actiu_no_corr_esc0").css('border', '1px solid #ffa101');

	if ($("#actiu_corr_esc0").val().length === 0)
		$("#actiu_corr_esc0").css('border', '1px solid red');
	else
		$("#actiu_corr_esc0").css('border', '1px solid #ffa101');

	if ($("#patrimoni_net_esc0").val().length === 0)
		$("#patrimoni_net_esc0").css('border', '1px solid red');
	else
		$("#patrimoni_net_esc0").css('border', '1px solid #ffa101');

	if ($("#passiu_no_corr_esc0").val().length === 0)
		$("#passiu_no_corr_esc0").css('border', '1px solid red');
	else
		$("#passiu_no_corr_esc0").css('border', '1px solid #ffa101');

	if ($("#passiu_corr_esc0").val().length === 0)
		$("#passiu_corr_esc0").css('border', '1px solid red');
	else
		$("#passiu_corr_esc0").css('border', '1px solid #ffa101');

	if ($("#efectiu_esc0").val().length === 0)
		$("#efectiu_esc0").css('border', '1px solid red');
	else
		$("#efectiu_esc0").css('border', '1px solid #ffa101');

	if ($("#existencies_esc0").val().length === 0)
		$("#existencies_esc0").css('border', '1px solid red');
	else
		$("#existencies_esc0").css('border', '1px solid #ffa101');

	if ($("#deutors_com_esc0").val().length === 0)
		$("#deutors_com_esc0").css('border', '1px solid red');
	else
		$("#deutors_com_esc0").css('border', '1px solid #ffa101');

	if ($("#deuta_ord_esc0").val().length === 0)
		$("#deuta_ord_esc0").css('border', '1px solid red');
	else
		$("#deuta_ord_esc0").css('border', '1px solid #ffa101');

	if ($("#res_abans_imp_esc0").val().length === 0)
		$("#res_abans_imp_esc0").css('border', '1px solid red');
	else
		$("#res_abans_imp_esc0").css('border', '1px solid #ffa101');

	if ($("#desp_finan_esc0").val().length === 0)
		$("#desp_finan_esc0").css('border', '1px solid red');
	else
		$("#desp_finan_esc0").css('border', '1px solid #ffa101');

	if ($("#ebit_esc0").val().length === 0)
		$("#ebit_esc0").css('border', '1px solid red');
	else
		$("#ebit_esc0").css('border', '1px solid #ffa101');

	if ($("#xifra_neg_esc0").val().length === 0)
		$("#xifra_neg_esc0").css('border', '1px solid red');
	else
		$("#xifra_neg_esc0").css('border', '1px solid #ffa101');

	if ($("#xifra_neg_var_esc0").val().length === 0)
		$("#xifra_neg_var_esc0").css('border', '1px solid red');
	else
		$("#xifra_neg_var_esc0").css('border', '1px solid #ffa101');

	if ($("#cashflow_esc0").val().length === 0)
		$("#cashflow_esc0").css('border', '1px solid red');
	else
		$("#cashflow_esc0").css('border', '1px solid #ffa101');

	if ($("#unitat option:selected").val()==0 || 
	   $("#actiu_total_esc0").val().length === 0 ||
	   $("#actiu_no_corr_esc0").val().length === 0 ||
	   $("#actiu_corr_esc0").val().length === 0 ||
	   $("#patrimoni_net_esc0").val().length === 0 ||
	   $("#passiu_no_corr_esc0").val().length === 0 ||
	   $("#passiu_corr_esc0").val().length === 0 ||
	   $("#efectiu_esc0").val().length === 0 ||
	   $("#existencies_esc0").val().length === 0 ||
	   $("#deutors_com_esc0").val().length === 0 ||
	   $("#deuta_ord_esc0").val().length === 0 ||
	   $("#res_abans_imp_esc0").val().length === 0 ||
	   $("#desp_finan_esc0").val().length === 0 ||
	   $("#ebit_esc0").val().length === 0 ||
	   $("#xifra_neg_esc0").val().length === 0 ||
	   $("#xifra_neg_var_esc0").val().length === 0 ||
	   $("#cashflow_esc0").val().length === 0) {
		if (idioma=='es')	$("#span_errors").text('* Campos obligatorios');
		else $("#span_errors").text('* Camps obligatoris');
		$("#span_errors").show();
		return false;
	}
	if (actiu_total_esc0 == 0) {
		$("#actiu_total_esc0").css('border', '1px solid red');
		if (idioma=='es')	$("#span_errors").text('* El activo total no puede ser cero');
		else $("#span_errors").text('* L\'actiu total no pot ser zero');
		$("#span_errors").show();   
		return false;
	}else{
		$("#actiu_total_esc0").css('border', '1px solid #ffa101');
		$("#span_errors").hide();
	}
	if (actiu_total_esc0 != actiu_corr_esc0+actiu_no_corr_esc0){
		$("#actiu_total_esc0").css('border', '1px solid red');
		$("#actiu_corr_esc0").css('border', '1px solid red');
		$("#actiu_no_corr_esc0").css('border', '1px solid red');
		if (idioma=='es')	$("#span_errors").text('* El activo total no se corresponde con la suma del activo corriente y del activo no corriente');
		else $("#span_errors").text('* L\'actiu total no es correspon amb la suma de l\'actiu corrent i de l\'actiu no corrent');
		$("#span_errors").show();   
		return false;
	}else{
		$("#actiu_total_esc0").css('border', '1px solid #ffa101');
		$("#actiu_corr_esc0").css('border', '1px solid #ffa101');
		$("#actiu_no_corr_esc0").css('border', '1px solid #ffa101');
		$("#span_errors").hide();
	}
	if (actiu_total_esc0 != patrimoni_net_esc0+passiu_corr_esc0+passiu_no_corr_esc0){
		$("#actiu_total_esc0").css('border', '1px solid red');
		$("#patrimoni_net_esc0").css('border', '1px solid red');
		$("#passiu_corr_esc0").css('border', '1px solid red');
		$("#passiu_no_corr_esc0").css('border', '1px solid red');
		if (idioma=='es')	$("#span_errors").text('* El activo total no se corresponde con la suma del patrimonio neto, el pasivo corriente y del pasivo no corriente');
		else $("#span_errors").text('* L\'actiu total no es correspon amb la suma del patrimoni net, el passiu corrent i el passiu no corrent');
		
		$("#span_errors").show();   
		return false;
	}else{
		$("#actiu_total_esc0").css('border', '1px solid #ffa101');
		$("#patrimoni_net_esc0").css('border', '1px solid #ffa101');
		$("#passiu_corr_esc0").css('border', '1px solid #ffa101');
		$("#passiu_no_corr_esc0").css('border', '1px solid #ffa101');
		$("#span_errors").hide();
	}
	if (actiu_corr_esc0 + actiu_no_corr_esc0 != patrimoni_net_esc0+passiu_corr_esc0+passiu_no_corr_esc0){
		$("#actiu_corr_esc0").css('border', '1px solid red');
		$("#actiu_no_corr_esc0").css('border', '1px solid red');
		$("#patrimoni_net_esc0").css('border', '1px solid red');
		$("#passiu_corr_esc0").css('border', '1px solid red');
		$("#passiu_no_corr_esc0").css('border', '1px solid red');
		if (idioma=='es')	$("#span_errors").text('* La suma del activo corriente y el activo no corriente no se corresponde con la suma del patrimonio neto, el pasivo corriente y del pasivo no corriente');
		else $("#span_errors").text('* La suma de l\'actiu corrent i l\'actiu no corrent no es correspon amb la suma del patrimoni net, el passiu corrent i el passiu no corrent');
		
		$("#span_errors").show(); 
		return false;
	}else{
		$("#actiu_corr_esc0").css('border', '1px solid #ffa101');
		$("#actiu_no_corr_esc0").css('border', '1px solid #ffa101');
		$("#patrimoni_net_esc0").css('border', '1px solid #ffa101');
		$("#passiu_corr_esc0").css('border', '1px solid #ffa101');
		$("#passiu_no_corr_esc0").css('border', '1px solid #ffa101');
		$("#span_errors").hide();  
	}
	if ($("#actiu_corr_esc0").val().length>0 && (actiu_corr_esc0 < efectiu_esc0 + existencies_esc0 + deutors_com_esc0)){
		$("#actiu_corr_esc0").css('border', '1px solid red');
		$("#efectiu_esc0").css('border', '1px solid red');
		$("#existencies_esc0").css('border', '1px solid red');
		$("#deutors_com_esc0").css('border', '1px solid red');
		if (idioma=='es')	$("#span_errors").text('* El activo corriente es menor que la suma del efectivo y otros activos líquidos equivalentes, las existencias y de los deudores comerciales y otras cuentas a cobrar');
		else $("#span_errors").text('* L\'actiu corrent és menor que la suma de l\'efectiu i altres actius líquids equivalents, les existències i els deutors comercials i altres comptes a cobrar');
		
		$("#span_errors").show(); 
		return false;
	}else{
		$("#actiu_corr_esc0").css('border', '1px solid #ffa101');
		$("#efectiu_esc0").css('border', '1px solid #ffa101');
		$("#existencies_esc0").css('border', '1px solid #ffa101');
		$("#deutors_com_esc0").css('border', '1px solid #ffa101');
		$("#span_errors").hide();  
	}
	if (deuta_ord_esc0 > passiu_corr_esc0 + passiu_no_corr_esc0){
		$("#deuta_ord_esc0").css('border', '1px solid red');
		$("#passiu_corr_esc0").css('border', '1px solid red');
		$("#passiu_no_corr_esc0").css('border', '1px solid red');
		if (idioma=='es')	$("#span_errors").text('* La deuda ordinaria total es mayor que la suma del pasivo corriente y del pasivo no corriente');
		else $("#span_errors").text('* El deute ordinari total és major que la suma del passiu corrent i del passiu no corrent');
		
		$("#span_errors").show(); 
		return false;
	}else{
		$("#deuta_ord_esc0").css('border', '1px solid #ffa101');
		$("#passiu_corr_esc0").css('border', '1px solid #ffa101');
		$("#passiu_no_corr_esc0").css('border', '1px solid #ffa101');
		$("#span_errors").hide();  
	}
	
	/*escenari 1*/
	if ($("#actiu_total_esc1").val().length > 0 && $("#actiu_corr_esc1").val().length > 0 && $("#actiu_no_corr_esc1").val().length > 0 
		&& (actiu_total_esc1 != actiu_corr_esc1+actiu_no_corr_esc1)){
		$("#actiu_total_esc1").css('border', '1px solid red');
		$("#actiu_corr_esc1").css('border', '1px solid red');
		$("#actiu_no_corr_esc1").css('border', '1px solid red');
		if (idioma=='es')	$("#span_errors").text('* El activo total no se corresponde con la suma del activo corriente y del activo no corriente');
		else $("#span_errors").text('* L\'actiu total no es correspon amb la suma de l\'actiu corrent i de l\'actiu no corrent');
		
		$("#span_errors").show();   
		return false;
	}else{
		$("#actiu_total_esc1").css('border', '1px solid #ffa101');
		$("#actiu_corr_esc1").css('border', '1px solid #ffa101');
		$("#actiu_no_corr_esc1").css('border', '1px solid #ffa101');
		$("#span_errors").hide();
	}
	if ($("#actiu_total_esc1").val().length > 0 && $("#patrimoni_net_esc1").val().length > 0 && $("#passiu_corr_esc1").val().length > 0 && $("#passiu_no_corr_esc1").val().length > 0 &&
		actiu_total_esc1 != patrimoni_net_esc1+passiu_corr_esc1+passiu_no_corr_esc1){
		$("#actiu_total_esc1").css('border', '1px solid red');
		$("#patrimoni_net_esc1").css('border', '1px solid red');
		$("#passiu_corr_esc1").css('border', '1px solid red');
		$("#passiu_no_corr_esc1").css('border', '1px solid red');
		if (idioma=='es')	$("#span_errors").text('* El activo total no se corresponde con la suma del patrimonio neto, el pasivo corriente y del pasivo no corriente');
		else $("#span_errors").text('* L\'actiu total no es correspon amb la suma del patrimoni net, el passiu corrent i el passiu no corrent');
		
		$("#span_errors").show();   
		return false;
	}else{
		$("#actiu_total_esc1").css('border', '1px solid #ffa101');
		$("#patrimoni_net_esc1").css('border', '1px solid #ffa101');
		$("#passiu_corr_esc1").css('border', '1px solid #ffa101');
		$("#passiu_no_corr_esc1").css('border', '1px solid #ffa101');
		$("#span_errors").hide();
	}
	if ($("#actiu_corr_esc1").val().length > 0 && $("#actiu_no_corr_esc1").val().length > 0 && $("#patrimoni_net_esc1").val().length > 0 && $("#passiu_corr_esc1").val().length > 0 && $("#passiu_no_corr_esc1").val().length > 0 && 
		actiu_corr_esc1 + actiu_no_corr_esc1 != patrimoni_net_esc1+passiu_corr_esc1+passiu_no_corr_esc1){
		$("#actiu_corr_esc1").css('border', '1px solid red');
		$("#actiu_no_corr_esc1").css('border', '1px solid red');
		$("#patrimoni_net_esc1").css('border', '1px solid red');
		$("#passiu_corr_esc1").css('border', '1px solid red');
		$("#passiu_no_corr_esc1").css('border', '1px solid red');
		if (idioma=='es')	$("#span_errors").text('* La suma del activo corriente y el activo no corriente no se corresponde con la suma del patrimonio neto, el pasivo corriente y del pasivo no corriente');
		else $("#span_errors").text('* La suma de l\'actiu corrent i de l\'actiu no corrent no es correspon amb la suma del patrimoni net, el passiu corrent i el passiu no corrent');
		
		$("#span_errors").show(); 
		return false;
	}else{
		$("#actiu_corr_esc1").css('border', '1px solid #ffa101');
		$("#actiu_no_corr_esc1").css('border', '1px solid #ffa101');
		$("#patrimoni_net_esc1").css('border', '1px solid #ffa101');
		$("#passiu_corr_esc1").css('border', '1px solid #ffa101');
		$("#passiu_no_corr_esc1").css('border', '1px solid #ffa101');
		$("#span_errors").hide();  
	}
	var actiu_corr_esc1_compr = ($("#actiu_corr_esc1").val().length== 0 ? 0 : actiu_corr_esc1);
	var efectiu_esc1_compr = ($("#efectiu_esc1").val().length== 0 ? 0 : efectiu_esc1);
	var existencies_esc1_compr = ($("#existencies_esc1").val().length== 0 ? 0 : existencies_esc1);
	var deutors_com_esc1_compr = ($("#deutors_com_esc1").val().length== 0 ? 0 : deutors_com_esc1);
	
	if ($("#actiu_corr_esc1").val().length>0 && actiu_corr_esc1_compr < efectiu_esc1_compr + existencies_esc1_compr + deutors_com_esc1_compr){
		$("#actiu_corr_esc1").css('border', '1px solid red');
		$("#efectiu_esc1").css('border', '1px solid red');
		$("#existencies_esc1").css('border', '1px solid red');
		$("#deutors_com_esc1").css('border', '1px solid red');
		if (idioma=='es')	$("#span_errors").text('* El activo corriente es menor que la suma del efectivo y otros activos líquidos equivalentes, las existencias y de deudores comerciales y otras cuentas a cobrar');
		else $("#span_errors").text('* L\'actiu corrent és menor que la suma de l\'efectiu i altres actius líquids equivalents, les existències i els deutors comercials i altres comptes a cobrar');
		
		$("#span_errors").show(); 
		return false;
	}else{
		$("#actiu_corr_esc1").css('border', '1px solid #ffa101');
		$("#efectiu_esc1").css('border', '1px solid #ffa101');
		$("#existencies_esc1").css('border', '1px solid #ffa101');
		$("#deutors_com_esc1").css('border', '1px solid #ffa101');
		$("#span_errors").hide();  
	}
	if (deuta_ord_esc1 > passiu_corr_esc1 + passiu_no_corr_esc1){
		$("#deuta_ord_esc1").css('border', '1px solid red');
		$("#passiu_corr_esc1").css('border', '1px solid red');
		$("#passiu_no_corr_esc1").css('border', '1px solid red');
		if (idioma=='es')	$("#span_errors").text('* La deuda ordinaria total es mayor que la suma del pasivo corriente y del pasivo no corriente');
		else $("#span_errors").text('* El deute ordinari total és major que la suma del passiu corrent i del passiu no corrent');
		
		$("#span_errors").show(); 
		return false;
	}else{
		$("#deuta_ord_esc1").css('border', '1px solid #ffa101');
		$("#passiu_corr_esc1").css('border', '1px solid #ffa101');
		$("#passiu_no_corr_esc1").css('border', '1px solid #ffa101');
		$("#span_errors").hide();  
	}
	
	/*escenari 2*/
	if ($("#actiu_total_esc2").val().length > 0 && $("#actiu_corr_esc2").val().length > 0 && $("#actiu_no_corr_esc2").val().length > 0 
		&& (actiu_total_esc2 != actiu_corr_esc2+actiu_no_corr_esc2)){
		$("#actiu_total_esc2").css('border', '1px solid red');
		$("#actiu_corr_esc2").css('border', '1px solid red');
		$("#actiu_no_corr_esc2").css('border', '1px solid red');
		if (idioma=='es')	$("#span_errors").text('* El activo total no se corresponde con la suma del activo corriente y del activo no corriente');
		else $("#span_errors").text('* L\'actiu total no es correspon amb la suma de l\'actiu corrent i de l\'actiu no corrent');
		
		$("#span_errors").show();   
		return false;
	}else{
		$("#actiu_total_esc2").css('border', '1px solid #ffa101');
		$("#actiu_corr_esc2").css('border', '1px solid #ffa101');
		$("#actiu_no_corr_esc2").css('border', '1px solid #ffa101');
		$("#span_errors").hide();
	}
	if ($("#actiu_total_esc2").val().length > 0 && $("#patrimoni_net_esc2").val().length > 0 && $("#passiu_corr_esc2").val().length > 0 && $("#passiu_no_corr_esc2").val().length > 0 &&
		actiu_total_esc2 != patrimoni_net_esc2+passiu_corr_esc2+passiu_no_corr_esc2){
		$("#actiu_total_esc2").css('border', '1px solid red');
		$("#patrimoni_net_esc2").css('border', '1px solid red');
		$("#passiu_corr_esc2").css('border', '1px solid red');
		$("#passiu_no_corr_esc2").css('border', '1px solid red');
		if (idioma=='es')	$("#span_errors").text('* El activo total no se corresponde con la suma del patrimonio neto, el pasivo corriente y del pasivo no corriente');
		else $("#span_errors").text('* L\'actiu total no es correspon amb la suma del patrimoni net, el passiu corrent i el passiu no corrent');
		
		$("#span_errors").show();   
		return false;
	}else{
		$("#actiu_total_esc2").css('border', '1px solid #ffa101');
		$("#patrimoni_net_esc2").css('border', '1px solid #ffa101');
		$("#passiu_corr_esc2").css('border', '1px solid #ffa101');
		$("#passiu_no_corr_esc2").css('border', '1px solid #ffa101');
		$("#span_errors").hide();
	}
	if ($("#actiu_corr_esc2").val().length > 0 && $("#actiu_no_corr_esc2").val().length > 0 && $("#patrimoni_net_esc2").val().length > 0 && $("#passiu_corr_esc2").val().length > 0 && $("#passiu_no_corr_esc2").val().length > 0 && 
		actiu_corr_esc2 + actiu_no_corr_esc2 != patrimoni_net_esc2+passiu_corr_esc2+passiu_no_corr_esc2){
		$("#actiu_corr_esc2").css('border', '1px solid red');
		$("#actiu_no_corr_esc2").css('border', '1px solid red');
		$("#patrimoni_net_esc2").css('border', '1px solid red');
		$("#passiu_corr_esc2").css('border', '1px solid red');
		$("#passiu_no_corr_esc2").css('border', '1px solid red');
		if (idioma=='es')	$("#span_errors").text('* La suma del activo corriente y el activo no corriente no se corresponde con la suma del patrimonio neto, el pasivo corriente y del pasivo no corriente');
		else $("#span_errors").text('* La suma de l\'actiu corrent i de l\'actiu no corrent no es correspon amb la suma del patrimoni net, el passiu corrent i el passiu no corrent');
		
		$("#span_errors").show(); 
		return false;
	}else{
		$("#actiu_corr_esc2").css('border', '1px solid #ffa101');
		$("#actiu_no_corr_esc2").css('border', '1px solid #ffa101');
		$("#patrimoni_net_esc2").css('border', '1px solid #ffa101');
		$("#passiu_corr_esc2").css('border', '1px solid #ffa101');
		$("#passiu_no_corr_esc2").css('border', '1px solid #ffa101');
		$("#span_errors").hide();  
	}
	var actiu_corr_esc2_compr = ($("#actiu_corr_esc2").val().length== 0 ? 0 : actiu_corr_esc2);
	var efectiu_esc2_compr = ($("#efectiu_esc2").val().length== 0 ? 0 : efectiu_esc2);
	var existencies_esc2_compr = ($("#existencies_esc2").val().length== 0 ? 0 : existencies_esc2);
	var deutors_com_esc2_compr = ($("#deutors_com_esc2").val().length== 0 ? 0 : deutors_com_esc2);
	
	if ($("#actiu_corr_esc2").val().length>0 && actiu_corr_esc2_compr < efectiu_esc2_compr + existencies_esc2_compr + deutors_com_esc2_compr){
		$("#actiu_corr_esc2").css('border', '1px solid red');
		$("#efectiu_esc2").css('border', '1px solid red');
		$("#existencies_esc2").css('border', '1px solid red');
		$("#deutors_com_esc2").css('border', '1px solid red');
		if (idioma=='es')	$("#span_errors").text('* El activo corriente es menor que la suma del efectivo y otros activos líquidos equivalentes, las existencias y de deudores comerciales y otras cuentas a cobrar');
		else $("#span_errors").text('* L\'actiu corrent és menor que la suma de l\'efectiu i altres actius líquids equivalents, les existències i els deutors comercials i altres comptes a cobrar');
		
		$("#span_errors").show(); 
		return false;
	}else{
		$("#actiu_corr_esc2").css('border', '1px solid #ffa101');
		$("#efectiu_esc2").css('border', '1px solid #ffa101');
		$("#existencies_esc2").css('border', '1px solid #ffa101');
		$("#deutors_com_esc2").css('border', '1px solid #ffa101');
		$("#span_errors").hide();  
	}
	if (deuta_ord_esc2 > passiu_corr_esc2 + passiu_no_corr_esc2){
		$("#deuta_ord_esc2").css('border', '1px solid red');
		$("#passiu_corr_esc2").css('border', '1px solid red');
		$("#passiu_no_corr_esc2").css('border', '1px solid red');
		if (idioma=='es')	$("#span_errors").text('* La deuda ordinaria total es mayor que la suma del pasivo corriente y del pasivo no corriente');
		else $("#span_errors").text('* El deute ordinari total és major que la suma del passiu corrent i del passiu no corrent');
		
		$("#span_errors").show(); 
		return false;
	}else{
		$("#deuta_ord_esc2").css('border', '1px solid #ffa101');
		$("#passiu_corr_esc2").css('border', '1px solid #ffa101');
		$("#passiu_no_corr_esc2").css('border', '1px solid #ffa101');
		$("#span_errors").hide();  
	}
	
	/*escenari 3*/
	if ($("#actiu_total_esc3").val().length > 0 && $("#actiu_corr_esc3").val().length > 0 && $("#actiu_no_corr_esc3").val().length > 0 
		&& (actiu_total_esc3 != actiu_corr_esc3+actiu_no_corr_esc3)){
		$("#actiu_total_esc3").css('border', '1px solid red');
		$("#actiu_corr_esc3").css('border', '1px solid red');
		$("#actiu_no_corr_esc3").css('border', '1px solid red');
		if (idioma=='es')	$("#span_errors").text('* El activo total no se corresponde con la suma del activo corriente y del activo no corriente');
		else $("#span_errors").text('* L\'actiu total no es correspon amb la suma de l\'actiu corrent i de l\'actiu no corrent');
		
		$("#span_errors").show();   
		return false;
	}else{
		$("#actiu_total_esc3").css('border', '1px solid #ffa101');
		$("#actiu_corr_esc3").css('border', '1px solid #ffa101');
		$("#actiu_no_corr_esc3").css('border', '1px solid #ffa101');
		$("#span_errors").hide();
	}
	if ($("#actiu_total_esc3").val().length > 0 && $("#patrimoni_net_esc3").val().length > 0 && $("#passiu_corr_esc3").val().length > 0 && $("#passiu_no_corr_esc3").val().length > 0 &&
		actiu_total_esc3 != patrimoni_net_esc3+passiu_corr_esc3+passiu_no_corr_esc3){
		$("#actiu_total_esc3").css('border', '1px solid red');
		$("#patrimoni_net_esc3").css('border', '1px solid red');
		$("#passiu_corr_esc3").css('border', '1px solid red');
		$("#passiu_no_corr_esc3").css('border', '1px solid red');
		if (idioma=='es')	$("#span_errors").text('* El activo total no se corresponde con la suma del patrimonio neto, el pasivo corriente y del pasivo no corriente');
		else $("#span_errors").text('* L\'actiu total no es correspon amb la suma del patrimoni net, el passiu corrent i el passiu no corrent');
		
		$("#span_errors").show();   
		return false;
	}else{
		$("#actiu_total_esc3").css('border', '1px solid #ffa101');
		$("#patrimoni_net_esc3").css('border', '1px solid #ffa101');
		$("#passiu_corr_esc3").css('border', '1px solid #ffa101');
		$("#passiu_no_corr_esc3").css('border', '1px solid #ffa101');
		$("#span_errors").hide();
	}
	if ($("#actiu_corr_esc3").val().length > 0 && $("#actiu_no_corr_esc3").val().length > 0 && $("#patrimoni_net_esc3").val().length > 0 && $("#passiu_corr_esc3").val().length > 0 && $("#passiu_no_corr_esc3").val().length > 0 && 
		actiu_corr_esc3 + actiu_no_corr_esc3 != patrimoni_net_esc3+passiu_corr_esc3+passiu_no_corr_esc3){
		$("#actiu_corr_esc3").css('border', '1px solid red');
		$("#actiu_no_corr_esc3").css('border', '1px solid red');
		$("#patrimoni_net_esc3").css('border', '1px solid red');
		$("#passiu_corr_esc3").css('border', '1px solid red');
		$("#passiu_no_corr_esc3").css('border', '1px solid red');
		if (idioma=='es')	$("#span_errors").text('* La suma del activo corriente y el activo no corriente no se corresponde con la suma del patrimonio neto, el pasivo corriente y del pasivo no corriente');
		else $("#span_errors").text('* La suma de l\'actiu corrent i de l\'actiu no corrent no es correspon amb la suma del patrimoni net, el passiu corrent i el passiu no corrent');
		
		$("#span_errors").show(); 
		return false;
	}else{
		$("#actiu_corr_esc3").css('border', '1px solid #ffa101');
		$("#actiu_no_corr_esc3").css('border', '1px solid #ffa101');
		$("#patrimoni_net_esc3").css('border', '1px solid #ffa101');
		$("#passiu_corr_esc3").css('border', '1px solid #ffa101');
		$("#passiu_no_corr_esc3").css('border', '1px solid #ffa101');
		$("#span_errors").hide();  
	}
	
	var actiu_corr_esc3_compr = ($("#actiu_corr_esc3").val().length== 0 ? 0 : actiu_corr_esc3);
	var efectiu_esc3_compr = ($("#efectiu_esc3").val().length== 0 ? 0 : efectiu_esc3);
	var existencies_esc3_compr = ($("#existencies_esc3").val().length== 0 ? 0 : existencies_esc3);
	var deutors_com_esc3_compr = ($("#deutors_com_esc3").val().length== 0 ? 0 : deutors_com_esc3);
	
	if ($("#actiu_corr_esc3").val().length>0 && actiu_corr_esc3_compr < efectiu_esc3_compr + existencies_esc3_compr + deutors_com_esc3_compr){
		$("#actiu_corr_esc3").css('border', '1px solid red');
		$("#efectiu_esc3").css('border', '1px solid red');
		$("#existencies_esc3").css('border', '1px solid red');
		$("#deutors_com_esc3").css('border', '1px solid red');
		if (idioma=='es')	$("#span_errors").text('* El activo corriente es menor que la suma del efectivo y otros activos líquidos equivalentes, las existencias y de deudores comerciales y otras cuentas a cobrar');
		else $("#span_errors").text('* L\'actiu corrent és menor que la suma de l\'efectiu i altres actius líquids equivalents, les existències i els deutors comercials i altres comptes a cobrar');
		
		$("#span_errors").show(); 
		return false;
	}else{
		$("#actiu_corr_esc3").css('border', '1px solid #ffa101');
		$("#efectiu_esc3").css('border', '1px solid #ffa101');
		$("#existencies_esc3").css('border', '1px solid #ffa101');
		$("#deutors_com_esc3").css('border', '1px solid #ffa101');
		$("#span_errors").hide();  
	}
	if (deuta_ord_esc3 > passiu_corr_esc3 + passiu_no_corr_esc3){
		$("#deuta_ord_esc3").css('border', '1px solid red');
		$("#passiu_corr_esc3").css('border', '1px solid red');
		$("#passiu_no_corr_esc3").css('border', '1px solid red');
		if (idioma=='es')	$("#span_errors").text('* La deuda ordinaria total es mayor que la suma del pasivo corriente y del pasivo no corriente');
		else $("#span_errors").text('* El deute ordinari total és major que la suma del passiu corrent i del passiu no corrent');
		
		$("#span_errors").show(); 
		return false;
	}else{
		$("#deuta_ord_esc3").css('border', '1px solid #ffa101');
		$("#passiu_corr_esc3").css('border', '1px solid #ffa101');
		$("#passiu_no_corr_esc3").css('border', '1px solid #ffa101');
		$("#span_errors").hide();  
	}
	
	
	
	var variables_post = "desc_esc0="+desc_esc0+"&desc_esc1="+desc_esc1+"&desc_esc2="+desc_esc2+"&desc_esc3="+desc_esc3+"&unitats="+unitats+		"&actiu_total_esc0="+actiu_total_esc0+"&actiu_total_esc1="+actiu_total_esc1+"&actiu_total_esc2="+actiu_total_esc2+"&actiu_total_esc3="+actiu_total_esc3+		"&actiu_corr_esc0="+actiu_corr_esc0+"&actiu_corr_esc1="+actiu_corr_esc1+"&actiu_corr_esc2="+actiu_corr_esc2+"&actiu_corr_esc3="+actiu_corr_esc3+		"&actiu_no_corr_esc0="+actiu_no_corr_esc0+"&actiu_no_corr_esc1="+actiu_no_corr_esc1+"&actiu_no_corr_esc2="+actiu_no_corr_esc2+"&actiu_no_corr_esc3="+actiu_no_corr_esc3+		"&patrimoni_net_esc0="+patrimoni_net_esc0+"&patrimoni_net_esc1="+patrimoni_net_esc1+"&patrimoni_net_esc2="+patrimoni_net_esc2+"&patrimoni_net_esc3="+patrimoni_net_esc3+		"&passiu_no_corr_esc0="+passiu_no_corr_esc0+"&passiu_no_corr_esc1="+passiu_no_corr_esc1+"&passiu_no_corr_esc2="+passiu_no_corr_esc2+"&passiu_no_corr_esc3="+passiu_no_corr_esc3+		"&passiu_corr_esc0="+passiu_corr_esc0+"&passiu_corr_esc1="+passiu_corr_esc1+"&passiu_corr_esc2="+passiu_corr_esc2+"&passiu_corr_esc3="+passiu_corr_esc3+		"&efectiu_esc0="+efectiu_esc0+"&efectiu_esc1="+efectiu_esc1+"&efectiu_esc2="+efectiu_esc2+"&efectiu_esc3="+efectiu_esc3+		"&existencies_esc0="+existencies_esc0+"&existencies_esc1="+existencies_esc1+"&existencies_esc2="+existencies_esc2+"&existencies_esc3="+existencies_esc3+		"&deutors_com_esc0="+deutors_com_esc0+"&deutors_com_esc1="+deutors_com_esc1+"&deutors_com_esc2="+deutors_com_esc2+"&deutors_com_esc3="+deutors_com_esc3+		"&deuta_ord_esc0="+deuta_ord_esc0+"&deuta_ord_esc1="+deuta_ord_esc1+"&deuta_ord_esc2="+deuta_ord_esc2+"&deuta_ord_esc3="+deuta_ord_esc3+		"&res_abans_imp_esc0="+res_abans_imp_esc0+"&res_abans_imp_esc1="+res_abans_imp_esc1+"&res_abans_imp_esc2="+res_abans_imp_esc2+"&res_abans_imp_esc3="+res_abans_imp_esc3+		"&desp_finan_esc0="+desp_finan_esc0+"&desp_finan_esc1="+desp_finan_esc1+"&desp_finan_esc2="+desp_finan_esc2+"&desp_finan_esc3="+desp_finan_esc3+		"&ebit_esc0="+ebit_esc0+"&ebit_esc1="+ebit_esc1+"&ebit_esc2="+ebit_esc2+"&ebit_esc3="+ebit_esc3+		"&xifra_neg_esc0="+xifra_neg_esc0+"&xifra_neg_esc1="+xifra_neg_esc1+"&xifra_neg_esc2="+xifra_neg_esc2+"&xifra_neg_esc3="+xifra_neg_esc3+		"&xifra_neg_var_esc0="+xifra_neg_var_esc0+"&xifra_neg_var_esc1="+xifra_neg_var_esc1+"&xifra_neg_var_esc2="+xifra_neg_var_esc2+"&xifra_neg_var_esc3="+xifra_neg_var_esc3+		"&cashflow_esc0="+cashflow_esc0+"&cashflow_esc1="+cashflow_esc1+"&cashflow_esc2="+cashflow_esc2+"&cashflow_esc3="+cashflow_esc3;
	ajax_formulari(idioma, variables_post);
}

/*********RESULTATS, EFECTES BOLLES ***************/
$(document).ready(function(){
	$('.bolla_taronja').hide();
	$('.bolla_taronja').fadeIn(1500);
	var marge = 175;
	
	var div_esc1_rati1 = parseFloat($('#div_esc1_rati1').css('margin-left'))-marge;
	$('#div_esc1_rati1').css({"margin-left":marge+"px"});
	$('#div_esc1_rati1').css({"-webkit-transform":"translate("+div_esc1_rati1+"px,0px)"});
	$('#div_esc1_rati1').css({"transition-duration":"2s"});
	var div_esc2_rati1 = parseFloat($('#div_esc2_rati1').css('margin-left'))-marge;
	$('#div_esc2_rati1').css({"margin-left":marge+"px"});
	$('#div_esc2_rati1').css({"-webkit-transform":"translate("+div_esc2_rati1+"px,0px)"});
	$('#div_esc2_rati1').css({"transition-duration":"2s"});
	var div_esc3_rati1 = parseFloat($('#div_esc3_rati1').css('margin-left'))-marge;
	$('#div_esc3_rati1').css({"margin-left":marge+"px"});
	$('#div_esc3_rati1').css({"-webkit-transform":"translate("+div_esc3_rati1+"px,0px)"});
	$('#div_esc3_rati1').css({"transition-duration":"2s"});
	
	var div_esc1_rati2 = parseFloat($('#div_esc1_rati2').css('margin-left'))-marge;
	$('#div_esc1_rati2').css({"margin-left":marge+"px"});
	$('#div_esc1_rati2').css({"transition-duration":"2s"});
	$('#div_esc1_rati2').css({"-webkit-transform":"translate("+div_esc1_rati2+"px,0px)"});
	var div_esc2_rati2 = parseFloat($('#div_esc2_rati2').css('margin-left'))-marge;
	$('#div_esc2_rati2').css({"margin-left":marge+"px"});
	$('#div_esc2_rati2').css({"transition-duration":"2s"});
	$('#div_esc2_rati2').css({"-webkit-transform":"translate("+div_esc2_rati2+"px,0px)"});
	var div_esc3_rati2 = parseFloat($('#div_esc3_rati2').css('margin-left'))-marge;
	$('#div_esc3_rati2').css({"margin-left":marge+"px"});
	$('#div_esc3_rati2').css({"transition-duration":"2s"});
	$('#div_esc3_rati2').css({"-webkit-transform":"translate("+div_esc3_rati2+"px,0px)"});
	
	var div_esc1_rati3 = parseFloat($('#div_esc1_rati3').css('margin-left'))-marge;
	$('#div_esc1_rati3').css({"margin-left":marge+"px"});
	$('#div_esc1_rati3').css({"transition-duration":"2s"});
	$('#div_esc1_rati3').css({"-webkit-transform":"translate("+div_esc1_rati3+"px,0px)"});
	var div_esc2_rati3 = parseFloat($('#div_esc2_rati3').css('margin-left'))-marge;
	$('#div_esc2_rati3').css({"margin-left":marge+"px"});
	$('#div_esc2_rati3').css({"transition-duration":"2s"});
	$('#div_esc2_rati3').css({"-webkit-transform":"translate("+div_esc2_rati3+"px,0px)"});
	var div_esc3_rati3 = parseFloat($('#div_esc3_rati3').css('margin-left'))-marge;
	$('#div_esc3_rati3').css({"margin-left":marge+"px"});
	$('#div_esc3_rati3').css({"transition-duration":"2s"});
	$('#div_esc3_rati3').css({"-webkit-transform":"translate("+div_esc3_rati3+"px,0px)"});
	
	var div_esc1_rati4 = parseFloat($('#div_esc1_rati4').css('margin-left'))-marge;
	$('#div_esc1_rati4').css({"margin-left":marge+"px"});
	$('#div_esc1_rati4').css({"transition-duration":"2s"});
	$('#div_esc1_rati4').css({"-webkit-transform":"translate("+div_esc1_rati4+"px,0px)"});
	var div_esc2_rati4 = parseFloat($('#div_esc2_rati4').css('margin-left'))-marge;
	$('#div_esc2_rati4').css({"margin-left":marge+"px"});
	$('#div_esc2_rati4').css({"transition-duration":"2s"});
	$('#div_esc2_rati4').css({"-webkit-transform":"translate("+div_esc2_rati4+"px,0px)"});
	var div_esc3_rati4 = parseFloat($('#div_esc3_rati4').css('margin-left'))-marge;
	$('#div_esc3_rati4').css({"margin-left":marge+"px"});
	$('#div_esc3_rati4').css({"transition-duration":"2s"});
	$('#div_esc3_rati4').css({"-webkit-transform":"translate("+div_esc3_rati4+"px,0px)"});
	
	var div_esc1_rati5 = parseFloat($('#div_esc1_rati5').css('margin-left'))-marge;
	$('#div_esc1_rati5').css({"margin-left":marge+"px"});
	$('#div_esc1_rati5').css({"transition-duration":"2s"});
	$('#div_esc1_rati5').css({"-webkit-transform":"translate("+div_esc1_rati5+"px,0px)"});
	var div_esc2_rati5 = parseFloat($('#div_esc2_rati5').css('margin-left'))-marge;
	$('#div_esc2_rati5').css({"margin-left":marge+"px"});
	$('#div_esc2_rati5').css({"transition-duration":"2s"});
	$('#div_esc2_rati5').css({"-webkit-transform":"translate("+div_esc2_rati5+"px,0px)"});
	var div_esc3_rati5 = parseFloat($('#div_esc3_rati5').css('margin-left'))-marge;
	$('#div_esc3_rati5').css({"margin-left":marge+"px"});
	$('#div_esc3_rati5').css({"transition-duration":"2s"});
	$('#div_esc3_rati5').css({"-webkit-transform":"translate("+div_esc3_rati5+"px,0px)"});
	
	var div_esc1_rati6 = parseFloat($('#div_esc1_rati6').css('margin-left'))-marge;
	$('#div_esc1_rati6').css({"margin-left":marge+"px"});
	$('#div_esc1_rati6').css({"transition-duration":"2s"});
	$('#div_esc1_rati6').css({"-webkit-transform":"translate("+div_esc1_rati6+"px,0px)"});
	var div_esc2_rati6 = parseFloat($('#div_esc2_rati6').css('margin-left'))-marge;
	$('#div_esc2_rati6').css({"margin-left":marge+"px"});
	$('#div_esc2_rati6').css({"transition-duration":"2s"});
	$('#div_esc2_rati6').css({"-webkit-transform":"translate("+div_esc2_rati6+"px,0px)"});
	var div_esc3_rati6 = parseFloat($('#div_esc3_rati6').css('margin-left'))-marge;
	$('#div_esc3_rati6').css({"margin-left":marge+"px"});
	$('#div_esc3_rati6').css({"transition-duration":"2s"});
	$('#div_esc3_rati6').css({"-webkit-transform":"translate("+div_esc3_rati6+"px,0px)"});
	
	var div_esc1_rati7 = parseFloat($('#div_esc1_rati7').css('margin-left'))-marge;
	$('#div_esc1_rati7').css({"margin-left":marge+"px"});
	$('#div_esc1_rati7').css({"transition-duration":"2s"});
	$('#div_esc1_rati7').css({"-webkit-transform":"translate("+div_esc1_rati7+"px,0px)"});
	var div_esc2_rati7 = parseFloat($('#div_esc2_rati7').css('margin-left'))-marge;
	$('#div_esc2_rati7').css({"margin-left":marge+"px"});
	$('#div_esc2_rati7').css({"transition-duration":"2s"});
	$('#div_esc2_rati7').css({"-webkit-transform":"translate("+div_esc2_rati7+"px,0px)"});
	var div_esc3_rati7 = parseFloat($('#div_esc3_rati7').css('margin-left'))-marge;
	$('#div_esc3_rati7').css({"margin-left":marge+"px"});
	$('#div_esc3_rati7').css({"transition-duration":"2s"});
	$('#div_esc3_rati7').css({"-webkit-transform":"translate("+div_esc3_rati7+"px,0px)"});
	
	var div_esc1_rati8 = parseFloat($('#div_esc1_rati8').css('margin-left'))-marge;
	$('#div_esc1_rati8').css({"margin-left":marge+"px"});
	$('#div_esc1_rati8').css({"transition-duration":"2s"});
	$('#div_esc1_rati8').css({"-webkit-transform":"translate("+div_esc1_rati8+"px,0px)"});
	var div_esc2_rati8 = parseFloat($('#div_esc2_rati8').css('margin-left'))-marge;
	$('#div_esc2_rati8').css({"margin-left":marge+"px"});
	$('#div_esc2_rati8').css({"transition-duration":"2s"});
	$('#div_esc2_rati8').css({"-webkit-transform":"translate("+div_esc2_rati8+"px,0px)"});
	var div_esc3_rati8 = parseFloat($('#div_esc3_rati8').css('margin-left'))-marge;
	$('#div_esc3_rati8').css({"margin-left":marge+"px"});
	$('#div_esc3_rati8').css({"transition-duration":"2s"});
	$('#div_esc3_rati8').css({"-webkit-transform":"translate("+div_esc3_rati8+"px,0px)"});
	
	var div_esc1_rati9 = parseFloat($('#div_esc1_rati9').css('margin-left'))-marge;
	$('#div_esc1_rati9').css({"margin-left":marge+"px"});
	$('#div_esc1_rati9').css({"transition-duration":"2s"});
	$('#div_esc1_rati9').css({"-webkit-transform":"translate("+div_esc1_rati9+"px,0px)"});
	var div_esc2_rati9 = parseFloat($('#div_esc2_rati9').css('margin-left'))-marge;
	$('#div_esc2_rati9').css({"margin-left":marge+"px"});
	$('#div_esc2_rati9').css({"transition-duration":"2s"});
	$('#div_esc2_rati9').css({"-webkit-transform":"translate("+div_esc2_rati9+"px,0px)"});
	var div_esc3_rati9 = parseFloat($('#div_esc3_rati9').css('margin-left'))-marge;
	$('#div_esc3_rati9').css({"margin-left":marge+"px"});
	$('#div_esc3_rati9').css({"transition-duration":"2s"});
	$('#div_esc3_rati9').css({"-webkit-transform":"translate("+div_esc3_rati9+"px,0px)"});
	
	var div_esc1_rati10 = parseFloat($('#div_esc1_rati10').css('margin-left'))-marge;
	$('#div_esc1_rati10').css({"margin-left":marge+"px"});
	$('#div_esc1_rati10').css({"transition-duration":"2s"});
	$('#div_esc1_rati10').css({"-webkit-transform":"translate("+div_esc1_rati10+"px,0px)"});
	var div_esc2_rati10 = parseFloat($('#div_esc2_rati10').css('margin-left'))-marge;
	$('#div_esc2_rati10').css({"margin-left":marge+"px"});
	$('#div_esc2_rati10').css({"transition-duration":"2s"});
	$('#div_esc2_rati10').css({"-webkit-transform":"translate("+div_esc2_rati10+"px,0px)"});
	var div_esc3_rati10 = parseFloat($('#div_esc3_rati10').css('margin-left'))-marge;
	$('#div_esc3_rati10').css({"margin-left":marge+"px"});
	$('#div_esc3_rati10').css({"transition-duration":"2s"});
	$('#div_esc3_rati10').css({"-webkit-transform":"translate("+div_esc3_rati10+"px,0px)"});
	
	var div_esc1_rati11 = parseFloat($('#div_esc1_rati11').css('margin-left'))-marge;
	$('#div_esc1_rati11').css({"margin-left":marge+"px"});
	$('#div_esc1_rati11').css({"transition-duration":"2s"});
	$('#div_esc1_rati11').css({"-webkit-transform":"translate("+div_esc1_rati11+"px,0px)"});
	var div_esc2_rati11 = parseFloat($('#div_esc2_rati11').css('margin-left'))-marge;
	$('#div_esc2_rati11').css({"margin-left":marge+"px"});
	$('#div_esc2_rati11').css({"transition-duration":"2s"});
	$('#div_esc2_rati11').css({"-webkit-transform":"translate("+div_esc2_rati11+"px,0px)"});
	var div_esc3_rati11 = parseFloat($('#div_esc3_rati11').css('margin-left'))-marge;
	$('#div_esc3_rati11').css({"margin-left":marge+"px"});
	$('#div_esc3_rati11').css({"transition-duration":"2s"});
	$('#div_esc3_rati11').css({"-webkit-transform":"translate("+div_esc3_rati11+"px,0px)"});
	
	var div_esc1_rati12 = parseFloat($('#div_esc1_rati12').css('margin-left'))-marge;
	$('#div_esc1_rati12').css({"margin-left":marge+"px"});
	$('#div_esc1_rati12').css({"transition-duration":"2s"});
	$('#div_esc1_rati12').css({"-webkit-transform":"translate("+div_esc1_rati12+"px,0px)"});
	var div_esc2_rati12 = parseFloat($('#div_esc2_rati12').css('margin-left'))-marge;
	$('#div_esc2_rati12').css({"margin-left":marge+"px"});
	$('#div_esc2_rati12').css({"transition-duration":"2s"});
	$('#div_esc2_rati12').css({"-webkit-transform":"translate("+div_esc2_rati12+"px,0px)"});
	var div_esc3_rati12 = parseFloat($('#div_esc3_rati12').css('margin-left'))-marge;
	$('#div_esc3_rati12').css({"margin-left":marge+"px"});
	$('#div_esc3_rati12').css({"transition-duration":"2s"});
	$('#div_esc3_rati12').css({"-webkit-transform":"translate("+div_esc3_rati12+"px,0px)"});
	
	var div_esc1_rati13 = parseFloat($('#div_esc1_rati13').css('margin-left'))-marge;
	$('#div_esc1_rati13').css({"margin-left":marge+"px"});
	$('#div_esc1_rati13').css({"transition-duration":"2s"});
	$('#div_esc1_rati13').css({"-webkit-transform":"translate("+div_esc1_rati13+"px,0px)"});
	var div_esc2_rati13 = parseFloat($('#div_esc2_rati13').css('margin-left'))-marge;
	$('#div_esc2_rati13').css({"margin-left":marge+"px"});
	$('#div_esc2_rati13').css({"transition-duration":"2s"});
	$('#div_esc2_rati13').css({"-webkit-transform":"translate("+div_esc2_rati13+"px,0px)"});
	var div_esc3_rati13 = parseFloat($('#div_esc3_rati13').css('margin-left'))-marge;
	$('#div_esc3_rati13').css({"margin-left":marge+"px"});
	$('#div_esc3_rati13').css({"transition-duration":"2s"});
	$('#div_esc3_rati13').css({"-webkit-transform":"translate("+div_esc3_rati13+"px,0px)"});
	
	var div_esc1_rati14 = parseFloat($('#div_esc1_rati14').css('margin-left'))-marge;
	$('#div_esc1_rati14').css({"margin-left":marge+"px"});
	$('#div_esc1_rati14').css({"transition-duration":"2s"});
	$('#div_esc1_rati14').css({"-webkit-transform":"translate("+div_esc1_rati14+"px,0px)"});
	var div_esc2_rati14 = parseFloat($('#div_esc2_rati14').css('margin-left'))-marge;
	$('#div_esc2_rati14').css({"margin-left":marge+"px"});
	$('#div_esc2_rati14').css({"transition-duration":"2s"});
	$('#div_esc2_rati14').css({"-webkit-transform":"translate("+div_esc2_rati14+"px,0px)"});
	var div_esc3_rati14 = parseFloat($('#div_esc3_rati14').css('margin-left'))-marge;
	$('#div_esc3_rati14').css({"margin-left":marge+"px"});
	$('#div_esc3_rati14').css({"transition-duration":"2s"});
	$('#div_esc3_rati14').css({"-webkit-transform":"translate("+div_esc3_rati14+"px,0px)"});
	
	var div_esc1_rati15 = parseFloat($('#div_esc1_rati15').css('margin-left'))-marge;
	$('#div_esc1_rati15').css({"margin-left":marge+"px"});
	$('#div_esc1_rati15').css({"transition-duration":"2s"});
	$('#div_esc1_rati15').css({"-webkit-transform":"translate("+div_esc1_rati15+"px,0px)"});
	var div_esc2_rati15 = parseFloat($('#div_esc2_rati15').css('margin-left'))-marge;
	$('#div_esc2_rati15').css({"margin-left":marge+"px"});
	$('#div_esc2_rati15').css({"transition-duration":"2s"});
	$('#div_esc2_rati15').css({"-webkit-transform":"translate("+div_esc2_rati15+"px,0px)"});
	var div_esc3_rati15 = parseFloat($('#div_esc3_rati15').css('margin-left'))-marge;
	$('#div_esc3_rati15').css({"margin-left":marge+"px"});
	$('#div_esc3_rati15').css({"transition-duration":"2s"});
	$('#div_esc3_rati15').css({"-webkit-transform":"translate("+div_esc3_rati15+"px,0px)"});
	
	var div_esc1_rati16 = parseFloat($('#div_esc1_rati16').css('margin-left'))-marge;
	$('#div_esc1_rati16').css({"margin-left":marge+"px"});
	$('#div_esc1_rati16').css({"transition-duration":"2s"});
	$('#div_esc1_rati16').css({"-webkit-transform":"translate("+div_esc1_rati16+"px,0px)"});
	var div_esc2_rati16 = parseFloat($('#div_esc2_rati16').css('margin-left'))-marge;
	$('#div_esc2_rati16').css({"margin-left":marge+"px"});
	$('#div_esc2_rati16').css({"transition-duration":"2s"});
	$('#div_esc2_rati16').css({"-webkit-transform":"translate("+div_esc2_rati16+"px,0px)"});
	var div_esc3_rati16 = parseFloat($('#div_esc3_rati16').css('margin-left'))-marge;
	$('#div_esc3_rati16').css({"margin-left":marge+"px"});
	$('#div_esc3_rati16').css({"transition-duration":"2s"});
	$('#div_esc3_rati16').css({"-webkit-transform":"translate("+div_esc3_rati16+"px,0px)"});
	
	
	
	
	
	
});
