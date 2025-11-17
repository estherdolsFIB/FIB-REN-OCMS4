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
					var y = e.pageY-0;
					var x = e.pageX+20;
				  	if (x>800){
						x=e.pageX-100;
					}
				  	/*if (y>900){
						y = e.pagey-300;
					}*/
					$('.caselles').css('top', y).css('left', x);
				  $('.caselles2').css('top', y).css('left', e.pageX);

			  });
	
	/**** COMPROBACIÓ BOTONS ****/
	
	/***** 1. Mi compañía *****/
});


function obri_modal(modal){
	$('#'+modal)[0].click();
}	


function show_est(est){
	if ($('#'+est).is(':visible'))	$('#'+est).hide();
	else $('#'+est).show();
	
	$("#circhotframe", window.parent.document).height(document.body.scrollHeight + 250);
}


function visibilitat_bb2_p1(id_establiment){
	if ($('.class_bb2_p1_1'+id_establiment).is(":visible")){
		$('.bb2_p1_gen').hide();
	}else{
		$('.bb2_p1_gen').hide();
		$('.class_bb2_p1_1'+id_establiment).show();
	}
	
}
