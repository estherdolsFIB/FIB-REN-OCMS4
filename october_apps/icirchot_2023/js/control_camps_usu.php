<script type="text/javascript">
	function save_micompania() {
		var denominacio = encodeURIComponent($("#nom_compania").val().replace(",","\,"));
		var ids = Array();
		var denominacions = Array();
		var habitacions = Array();
		var pernoctacions = Array();
		
		var table = $("#taula_establiments").DataTable();
		table.rows().every(function(rowIdx, tableLoop, rowLoop) {
			var cell_id = table.cell({ row: rowIdx, column: 0 }).node();
			ids.push($('input', cell_id).val());
			var cell_noms = table.cell({ row: rowIdx, column: 1 }).node();
			denominacions.push(encodeURIComponent($('input', cell_noms).val().replace(",","**.**")));
			var cell_habs = table.cell({ row: rowIdx, column: 2 }).node();
			habitacions.push($('input', cell_habs).val().split('.').join('').replace(',','.'));
			var cell_per = table.cell({ row: rowIdx, column: 3 }).node();
			pernoctacions.push($('input', cell_per).val().split('.').join('').replace(',','.'));
        	//console.log($('input', cell).val());
		  /*if ($(data[data.length - 1]).prop("checked")) {
			exportedRows.push(data.slice(0, -1));
		  }*/
		});

		//si es la primera vegada que accepta els termes d'us ho guardarem a la taula
		var postdata = "tipus=micompania&id=0&nom="+denominacio+"&denominacions="+denominacions+"&habs="+habitacions+"&perns="+pernoctacions+"&ids="+ids+"&terms=<?php echo $terms; ?>";
		$.ajax({

			type: "POST",
			url: "ajax_taules_usu.php",
			data: postdata,
			success: function(result) {
				//alert(result);
				if (result!="ko") document.location.href='icirchot_form_usu_es.php?usu_joomla=<?php echo $usu_joomla . ($terms==1 ? '&terms=ok' : '').($es_patrono==1 ? ' &es_patrono=1' : ""); ?>';
				//else document.getElementById("resultats").innerHTML=result;
				//else document.location="ifinances_resultats.php?id_form="+result;
				else if (result=="Negatius") {
					$("#error_mi_compania").html('* El número de habitaciones y pernoctaciones debe ser positivo');
				}else if (result=="Buits") {
					$("#error_mi_compania").html('* El número de habitaciones y pernoctaciones no puede estar vacío');
				}else {
						 alert(result);
				}
			}	
		});
	}
	
	$(document).ready(function(){
	if ($("#mi_compania").is(":visible")) {
		//esteim a la pipella de mi compañía, comprovam que estigui la denominació completada i que no hi hagi cap camp de la taula buit
		var usuari = <?php echo $usu_joomla; ?>;
		if ($("#nom_compania").val()!="") {
			$.ajax({
				type: "GET",
				url: "ajax_micompania_usu.php",
				data:"usu_joomla="+usuari,
				success: function(result) {
					if (result=="ok" && <?php echo count($form) ?>>=1) {
						$('#btn_bb1').attr("disabled", false);
						$('#btn_bb2').attr("disabled", false);
						$('#btn_bb3').attr("disabled", false);
					}
					else {
						$('#btn_bb1').attr("disabled", true);
						$('#btn_bb1').css("cursor", "auto");
						$('#btn_bb2').attr("disabled", true);
						$('#btn_bb2').css("cursor", "auto");
						$('#btn_bb3').attr("disabled", true);
						$('#btn_bb3').css("cursor", "auto");
					}
				}	
			});
		}else{
			$('#btn_bb1').attr("disabled", true);
			$('#btn_bb1').css("cursor", "auto");
			$('#btn_bb2').attr("disabled", true);
			$('#btn_bb2').css("cursor", "auto");
			$('#btn_bb3').attr("disabled", true);
			$('#btn_bb3').css("cursor", "auto");
		}
	}
		
			//colors botons BB's
			<?php if ($respostes_bb1==10){ ?>
				$('#btn_bb1').removeAttr('class').addClass('boto_completat');
			<?php }elseif ($respostes_bb1>0 && $respostes_bb1<10){ ?>
				$('#btn_bb1').removeAttr('class').addClass('boto_iniciat');
			<?php }elseif ($respostes_bb1>0 && $respostes_bb1<10){ ?>
				$('#btn_bb1').removeAttr('class').addClass('boto_no_iniciat');
			<?php } ?>
		
			<?php if ($respostes_bb2==12){ ?>
				$('#btn_bb2').removeAttr('class').addClass('boto_completat');
			<?php }elseif ($respostes_bb2>0 && $respostes_bb2<12){ ?>
				$('#btn_bb2').removeAttr('class').addClass('boto_iniciat');
			<?php }elseif ($respostes_bb2>0 && $respostes_bb2<12){ ?>
				$('#btn_bb2').removeAttr('class').addClass('boto_no_iniciat');
			<?php } ?>
		
		
			<?php if ($respostes_bb3==11){ ?>
				$('#btn_bb3').removeAttr('class').addClass('boto_completat');
			<?php }elseif ($respostes_bb3>0 && $respostes_bb3<11){ ?>
				$('#btn_bb3').removeAttr('class').addClass('boto_iniciat');
			<?php }elseif ($respostes_bb3>0 && $respostes_bb3<11){ ?>
				$('#btn_bb3').removeAttr('class').addClass('boto_no_iniciat');
			<?php } ?>
		
			//colors pastilles preguntes
			<?php if ($bb1_p1_completa) { ?>
				$('#pastilla_bb1_p1').removeClass('pastilla_incompleta').addClass('pastilla');
				$('#rectangle_bb1_p1').removeClass('rectangle_negre').addClass('rectangle_taronja');
			<?php }else { ?>
				$('#pastilla_bb1_p1').removeClass('pastilla').addClass('pastilla_incompleta');
				$('#rectangle_bb1_p1').removeClass('rectangle_taronja').addClass('rectangle_negre');
			<?php } ?>
		
			<?php if ($bb1_p2_completa) { ?>
				$('#pastilla_bb1_p2').removeClass('pastilla_incompleta').addClass('pastilla');
				$('#rectangle_bb1_p2').removeClass('rectangle_negre').addClass('rectangle_taronja');
			<?php }else { ?>
				$('#pastilla_bb1_p2').removeClass('pastilla').addClass('pastilla_incompleta');
				$('#rectangle_bb1_p2').removeClass('rectangle_taronja').addClass('rectangle_negre');
			<?php } ?>
		
			<?php if ($bb1_p3_completa) { ?>
				$('#pastilla_bb1_p3').removeClass('pastilla_incompleta').addClass('pastilla');
				$('#rectangle_bb1_p3').removeClass('rectangle_negre').addClass('rectangle_taronja');
			<?php }else { ?>
				$('#pastilla_bb1_p3').removeClass('pastilla').addClass('pastilla_incompleta');
				$('#rectangle_bb1_p3').removeClass('rectangle_taronja').addClass('rectangle_negre');
			<?php } ?>

			<?php if ($bb1_p4_completa) { ?>
				$('#pastilla_bb1_p4').removeClass('pastilla_incompleta').addClass('pastilla');
				$('#rectangle_bb1_p4').removeClass('rectangle_negre').addClass('rectangle_taronja');
			<?php }else { ?>
				$('#pastilla_bb1_p4').removeClass('pastilla').addClass('pastilla_incompleta');
				$('#rectangle_bb1_p4').removeClass('rectangle_taronja').addClass('rectangle_negre');
			<?php } ?>

			<?php if ($bb1_p5_completa) { ?>
				$('#pastilla_bb1_p5').removeClass('pastilla_incompleta').addClass('pastilla');
				$('#rectangle_bb1_p5').removeClass('rectangle_negre').addClass('rectangle_taronja');
			<?php }else { ?>
				$('#pastilla_bb1_p5').removeClass('pastilla').addClass('pastilla_incompleta');
				$('#rectangle_bb1_p5').removeClass('rectangle_taronja').addClass('rectangle_negre');
			<?php } ?>

			<?php if ($bb1_p6_completa) { ?>
				$('#pastilla_bb1_p6').removeClass('pastilla_incompleta').addClass('pastilla');
				$('#rectangle_bb1_p6').removeClass('rectangle_negre').addClass('rectangle_taronja');
			<?php }else { ?>
				$('#pastilla_bb1_p6').removeClass('pastilla').addClass('pastilla_incompleta');
				$('#rectangle_bb1_p6').removeClass('rectangle_taronja').addClass('rectangle_negre');
			<?php } ?>

			<?php if ($bb1_p7_completa) { ?>
				$('#pastilla_bb1_p7').removeClass('pastilla_incompleta').addClass('pastilla');
				$('#rectangle_bb1_p7').removeClass('rectangle_negre').addClass('rectangle_taronja');
			<?php }else { ?>
				$('#pastilla_bb1_p7').removeClass('pastilla').addClass('pastilla_incompleta');
				$('#rectangle_bb1_p7').removeClass('rectangle_taronja').addClass('rectangle_negre');
			<?php } ?>

			<?php if ($bb1_p8_completa) { ?>
				$('#pastilla_bb1_p8').removeClass('pastilla_incompleta').addClass('pastilla');
				$('#rectangle_bb1_p8').removeClass('rectangle_negre').addClass('rectangle_taronja');
			<?php }else { ?>
				$('#pastilla_bb1_p8').removeClass('pastilla').addClass('pastilla_incompleta');
				$('#rectangle_bb1_p8').removeClass('rectangle_taronja').addClass('rectangle_negre');
			<?php } ?>

			<?php if ($bb1_p9_completa) { ?>
				$('#pastilla_bb1_p9').removeClass('pastilla_incompleta').addClass('pastilla');
				$('#rectangle_bb1_p9').removeClass('rectangle_negre').addClass('rectangle_taronja');
			<?php }else { ?>
				$('#pastilla_bb1_p9').removeClass('pastilla').addClass('pastilla_incompleta');
				$('#rectangle_bb1_p9').removeClass('rectangle_taronja').addClass('rectangle_negre');
			<?php } ?>

			<?php if ($bb1_p10_completa) { ?>
				$('#pastilla_bb1_p10').removeClass('pastilla_incompleta').addClass('pastilla');
				$('#rectangle_bb1_p10').removeClass('rectangle_negre').addClass('rectangle_taronja');
			<?php }else { ?>
				$('#pastilla_bb1_p10').removeClass('pastilla').addClass('pastilla_incompleta');
				$('#rectangle_bb1_p10').removeClass('rectangle_taronja').addClass('rectangle_negre');
			<?php } ?>
		
			<?php if ($bb2_p1_completa) { ?>
				$('#pastilla_bb2_p1').removeClass('pastilla_incompleta').addClass('pastilla');
				$('#rectangle_bb2_p1').removeClass('rectangle_negre').addClass('rectangle_taronja');
			<?php }else { ?>
				$('#pastilla_bb2_p1').removeClass('pastilla').addClass('pastilla_incompleta');
				$('#rectangle_bb2_p1').removeClass('rectangle_taronja').addClass('rectangle_negre');
			<?php } ?>
		
			<?php if ($bb2_p2_completa) { ?>
				$('#pastilla_bb2_p2').removeClass('pastilla_incompleta').addClass('pastilla');
				$('#rectangle_bb2_p2').removeClass('rectangle_negre').addClass('rectangle_taronja');
			<?php }else { ?>
				$('#pastilla_bb2_p2').removeClass('pastilla').addClass('pastilla_incompleta');
				$('#rectangle_bb2_p2').removeClass('rectangle_taronja').addClass('rectangle_negre');
			<?php } ?>
		
			<?php if ($bb2_p3_completa) { ?>
				$('#pastilla_bb2_p3').removeClass('pastilla_incompleta').addClass('pastilla');
				$('#rectangle_bb2_p3').removeClass('rectangle_negre').addClass('rectangle_taronja');
			<?php }else { ?>
				$('#pastilla_bb2_p3').removeClass('pastilla').addClass('pastilla_incompleta');
				$('#rectangle_bb2_p3').removeClass('rectangle_taronja').addClass('rectangle_negre');
			<?php } ?>

			<?php if ($bb2_p4_completa) { ?>
				$('#pastilla_bb2_p4').removeClass('pastilla_incompleta').addClass('pastilla');
				$('#rectangle_bb2_p4').removeClass('rectangle_negre').addClass('rectangle_taronja');
			<?php }else { ?>
				$('#pastilla_bb2_p4').removeClass('pastilla').addClass('pastilla_incompleta');
				$('#rectangle_bb2_p4').removeClass('rectangle_taronja').addClass('rectangle_negre');
			<?php } ?>

			<?php if ($bb2_p5_completa) { ?>
				$('#pastilla_bb2_p5').removeClass('pastilla_incompleta').addClass('pastilla');
				$('#rectangle_bb2_p5').removeClass('rectangle_negre').addClass('rectangle_taronja');
			<?php }else { ?>
				$('#pastilla_bb2_p5').removeClass('pastilla').addClass('pastilla_incompleta');
				$('#rectangle_bb2_p5').removeClass('rectangle_taronja').addClass('rectangle_negre');
			<?php } ?>

			<?php if ($bb2_p6_completa) { ?>
				$('#pastilla_bb2_p6').removeClass('pastilla_incompleta').addClass('pastilla');
				$('#rectangle_bb2_p6').removeClass('rectangle_negre').addClass('rectangle_taronja');
			<?php }else { ?>
				$('#pastilla_bb2_p6').removeClass('pastilla').addClass('pastilla_incompleta');
				$('#rectangle_bb2_p6').removeClass('rectangle_taronja').addClass('rectangle_negre');
			<?php } ?>

			<?php if ($bb2_p7_completa) { ?>
				$('#pastilla_bb2_p7').removeClass().addClass('pastilla');
				$('#rectangle_bb2_p7').removeClass('rectangle_negre').addClass('rectangle_taronja');
			<?php }else { ?>
				$('#pastilla_bb2_p7').removeClass('pastilla').addClass('pastilla_incompleta');
				$('#rectangle_bb2_p7').removeClass('rectangle_taronja').addClass('rectangle_negre');
			<?php } ?>

			<?php if ($bb2_p8_completa) { ?>
				$('#pastilla_bb2_p8').removeClass('pastilla_incompleta').addClass('pastilla');
				$('#rectangle_bb2_p8').removeClass('rectangle_negre').addClass('rectangle_taronja');
			<?php }else { ?>
				$('#pastilla_bb2_p8').removeClass('pastilla').addClass('pastilla_incompleta');
				$('#rectangle_bb2_p8').removeClass('rectangle_taronja').addClass('rectangle_negre');
			<?php } ?>

			<?php if ($bb2_p9_completa) { ?>
				$('#pastilla_bb2_p9').removeClass('pastilla_incompleta').addClass('pastilla');
				$('#rectangle_bb2_p9').removeClass('rectangle_negre').addClass('rectangle_taronja');
			<?php }else { ?>
				$('#pastilla_bb2_p9').removeClass('pastilla').addClass('pastilla_incompleta');
				$('#rectangle_bb2_p9').removeClass('rectangle_taronja').addClass('rectangle_negre');
			<?php } ?>

			<?php if ($bb2_p10_completa) { ?>
				$('#pastilla_bb2_p10').removeClass('pastilla_incompleta').addClass('pastilla');
				$('#rectangle_bb2_p10').removeClass('rectangle_negre').addClass('rectangle_taronja');
			<?php }else { ?>
				$('#pastilla_bb2_p10').removeClass('pastilla').addClass('pastilla_incompleta');
				$('#rectangle_bb2_p10').removeClass('rectangle_taronja').addClass('rectangle_negre');
			<?php } ?>

			<?php if ($bb2_p11_completa) { ?>
				$('#pastilla_bb2_p11').removeClass('pastilla_incompleta').addClass('pastilla');
				$('#rectangle_bb2_p11').removeClass('rectangle_negre').addClass('rectangle_taronja');
			<?php }else { ?>
				$('#pastilla_bb2_p11').removeClass('pastilla').addClass('pastilla_incompleta');
				$('#rectangle_bb2_p11').removeClass('rectangle_taronja').addClass('rectangle_negre');
			<?php } ?>

			<?php if ($bb2_p12_completa) { ?>
				$('#pastilla_bb2_p12').removeClass('pastilla_incompleta').addClass('pastilla');
				$('#rectangle_bb2_p12').removeClass('rectangle_negre').addClass('rectangle_taronja');
			<?php }else { ?>
				$('#pastilla_bb2_p12').removeClass('pastilla').addClass('pastilla_incompleta');
				$('#rectangle_bb2_p12').removeClass('rectangle_taronja').addClass('rectangle_negre');
			<?php } ?>
		
			<?php if ($bb3_p1_completa) { ?>
				$('#pastilla_bb3_p1').removeClass('pastilla_incompleta').addClass('pastilla');
				$('#rectangle_bb3_p1').removeClass('rectangle_negre').addClass('rectangle_taronja');
			<?php }else { ?>
				$('#pastilla_bb3_p1').removeClass('pastilla').addClass('pastilla_incompleta');
				$('#rectangle_bb3_p1').removeClass('rectangle_taronja').addClass('rectangle_negre');
			<?php } ?>
		
			<?php if ($bb3_p2_completa) { ?>
				$('#pastilla_bb3_p2').removeClass('pastilla_incompleta').addClass('pastilla');
				$('#rectangle_bb3_p2').removeClass('rectangle_negre').addClass('rectangle_taronja');
			<?php }else { ?>
				$('#pastilla_bb3_p2').removeClass('pastilla').addClass('pastilla_incompleta');
				$('#rectangle_bb3_p2').removeClass('rectangle_taronja').addClass('rectangle_negre');
			<?php } ?>
		
			<?php if ($bb3_p3_completa) { ?>
				$('#pastilla_bb3_p3').removeClass('pastilla_incompleta').addClass('pastilla');
				$('#rectangle_bb3_p3').removeClass('rectangle_negre').addClass('rectangle_taronja');
			<?php }else { ?>
				$('#pastilla_bb3_p3').removeClass('pastilla').addClass('pastilla_incompleta');
				$('#rectangle_bb3_p3').removeClass('rectangle_taronja').addClass('rectangle_negre');
			<?php } ?>

			<?php if ($bb3_p4_completa) { ?>
				$('#pastilla_bb3_p4').removeClass('pastilla_incompleta').addClass('pastilla');
				$('#rectangle_bb3_p4').removeClass('rectangle_negre').addClass('rectangle_taronja');
			<?php }else { ?>
				$('#pastilla_bb3_p4').removeClass('pastilla').addClass('pastilla_incompleta');
				$('#rectangle_bb3_p4').removeClass('rectangle_taronja').addClass('rectangle_negre');
			<?php } ?>

			<?php if ($bb3_p5_completa) { ?>
				$('#pastilla_bb3_p5').removeClass('pastilla_incompleta').addClass('pastilla');
				$('#rectangle_bb3_p5').removeClass('rectangle_negre').addClass('rectangle_taronja');
			<?php }else { ?>
				$('#pastilla_bb3_p5').removeClass('pastilla').addClass('pastilla_incompleta');
				$('#rectangle_bb3_p5').removeClass('rectangle_taronja').addClass('rectangle_negre');
			<?php } ?>

			<?php if ($bb3_p6_completa) { ?>
				$('#pastilla_bb3_p6').removeClass('pastilla_incompleta').addClass('pastilla');
				$('#rectangle_bb3_p6').removeClass('rectangle_negre').addClass('rectangle_taronja');
			<?php }else { ?>
				$('#pastilla_bb3_p6').removeClass('pastilla').addClass('pastilla_incompleta');
				$('#rectangle_bb3_p6').removeClass('rectangle_taronja').addClass('rectangle_negre');
			<?php } ?>

			<?php if ($bb3_p7_completa) { ?>
				$('#pastilla_bb3_p7').removeClass().addClass('pastilla');
				$('#rectangle_bb3_p7').removeClass('rectangle_negre').addClass('rectangle_taronja');
			<?php }else { ?>
				$('#pastilla_bb3_p7').removeClass('pastilla').addClass('pastilla_incompleta');
				$('#rectangle_bb3_p7').removeClass('rectangle_taronja').addClass('rectangle_negre');
			<?php } ?>

			<?php if ($bb3_p8_completa) { ?>
				$('#pastilla_bb3_p8').removeClass('pastilla_incompleta').addClass('pastilla');
				$('#rectangle_bb3_p8').removeClass('rectangle_negre').addClass('rectangle_taronja');
			<?php }else { ?>
				$('#pastilla_bb3_p8').removeClass('pastilla').addClass('pastilla_incompleta');
				$('#rectangle_bb3_p8').removeClass('rectangle_taronja').addClass('rectangle_negre');
			<?php } ?>

			<?php if ($bb3_p9_completa) { ?>
				$('#pastilla_bb3_p9').removeClass('pastilla_incompleta').addClass('pastilla');
				$('#rectangle_bb3_p9').removeClass('rectangle_negre').addClass('rectangle_taronja');
			<?php }else { ?>
				$('#pastilla_bb3_p9').removeClass('pastilla').addClass('pastilla_incompleta');
				$('#rectangle_bb3_p9').removeClass('rectangle_taronja').addClass('rectangle_negre');
			<?php } ?>

			<?php if ($bb3_p10_completa) { ?>
				$('#pastilla_bb3_p10').removeClass('pastilla_incompleta').addClass('pastilla');
				$('#rectangle_bb3_p10').removeClass('rectangle_negre').addClass('rectangle_taronja');
			<?php }else { ?>
				$('#pastilla_bb3_p10').removeClass('pastilla').addClass('pastilla_incompleta');
				$('#rectangle_bb3_p10').removeClass('rectangle_taronja').addClass('rectangle_negre');
			<?php } ?>

			<?php if ($bb3_p11_completa) { ?>
				$('#pastilla_bb3_p11').removeClass('pastilla_incompleta').addClass('pastilla');
				$('#rectangle_bb3_p11').removeClass('rectangle_negre').addClass('rectangle_taronja');
			<?php }else { ?>
				$('#pastilla_bb3_p11').removeClass('pastilla').addClass('pastilla_incompleta');
				$('#rectangle_bb3_p11').removeClass('rectangle_taronja').addClass('rectangle_negre');
			<?php } ?>
		
		
			/*fi control colors pastilles preguntes*/
		
		
			<?php if ($bb == '') { ?>
				$("#mi_compania").show();
				$("#bb1").hide();
				$("#bb2").hide();
				$("#bb3").hide();
			<?php }elseif ($bb == 'bb1') { ?>
				$("#mi_compania").hide();
				$("#bb1").show();
				$("#bb2").hide();
				$("#bb3").hide();
				<?php switch ($pregunta) { 
					case "1" : ?>
						$("#bb1_p1").show();
						$("#bb1_p2").hide();
						$("#bb1_p3").hide();
						$("#bb1_p4").hide();
						$("#bb1_p5").hide();
						$("#bb1_p6").hide();
						$("#bb1_p7").hide();
						$("#bb1_p8").hide();
						$("#bb1_p9").hide();
						$("#bb1_p10").hide();
					<?php break; ?>
					<?php case 2 : ?>
						$("#bb1_p1").hide();
						$("#bb1_p2").show();
						$("#bb1_p3").hide();
						$("#bb1_p4").hide();
						$("#bb1_p5").hide();
						$("#bb1_p6").hide();
						$("#bb1_p7").hide();
						$("#bb1_p8").hide();
						$("#bb1_p9").hide();
						$("#bb1_p10").hide();
					<?php break; ?>
					<?php case 3 : ?>
						$("#bb1_p1").hide();
						$("#bb1_p2").hide();
						$("#bb1_p3").show();
						$("#bb1_p4").hide();
						$("#bb1_p5").hide();
						$("#bb1_p6").hide();
						$("#bb1_p7").hide();
						$("#bb1_p8").hide();
						$("#bb1_p9").hide();
						$("#bb1_p10").hide();
					<?php break; ?>
					<?php case 4 : ?>
						$("#bb1_p1").hide();
						$("#bb1_p2").hide();
						$("#bb1_p3").hide();
						$("#bb1_p4").show();
						$("#bb1_p5").hide();
						$("#bb1_p6").hide();
						$("#bb1_p7").hide();
						$("#bb1_p8").hide();
						$("#bb1_p9").hide();
						$("#bb1_p10").hide();
					<?php break; ?>
					<?php case 5 : ?>
						$("#bb1_p1").hide();
						$("#bb1_p2").hide();
						$("#bb1_p3").hide();
						$("#bb1_p4").hide();
						$("#bb1_p5").show();
						$("#bb1_p6").hide();
						$("#bb1_p7").hide();
						$("#bb1_p8").hide();
						$("#bb1_p9").hide();
						$("#bb1_p10").hide();
					<?php break; ?>
					<?php case 6 : ?>
						$("#bb1_p1").hide();
						$("#bb1_p2").hide();
						$("#bb1_p3").hide();
						$("#bb1_p4").hide();
						$("#bb1_p5").hide();
						$("#bb1_p6").show();
						$("#bb1_p7").hide();
						$("#bb1_p8").hide();
						$("#bb1_p9").hide();
						$("#bb1_p10").hide();
					<?php break; ?>
					<?php case 7 : ?>
						$("#bb1_p1").hide();
						$("#bb1_p2").hide();
						$("#bb1_p3").hide();
						$("#bb1_p4").hide();
						$("#bb1_p5").hide();
						$("#bb1_p6").hide();
						$("#bb1_p7").show();
						$("#bb1_p8").hide();
						$("#bb1_p9").hide();
						$("#bb1_p10").hide();
					<?php break; ?>
					<?php case 8 : ?>
						$("#bb1_p1").hide();
						$("#bb1_p2").hide();
						$("#bb1_p3").hide();
						$("#bb1_p4").hide();
						$("#bb1_p5").hide();
						$("#bb1_p6").hide();
						$("#bb1_p7").hide();
						$("#bb1_p8").show();
						$("#bb1_p9").hide();
						$("#bb1_p10").hide();
					<?php break; ?>
					<?php case 9 : ?>
						$("#bb1_p1").hide();
						$("#bb1_p2").hide();
						$("#bb1_p3").hide();
						$("#bb1_p4").hide();
						$("#bb1_p5").hide();
						$("#bb1_p6").hide();
						$("#bb1_p7").hide();
						$("#bb1_p8").hide();
						$("#bb1_p9").show();
						$("#bb1_p10").hide();
					<?php break; ?>
					<?php case 10 : ?>
						$("#bb1_p1").hide();
						$("#bb1_p2").hide();
						$("#bb1_p3").hide();
						$("#bb1_p4").hide();
						$("#bb1_p5").hide();
						$("#bb1_p6").hide();
						$("#bb1_p7").hide();
						$("#bb1_p8").hide();
						$("#bb1_p9").hide();
						$("#bb1_p10").show();
					<?php break; ?>
				<?php } ?>
			<?php }elseif ($bb == 'bb2') { ?>
				$("#mi_compania").hide();
				$("#bb1").hide();
				$("#bb2").show();
				$("#bb3").hide();
				<?php switch ($pregunta) { 
					case "1" : ?>
						$("#bb2_p1").show();
						$("#bb2_p2").hide();
						$("#bb2_p3").hide();
						$("#bb2_p4").hide();
						$("#bb2_p5").hide();
						$("#bb2_p6").hide();
						$("#bb2_p7").hide();
						$("#bb2_p8").hide();
						$("#bb2_p9").hide();
						$("#bb2_p10").hide();
						$("#bb2_p11").hide();
						$("#bb2_p12").hide();
					<?php break; ?>
					<?php case 2 : ?>
						$("#bb2_p1").hide();
						$("#bb2_p2").show();
						$("#bb2_p3").hide();
						$("#bb2_p4").hide();
						$("#bb2_p5").hide();
						$("#bb2_p6").hide();
						$("#bb2_p7").hide();
						$("#bb2_p8").hide();
						$("#bb2_p9").hide();
						$("#bb2_p10").hide();
						$("#bb2_p11").hide();
						$("#bb2_p12").hide();
					<?php break; ?>
					<?php case 3 : ?>
						$("#bb2_p1").hide();
						$("#bb2_p2").hide();
						$("#bb2_p3").show();
						$("#bb2_p4").hide();
						$("#bb2_p5").hide();
						$("#bb2_p6").hide();
						$("#bb2_p7").hide();
						$("#bb2_p8").hide();
						$("#bb2_p9").hide();
						$("#bb2_p10").hide();
						$("#bb2_p11").hide();
						$("#bb2_p12").hide();
					<?php break; ?>
					<?php case 4 : ?>
						$("#bb2_p1").hide();
						$("#bb2_p2").hide();
						$("#bb2_p3").hide();
						$("#bb2_p4").show();
						$("#bb2_p5").hide();
						$("#bb2_p6").hide();
						$("#bb2_p7").hide();
						$("#bb2_p8").hide();
						$("#bb2_p9").hide();
						$("#bb2_p10").hide();
						$("#bb2_p11").hide();
						$("#bb2_p12").hide();
					<?php break; ?>
					<?php case 5 : ?>
						$("#bb2_p1").hide();
						$("#bb2_p2").hide();
						$("#bb2_p3").hide();
						$("#bb2_p4").hide();
						$("#bb2_p5").show();
						$("#bb2_p6").hide();
						$("#bb2_p7").hide();
						$("#bb2_p8").hide();
						$("#bb2_p9").hide();
						$("#bb2_p10").hide();
						$("#bb2_p11").hide();
						$("#bb2_p12").hide();
					<?php break; ?>
					<?php case 6 : ?>
						$("#bb2_p1").hide();
						$("#bb2_p2").hide();
						$("#bb2_p3").hide();
						$("#bb2_p4").hide();
						$("#bb2_p5").hide();
						$("#bb2_p6").show();
						$("#bb2_p7").hide();
						$("#bb2_p8").hide();
						$("#bb2_p9").hide();
						$("#bb2_p10").hide();
						$("#bb2_p11").hide();
						$("#bb2_p12").hide();
					<?php break; ?>
					<?php case 7 : ?>
						$("#bb2_p1").hide();
						$("#bb2_p2").hide();
						$("#bb2_p3").hide();
						$("#bb2_p4").hide();
						$("#bb2_p5").hide();
						$("#bb2_p6").hide();
						$("#bb2_p7").show();
						$("#bb2_p8").hide();
						$("#bb2_p9").hide();
						$("#bb2_p10").hide();
						$("#bb2_p11").hide();
						$("#bb2_p12").hide();
					<?php break; ?>
					<?php case 8 : ?>
						$("#bb2_p1").hide();
						$("#bb2_p2").hide();
						$("#bb2_p3").hide();
						$("#bb2_p4").hide();
						$("#bb2_p5").hide();
						$("#bb2_p6").hide();
						$("#bb2_p7").hide();
						$("#bb2_p8").show();
						$("#bb2_p9").hide();
						$("#bb2_p10").hide();
						$("#bb2_p11").hide();
						$("#bb2_p12").hide();
					<?php break; ?>
					<?php case 9 : ?>
						$("#bb2_p1").hide();
						$("#bb2_p2").hide();
						$("#bb2_p3").hide();
						$("#bb2_p4").hide();
						$("#bb2_p5").hide();
						$("#bb2_p6").hide();
						$("#bb2_p7").hide();
						$("#bb2_p8").hide();
						$("#bb2_p9").show();
						$("#bb2_p10").hide();
						$("#bb2_p11").hide();
						$("#bb2_p12").hide();
					<?php break; ?>
					<?php case 10 : ?>
						$("#bb2_p1").hide();
						$("#bb2_p2").hide();
						$("#bb2_p3").hide();
						$("#bb2_p4").hide();
						$("#bb2_p5").hide();
						$("#bb2_p6").hide();
						$("#bb2_p7").hide();
						$("#bb2_p8").hide();
						$("#bb2_p9").hide();
						$("#bb2_p10").show();
						$("#bb2_p11").hide();
						$("#bb2_p12").hide();
					<?php break; ?>
					<?php case 11 : ?>
						$("#bb2_p1").hide();
						$("#bb2_p2").hide();
						$("#bb2_p3").hide();
						$("#bb2_p4").hide();
						$("#bb2_p5").hide();
						$("#bb2_p6").hide();
						$("#bb2_p7").hide();
						$("#bb2_p8").hide();
						$("#bb2_p9").hide();
						$("#bb2_p10").hide();
						$("#bb2_p11").show();
						$("#bb2_p12").hide();
					<?php break; ?>
					<?php case 12 : ?>
						$("#bb2_p1").hide();
						$("#bb2_p2").hide();
						$("#bb2_p3").hide();
						$("#bb2_p4").hide();
						$("#bb2_p5").hide();
						$("#bb2_p6").hide();
						$("#bb2_p7").hide();
						$("#bb2_p8").hide();
						$("#bb2_p9").hide();
						$("#bb2_p10").hide();
						$("#bb2_p11").hide();
						$("#bb2_p12").show();
					<?php break; ?>
				<?php } ?>
			<?php }elseif ($bb == 'bb3') { ?>
				$("#mi_compania").hide();
				$("#bb1").hide();
				$("#bb2").hide();
				$("#bb3").show();
				<?php switch ($pregunta) { 
					case "1" : ?>
						$("#bb3_p1").show();
						$("#bb3_p2").hide();
						$("#bb3_p3").hide();
						$("#bb3_p4").hide();
						$("#bb3_p5").hide();
						$("#bb3_p6").hide();
						$("#bb3_p7").hide();
						$("#bb3_p8").hide();
						$("#bb3_p9").hide();
						$("#bb3_p10").hide();
						$("#bb3_p11").hide();
					<?php break; ?>
					<?php case 2 : ?>
						$("#bb3_p1").hide();
						$("#bb3_p2").show();
						$("#bb3_p3").hide();
						$("#bb3_p4").hide();
						$("#bb3_p5").hide();
						$("#bb3_p6").hide();
						$("#bb3_p7").hide();
						$("#bb3_p8").hide();
						$("#bb3_p9").hide();
						$("#bb3_p10").hide();
						$("#bb3_p11").hide();
					<?php break; ?>
					<?php case 3 : ?>
						$("#bb3_p1").hide();
						$("#bb3_p2").hide();
						$("#bb3_p3").show();
						$("#bb3_p4").hide();
						$("#bb3_p5").hide();
						$("#bb3_p6").hide();
						$("#bb3_p7").hide();
						$("#bb3_p8").hide();
						$("#bb3_p9").hide();
						$("#bb3_p10").hide();
						$("#bb3_p11").hide();
					<?php break; ?>
					<?php case 4 : ?>
						$("#bb3_p1").hide();
						$("#bb3_p2").hide();
						$("#bb3_p3").hide();
						$("#bb3_p4").show();
						$("#bb3_p5").hide();
						$("#bb3_p6").hide();
						$("#bb3_p7").hide();
						$("#bb3_p8").hide();
						$("#bb3_p9").hide();
						$("#bb3_p10").hide();
						$("#bb3_p11").hide();
					<?php break; ?>
					<?php case 5 : ?>
						$("#bb3_p1").hide();
						$("#bb3_p2").hide();
						$("#bb3_p3").hide();
						$("#bb3_p4").hide();
						$("#bb3_p5").show();
						$("#bb3_p6").hide();
						$("#bb3_p7").hide();
						$("#bb3_p8").hide();
						$("#bb3_p9").hide();
						$("#bb3_p10").hide();
						$("#bb3_p11").hide();
					<?php break; ?>
					<?php case 6 : ?>
						$("#bb3_p1").hide();
						$("#bb3_p2").hide();
						$("#bb3_p3").hide();
						$("#bb3_p4").hide();
						$("#bb3_p5").hide();
						$("#bb3_p6").show();
						$("#bb3_p7").hide();
						$("#bb3_p8").hide();
						$("#bb3_p9").hide();
						$("#bb3_p10").hide();
						$("#bb3_p11").hide();
					<?php break; ?>
					<?php case 7 : ?>
						$("#bb3_p1").hide();
						$("#bb3_p2").hide();
						$("#bb3_p3").hide();
						$("#bb3_p4").hide();
						$("#bb3_p5").hide();
						$("#bb3_p6").hide();
						$("#bb3_p7").show();
						$("#bb3_p8").hide();
						$("#bb3_p9").hide();
						$("#bb3_p10").hide();
						$("#bb3_p11").hide();
					<?php break; ?>
					<?php case 8 : ?>
						$("#bb3_p1").hide();
						$("#bb3_p2").hide();
						$("#bb3_p3").hide();
						$("#bb3_p4").hide();
						$("#bb3_p5").hide();
						$("#bb3_p6").hide();
						$("#bb3_p7").hide();
						$("#bb3_p8").show();
						$("#bb3_p9").hide();
						$("#bb3_p10").hide();
						$("#bb3_p11").hide();
					<?php break; ?>
					<?php case 9 : ?>
						$("#bb3_p1").hide();
						$("#bb3_p2").hide();
						$("#bb3_p3").hide();
						$("#bb3_p4").hide();
						$("#bb3_p5").hide();
						$("#bb3_p6").hide();
						$("#bb3_p7").hide();
						$("#bb3_p8").hide();
						$("#bb3_p9").show();
						$("#bb3_p10").hide();
						$("#bb3_p11").hide();
					<?php break; ?>
					<?php case 10 : ?>
						$("#bb3_p1").hide();
						$("#bb3_p2").hide();
						$("#bb3_p3").hide();
						$("#bb3_p4").hide();
						$("#bb3_p5").hide();
						$("#bb3_p6").hide();
						$("#bb3_p7").hide();
						$("#bb3_p8").hide();
						$("#bb3_p9").hide();
						$("#bb3_p10").show();
						$("#bb3_p11").hide();
					<?php break; ?>
					<?php case 11 : ?>
						$("#bb3_p1").hide();
						$("#bb3_p2").hide();
						$("#bb3_p3").hide();
						$("#bb3_p4").hide();
						$("#bb3_p5").hide();
						$("#bb3_p6").hide();
						$("#bb3_p7").hide();
						$("#bb3_p8").hide();
						$("#bb3_p9").hide();
						$("#bb3_p10").hide();
						$("#bb3_p11").show();
					<?php break; ?>
				<?php } ?>
			<?php } ?>
		});
			function canvia_seccio(identificador){
				if (identificador=="btn_compania"){
					$("#mi_compania").show();
					$("#bb1").hide();
					$("#bb2").hide();
					$("#bb3").hide();
					$("#circhotframe", window.parent.document).height(document.body.scrollHeight + 250);
				}else if (identificador=="btn_bb1"){
					$("#mi_compania").hide();
					$("#bb1").show();
					$("#bb2").hide();
					$("#bb3").hide();
					$("#circhotframe", window.parent.document).height(document.body.scrollHeight + 250);
				}else if (identificador=="btn_bb2"){
					$("#mi_compania").hide();
					$("#bb1").hide();
					$("#bb2").show();
					$("#bb3").hide();
					$("#circhotframe", window.parent.document).height(document.body.scrollHeight + 250);
				}else if (identificador=="btn_bb3"){
					$("#mi_compania").hide();
					$("#bb1").hide();
					$("#bb2").hide();
					$("#bb3").show();
					$("#circhotframe", window.parent.document).height(document.body.scrollHeight + 250);
				}
			}
		function visibilitat(id) {
			switch(id) {
				case "bb1_p1":
					$("#bb1_p1").show();
					$("#bb1_p2").hide();
					$("#bb1_p3").hide();
					$("#bb1_p4").hide();
					$("#bb1_p5").hide();
					$("#bb1_p6").hide();
					$("#bb1_p7").hide();
					$("#bb1_p8").hide();
					$("#bb1_p9").hide();
					$("#bb1_p10").hide();
					$("#circhotframe", window.parent.document).height(document.body.scrollHeight + 250);
					break;
				case "bb1_p2":
					$("#bb1_p1").hide();
					$("#bb1_p2").show();
					$("#bb1_p3").hide();
					$("#bb1_p4").hide();
					$("#bb1_p5").hide();
					$("#bb1_p6").hide();
					$("#bb1_p7").hide();
					$("#bb1_p8").hide();
					$("#bb1_p9").hide();
					$("#bb1_p10").hide();
					$("#circhotframe", window.parent.document).height(document.body.scrollHeight + 250);
					break;
				case "bb1_p3":
					$("#bb1_p1").hide();
					$("#bb1_p2").hide();
					$("#bb1_p3").show();
					$("#bb1_p4").hide();
					$("#bb1_p5").hide();
					$("#bb1_p6").hide();
					$("#bb1_p7").hide();
					$("#bb1_p8").hide();
					$("#bb1_p9").hide();
					$("#bb1_p10").hide();
					$("#circhotframe", window.parent.document).height(document.body.scrollHeight + 250);
					break;
				case "bb1_p4":
					$("#bb1_p1").hide();
					$("#bb1_p2").hide();
					$("#bb1_p3").hide();
					$("#bb1_p4").show();
					$("#bb1_p5").hide();
					$("#bb1_p6").hide();
					$("#bb1_p7").hide();
					$("#bb1_p8").hide();
					$("#bb1_p9").hide();
					$("#bb1_p10").hide();
					$("#circhotframe", window.parent.document).height(document.body.scrollHeight + 250);
					break;
				case "bb1_p5":
					$("#bb1_p1").hide();
					$("#bb1_p2").hide();
					$("#bb1_p3").hide();
					$("#bb1_p4").hide();
					$("#bb1_p5").show();
					$("#bb1_p6").hide();
					$("#bb1_p7").hide();
					$("#bb1_p8").hide();
					$("#bb1_p9").hide();
					$("#bb1_p10").hide();
					$("#circhotframe", window.parent.document).height(document.body.scrollHeight + 250);
					break;
				case "bb1_p6":
					$("#bb1_p1").hide();
					$("#bb1_p2").hide();
					$("#bb1_p3").hide();
					$("#bb1_p4").hide();
					$("#bb1_p5").hide();
					$("#bb1_p6").show();
					$("#bb1_p7").hide();
					$("#bb1_p8").hide();
					$("#bb1_p9").hide();
					$("#bb1_p10").hide();
					$("#circhotframe", window.parent.document).height(document.body.scrollHeight + 250);
					break;	
				case "bb1_p7":
					$("#bb1_p1").hide();
					$("#bb1_p2").hide();
					$("#bb1_p3").hide();
					$("#bb1_p4").hide();
					$("#bb1_p5").hide();
					$("#bb1_p6").hide();
					$("#bb1_p7").show();
					$("#bb1_p8").hide();
					$("#bb1_p9").hide();
					$("#bb1_p10").hide();
					$("#circhotframe", window.parent.document).height(document.body.scrollHeight + 250);
					break;	
				case "bb1_p8":
					$("#bb1_p1").hide();
					$("#bb1_p2").hide();
					$("#bb1_p3").hide();
					$("#bb1_p4").hide();
					$("#bb1_p5").hide();
					$("#bb1_p6").hide();
					$("#bb1_p7").hide();
					$("#bb1_p8").show();
					$("#bb1_p9").hide();
					$("#bb1_p10").hide();
					$("#circhotframe", window.parent.document).height(document.body.scrollHeight + 250);
					break;	
				case "bb1_p9":
					$("#bb1_p1").hide();
					$("#bb1_p2").hide();
					$("#bb1_p3").hide();
					$("#bb1_p4").hide();
					$("#bb1_p5").hide();
					$("#bb1_p6").hide();
					$("#bb1_p7").hide();
					$("#bb1_p8").hide();
					$("#bb1_p9").show();
					$("#bb1_p10").hide();
					$("#circhotframe", window.parent.document).height(document.body.scrollHeight + 250);
					break;	
				case "bb1_p10":
					$("#bb1_p1").hide();
					$("#bb1_p2").hide();
					$("#bb1_p3").hide();
					$("#bb1_p4").hide();
					$("#bb1_p5").hide();
					$("#bb1_p6").hide();
					$("#bb1_p7").hide();
					$("#bb1_p8").hide();
					$("#bb1_p9").hide();
					$("#bb1_p10").show();
					$("#circhotframe", window.parent.document).height(document.body.scrollHeight + 250);
					break;		
				case "bb2_p1":
					$("#bb2_p1").show();
					$("#bb2_p2").hide();
					$("#bb2_p3").hide();
					$("#bb2_p4").hide();
					$("#bb2_p5").hide();
					$("#bb2_p6").hide();
					$("#bb2_p7").hide();
					$("#bb2_p8").hide();
					$("#bb2_p9").hide();
					$("#bb2_p10").hide();
					$("#bb2_p11").hide();
					$("#bb2_p12").hide();
					$("#circhotframe", window.parent.document).height(document.body.scrollHeight + 250);
					break;
				case "bb2_p2":
					$("#bb2_p1").hide();
					$("#bb2_p2").show();
					$("#bb2_p3").hide();
					$("#bb2_p4").hide();
					$("#bb2_p5").hide();
					$("#bb2_p6").hide();
					$("#bb2_p7").hide();
					$("#bb2_p8").hide();
					$("#bb2_p9").hide();
					$("#bb2_p10").hide();
					$("#bb2_p11").hide();
					$("#bb2_p12").hide();
					$("#circhotframe", window.parent.document).height(document.body.scrollHeight + 250);
					break;
				case "bb2_p3":
					$("#bb2_p1").hide();
					$("#bb2_p2").hide();
					$("#bb2_p3").show();
					$("#bb2_p4").hide();
					$("#bb2_p5").hide();
					$("#bb2_p6").hide();
					$("#bb2_p7").hide();
					$("#bb2_p8").hide();
					$("#bb2_p9").hide();
					$("#bb2_p10").hide();
					$("#bb2_p11").hide();
					$("#bb2_p12").hide();
					$("#circhotframe", window.parent.document).height(document.body.scrollHeight + 250);
					break;
				case "bb2_p4":
					$("#bb2_p1").hide();
					$("#bb2_p2").hide();
					$("#bb2_p3").hide();
					$("#bb2_p4").show();
					$("#bb2_p5").hide();
					$("#bb2_p6").hide();
					$("#bb2_p7").hide();
					$("#bb2_p8").hide();
					$("#bb2_p9").hide();
					$("#bb2_p10").hide();
					$("#bb2_p11").hide();
					$("#bb2_p12").hide();
					$("#circhotframe", window.parent.document).height(document.body.scrollHeight + 250);
					break;
				case "bb2_p5":
					$("#bb2_p1").hide();
					$("#bb2_p2").hide();
					$("#bb2_p3").hide();
					$("#bb2_p4").hide();
					$("#bb2_p5").show();
					$("#bb2_p6").hide();
					$("#bb2_p7").hide();
					$("#bb2_p8").hide();
					$("#bb2_p9").hide();
					$("#bb2_p10").hide();
					$("#bb2_p11").hide();
					$("#bb2_p12").hide();
					$("#circhotframe", window.parent.document).height(document.body.scrollHeight + 250);
					break;
				case "bb2_p6":
					$("#bb2_p1").hide();
					$("#bb2_p2").hide();
					$("#bb2_p3").hide();
					$("#bb2_p4").hide();
					$("#bb2_p5").hide();
					$("#bb2_p6").show();
					$("#bb2_p7").hide();
					$("#bb2_p8").hide();
					$("#bb2_p9").hide();
					$("#bb2_p10").hide();
					$("#bb2_p11").hide();
					$("#bb2_p12").hide();
					$("#circhotframe", window.parent.document).height(document.body.scrollHeight + 250);
					break;	
				case "bb2_p7":
					$("#bb2_p1").hide();
					$("#bb2_p2").hide();
					$("#bb2_p3").hide();
					$("#bb2_p4").hide();
					$("#bb2_p5").hide();
					$("#bb2_p6").hide();
					$("#bb2_p7").show();
					$("#bb2_p8").hide();
					$("#bb2_p9").hide();
					$("#bb2_p10").hide();
					$("#bb2_p11").hide();
					$("#bb2_p12").hide();
					$("#bb2_p12").hide();
					$("#circhotframe", window.parent.document).height(document.body.scrollHeight + 250);
					break;	
				case "bb2_p8":
					$("#bb2_p1").hide();
					$("#bb2_p2").hide();
					$("#bb2_p3").hide();
					$("#bb2_p4").hide();
					$("#bb2_p5").hide();
					$("#bb2_p6").hide();
					$("#bb2_p7").hide();
					$("#bb2_p8").show();
					$("#bb2_p9").hide();
					$("#bb2_p10").hide();
					$("#bb2_p11").hide();
					$("#bb2_p12").hide();
					$("#circhotframe", window.parent.document).height(document.body.scrollHeight + 250);
					break;	
				case "bb2_p9":
					$("#bb2_p1").hide();
					$("#bb2_p2").hide();
					$("#bb2_p3").hide();
					$("#bb2_p4").hide();
					$("#bb2_p5").hide();
					$("#bb2_p6").hide();
					$("#bb2_p7").hide();
					$("#bb2_p8").hide();
					$("#bb2_p9").show();
					$("#bb2_p10").hide();
					$("#bb2_p11").hide();
					$("#bb2_p12").hide();
					$("#circhotframe", window.parent.document).height(document.body.scrollHeight + 250);
					break;	
				case "bb2_p10":
					$("#bb2_p1").hide();
					$("#bb2_p2").hide();
					$("#bb2_p3").hide();
					$("#bb2_p4").hide();
					$("#bb2_p5").hide();
					$("#bb2_p6").hide();
					$("#bb2_p7").hide();
					$("#bb2_p8").hide();
					$("#bb2_p9").hide();
					$("#bb2_p10").show();
					$("#bb2_p11").hide();
					$("#bb2_p12").hide();
					$("#circhotframe", window.parent.document).height(document.body.scrollHeight + 250);
					break;	
				case "bb2_p11":
					$("#bb2_p1").hide();
					$("#bb2_p2").hide();
					$("#bb2_p3").hide();
					$("#bb2_p4").hide();
					$("#bb2_p5").hide();
					$("#bb2_p6").hide();
					$("#bb2_p7").hide();
					$("#bb2_p8").hide();
					$("#bb2_p9").hide();
					$("#bb2_p10").hide();
					$("#bb2_p11").show();
					$("#bb2_p12").hide();
					$("#circhotframe", window.parent.document).height(document.body.scrollHeight + 250);
					break;	
				case "bb2_p12":
					$("#bb2_p1").hide();
					$("#bb2_p2").hide();
					$("#bb2_p3").hide();
					$("#bb2_p4").hide();
					$("#bb2_p5").hide();
					$("#bb2_p6").hide();
					$("#bb2_p7").hide();
					$("#bb2_p8").hide();
					$("#bb2_p9").hide();
					$("#bb2_p10").hide();
					$("#bb2_p11").hide();
					$("#bb2_p12").show();
					$("#circhotframe", window.parent.document).height(document.body.scrollHeight + 250);
					break;		
				case "bb3_p1":
					$("#bb3_p1").show();
					$("#bb3_p2").hide();
					$("#bb3_p3").hide();
					$("#bb3_p4").hide();
					$("#bb3_p5").hide();
					$("#bb3_p6").hide();
					$("#bb3_p7").hide();
					$("#bb3_p8").hide();
					$("#bb3_p9").hide();
					$("#bb3_p10").hide();
					$("#bb3_p11").hide();
					$("#circhotframe", window.parent.document).height(document.body.scrollHeight + 250);
					break;
				case "bb3_p2":
					$("#bb3_p1").hide();
					$("#bb3_p2").show();
					$("#bb3_p3").hide();
					$("#bb3_p4").hide();
					$("#bb3_p5").hide();
					$("#bb3_p6").hide();
					$("#bb3_p7").hide();
					$("#bb3_p8").hide();
					$("#bb3_p9").hide();
					$("#bb3_p10").hide();
					$("#bb3_p11").hide();
					$("#circhotframe", window.parent.document).height(document.body.scrollHeight + 250);
					break;
				case "bb3_p3":
					$("#bb3_p1").hide();
					$("#bb3_p2").hide();
					$("#bb3_p3").show();
					$("#bb3_p4").hide();
					$("#bb3_p5").hide();
					$("#bb3_p6").hide();
					$("#bb3_p7").hide();
					$("#bb3_p8").hide();
					$("#bb3_p9").hide();
					$("#bb3_p10").hide();
					$("#bb3_p11").hide();
					$("#circhotframe", window.parent.document).height(document.body.scrollHeight + 250);
					break;
				case "bb3_p4":
					$("#bb3_p1").hide();
					$("#bb3_p2").hide();
					$("#bb3_p3").hide();
					$("#bb3_p4").show();
					$("#bb3_p5").hide();
					$("#bb3_p6").hide();
					$("#bb3_p7").hide();
					$("#bb3_p8").hide();
					$("#bb3_p9").hide();
					$("#bb3_p10").hide();
					$("#bb3_p11").hide();
					$("#circhotframe", window.parent.document).height(document.body.scrollHeight + 250);
					break;
				case "bb3_p5":
					$("#bb3_p1").hide();
					$("#bb3_p2").hide();
					$("#bb3_p3").hide();
					$("#bb3_p4").hide();
					$("#bb3_p5").show();
					$("#bb3_p6").hide();
					$("#bb3_p7").hide();
					$("#bb3_p8").hide();
					$("#bb3_p9").hide();
					$("#bb3_p10").hide();
					$("#bb3_p11").hide();
					$("#circhotframe", window.parent.document).height(document.body.scrollHeight + 250);
					break;
				case "bb3_p6":
					$("#bb3_p1").hide();
					$("#bb3_p2").hide();
					$("#bb3_p3").hide();
					$("#bb3_p4").hide();
					$("#bb3_p5").hide();
					$("#bb3_p6").show();
					$("#bb3_p7").hide();
					$("#bb3_p8").hide();
					$("#bb3_p9").hide();
					$("#bb3_p10").hide();
					$("#bb3_p11").hide();
					$("#circhotframe", window.parent.document).height(document.body.scrollHeight + 250);
					break;	
				case "bb3_p7":
					$("#bb3_p1").hide();
					$("#bb3_p2").hide();
					$("#bb3_p3").hide();
					$("#bb3_p4").hide();
					$("#bb3_p5").hide();
					$("#bb3_p6").hide();
					$("#bb3_p7").show();
					$("#bb3_p8").hide();
					$("#bb3_p9").hide();
					$("#bb3_p10").hide();
					$("#bb3_p11").hide();
					$("#bb3_p12").hide();
					$("#circhotframe", window.parent.document).height(document.body.scrollHeight + 250);
					break;	
				case "bb3_p8":
					$("#bb3_p1").hide();
					$("#bb3_p2").hide();
					$("#bb3_p3").hide();
					$("#bb3_p4").hide();
					$("#bb3_p5").hide();
					$("#bb3_p6").hide();
					$("#bb3_p7").hide();
					$("#bb3_p8").show();
					$("#bb3_p9").hide();
					$("#bb3_p10").hide();
					$("#bb3_p11").hide();
					$("#circhotframe", window.parent.document).height(document.body.scrollHeight + 250);
					break;	
				case "bb3_p9":
					$("#bb3_p1").hide();
					$("#bb3_p2").hide();
					$("#bb3_p3").hide();
					$("#bb3_p4").hide();
					$("#bb3_p5").hide();
					$("#bb3_p6").hide();
					$("#bb3_p7").hide();
					$("#bb3_p8").hide();
					$("#bb3_p9").show();
					$("#bb3_p10").hide();
					$("#bb3_p11").hide();
					$("#circhotframe", window.parent.document).height(document.body.scrollHeight + 250);
					break;	
				case "bb3_p10":
					$("#bb3_p1").hide();
					$("#bb3_p2").hide();
					$("#bb3_p3").hide();
					$("#bb3_p4").hide();
					$("#bb3_p5").hide();
					$("#bb3_p6").hide();
					$("#bb3_p7").hide();
					$("#bb3_p8").hide();
					$("#bb3_p9").hide();
					$("#bb3_p10").show();
					$("#bb3_p11").hide();
					$("#circhotframe", window.parent.document).height(document.body.scrollHeight + 250);
					break;	
				case "bb3_p11":
					$("#bb3_p1").hide();
					$("#bb3_p2").hide();
					$("#bb3_p3").hide();
					$("#bb3_p4").hide();
					$("#bb3_p5").hide();
					$("#bb3_p6").hide();
					$("#bb3_p7").hide();
					$("#bb3_p8").hide();
					$("#bb3_p9").hide();
					$("#bb3_p10").hide();
					$("#bb3_p11").show();
					$("#circhotframe", window.parent.document).height(document.body.scrollHeight + 250);
					break;		
			}
		}
	
	
	

/***** GUARDAR I COMPROBAR PREGUNTES ******/
function guarda_pregunta (pregunta) {
	var denominacio = encodeURIComponent($("#nom_compania").val().replace(",","\,"));
	switch (pregunta){
		case 'bb1_p1':
			var bb1_p1_1 = parseFloat($("#bb1_p1_1").val().split('.').join('').replace(',','.'));
			var bb1_p1_2 = parseFloat($("#bb1_p1_2").val().split('.').join('').replace(',','.'));
			var bb1_p1_3 = parseFloat($("#bb1_p1_3").val().split('.').join('').replace(',','.'));
			if ($("#bb1_p1_1").val().length==0 && bb1_p1_1>=0) $("#bb1_p1_1").css('border', '1px solid red');
			else $("#bb1_p1_1").css('border', '1px dashed #bbbcc0');
			
			if ($("#bb1_p1_2").val().length==0 && bb1_p1_2>=0) $("#bb1_p1_2").css('border', '1px solid red');
			else $("#bb1_p1_2").css('border', '1px dashed #bbbcc0');
			
			if ($("#bb1_p1_3").val().length==0 && bb1_p1_3>=0) $("#bb1_p1_3").css('border', '1px solid red');
			else $("#bb1_p1_3").css('border', '1px dashed #bbbcc0');
			
			
			if ($("#bb1_p1_1").val().length>0 && $("#bb1_p1_2").val().length>0 && $("#bb1_p1_3").val().length>0 && bb1_p1_1>=0 && bb1_p1_2>=0 && bb1_p1_3>=0) {
				//EMMAGATZEMAM RESULTAT
				var postdata = "denominacio="+denominacio+"&pregunta=bb1_p1&bb1_p1_1="+bb1_p1_1+"&bb1_p1_2="+bb1_p1_2+"&bb1_p1_3="+bb1_p1_3;
				$.ajax({

					type: "POST",
					url: "ajax_preguntes_usu.php",
					data: postdata,
					success: function(result) {
						if (result!="ko") document.location.href="icirchot_form_usu_es.php?actiu=bb1&p=2&usu_joomla=<?php echo $usu_joomla . ($terms==1 ? '&terms=ok' : '').($es_patrono==1 ? ' &es_patrono=1' : ""); ?>";
						//else document.getElementById("resultats").innerHTML=result;
						//else document.location="ifinances_resultats.php?id_form="+result;
						else {
								 alert(result);
						}
					}	
				});
			}else if(bb1_p1_1<0 || bb1_p1_2<0 || bb1_p1_3<0){
				
				$("#error_bb1_p1").html('* Los valores deben ser positivos');
			}else{
				$("#error_bb1_p1").html('* Campos obligatorios');
			}
			
			break;
		case 'bb1_p2':
			var bb1_p2_1 = parseFloat($("#bb1_p2_1").val().replace('.','').replace(',','.'));
			var bb1_p2_2 = parseFloat($("#bb1_p2_2").val().replace('.','').replace(',','.'));
			var bb1_p2_3 = parseFloat($("#bb1_p2_3").val().replace('.','').replace(',','.'));
			
			/*TAULA DESAGREGACIÓ ESTABLIMENTS */
			var ids = Array();
			var bb1_p2_1h = Array();
			var bb1_p2_2h = Array();
			var bb1_p2_3h = Array();
			var errors = 0;

			var table = $("#table_bb1_p2").DataTable();
			table.rows().every(function(rowIdx, tableLoop, rowLoop) {
				var cell_id = table.cell({ row: rowIdx, column: 0 }).node();
				ids.push($('input', cell_id).val().replace('.','').replace(',','.'));
				var cell_1 = table.cell({ row: rowIdx, column: 2 }).node();
				bb1_p2_1h.push($('input', cell_1).val().replace('.','').replace(',','.'));
				var cell_2 = table.cell({ row: rowIdx, column: 4 }).node();
				bb1_p2_2h.push($('input', cell_2).val().replace('.','').replace(',','.'));
				var cell_3 = table.cell({ row: rowIdx, column: 6 }).node();
				bb1_p2_3h.push($('input', cell_3).val().replace('.','').replace(',','.'));
				
				if ($('input', cell_1).val().length>0 && parseFloat($('input', cell_1).val().replace('.','').replace(',','.'))>100 || parseFloat($('input', cell_1).val().replace('.','').replace(',','.'))<0){
					errors++;
					$('input', cell_1).css('border', '1px solid red');
				}
			   if ($('input', cell_2).val().length>0 && parseFloat($('input', cell_2).val().replace('.','').replace(',','.'))>100 || parseFloat($('input', cell_2).val().replace('.','').replace(',','.'))<0){
					errors++;
					$('input', cell_2).css('border', '1px solid red');
				}
			   if ($('input', cell_3).val().length>0 && parseFloat($('input', cell_3).val().replace('.','').replace(',','.'))>100 || parseFloat($('input', cell_3).val().replace('.','').replace(',','.'))<0){
					errors++;
					$('input', cell_3).css('border', '1px solid red');
				}
				//console.log($('input', cell).val());
			  /*if ($(data[data.length - 1]).prop("checked")) {
				exportedRows.push(data.slice(0, -1));
			  }*/
			});
			if ($("#bb1_p2_1").val().length==0 || bb1_p2_1<0 || bb1_p2_1>100) $("#bb1_p2_1").css('border', '1px solid red');	
			else $("#bb1_p2_1").css('border', '1px dashed #bbbcc0');
			
			if ($("#bb1_p2_2").val().length==0 || bb1_p2_2<0 || bb1_p2_2>100) $("#bb1_p2_2").css('border', '1px solid red');
			else $("#bb1_p2_2").css('border', '1px dashed #bbbcc0');
			
			if ($("#bb1_p2_3").val().length==0 || bb1_p2_3<0 || bb1_p2_3>100) $("#bb1_p2_3").css('border', '1px solid red');
			else $("#bb1_p2_3").css('border', '1px dashed #bbbcc0');
			
			
			if ($("#bb1_p2_1").val().length==0 || $("#bb1_p2_2").val().length==0 ||$("#bb1_p2_3").val().length==0) $("#error_bb1_p2").html('* Campos obligatorios');
			else if ( bb1_p2_1<0 || bb1_p2_1>100 || bb1_p2_2<0 || bb1_p2_2>100 || bb1_p2_3<0 || bb1_p2_3>100 || errors>0) $("#error_bb1_p2").html('* Los valores deben ser positivos e iguales o inferiores a 100%');
			//else if (parseFloat(bb1_p2_1) + parseFloat(bb1_p2_2) + parseFloat(bb1_p2_3) > 100) $("#error_bb1_p2").html('* Porcentaje total mayor que 100');
			
			else{
				//EMMAGATZEMAM RESULTAT
				var postdata = "denominacio="+denominacio+"&pregunta=bb1_p2&bb1_p2_1="+bb1_p2_1+"&bb1_p2_2="+bb1_p2_2+"&bb1_p2_3="+bb1_p2_3+"&bb1_p2_1h="+bb1_p2_1h+"&bb1_p2_2h="+bb1_p2_2h+"&bb1_p2_3h="+bb1_p2_3h+"&ids="+ids;
				$.ajax({

					type: "POST",
					url: "ajax_preguntes_usu.php",
					data: postdata,
					success: function(result) {
						if (result!="ko") document.location.href="icirchot_form_usu_es.php?actiu=bb1&p=3&usu_joomla=<?php echo $usu_joomla. ($terms==1 ? '&terms=ok' : '') . ($es_patrono==1 ? ' &es_patrono=1' : ""); ?>";
						//else document.getElementById("resultats").innerHTML=result;
						//else document.location="ifinances_resultats.php?id_form="+result;
						else {
								 alert(result);
						}
					}	
				});
				
			}
			break;
			
		case 'bb1_p3':
			var bb1_p3_1 = $("#bb1_p3_1").prop('checked');
			var bb1_p3_2 = $("#bb1_p3_2").prop('checked');
			var bb1_p3_3 = $("#bb1_p3_3").prop('checked');
			var bb1_p3_4 = $("#bb1_p3_4").prop('checked');
			var bb1_p3_5 = $("#bb1_p3_5").prop('checked');
			
			if (!bb1_p3_1 && !bb1_p3_2 && !bb1_p3_3 && !bb1_p3_4 && !bb1_p3_5)  $("#error_bb1_p3").html('* Seleccionar al menos una de las opciones');
			else {
				//EMMAGATZEMAM RESULTAT
				var postdata = "denominacio="+denominacio+"&pregunta=bb1_p3&bb1_p3_1="+bb1_p3_1+"&bb1_p3_2="+bb1_p3_2+"&bb1_p3_3="+bb1_p3_3+"&bb1_p3_4="+bb1_p3_4+"&bb1_p3_5="+bb1_p3_5;
				$.ajax({

					type: "POST",
					url: "ajax_preguntes_usu.php",
					data: postdata,
					success: function(result) {
						if (result!="ko") document.location.href="icirchot_form_usu_es.php?actiu=bb1&p=4&usu_joomla=<?php echo $usu_joomla. ($terms==1 ? '&terms=ok' : '') . ($es_patrono==1 ? ' &es_patrono=1' : ""); ?>";
						//else document.getElementById("resultats").innerHTML=result;
						//else document.location="ifinances_resultats.php?id_form="+result;
						else {
								 alert(result);
						}
					}	
				});
			}
			break;
			
		case 'bb1_p4':
			var bb1_p4_1 = $("input[name='bb1_p4_1[]']:checked").val();
			var bb1_p4_2 = $("input[name='bb1_p4_2[]']:checked").val();
			var bb1_p4_3 = $("input[name='bb1_p4_3[]']:checked").val();
			var bb1_p4_4 = $("input[name='bb1_p4_4[]']:checked").val();
			var bb1_p4_5 = $("input[name='bb1_p4_5[]']:checked").val();

			if (bb1_p4_1==undefined
			   || bb1_p4_2==undefined
			   || bb1_p4_3==undefined
			   || bb1_p4_4==undefined
			   || bb1_p4_5==undefined)  $("#error_bb1_p4").html('* Seleccionar una de las opciones para cada uno de los aspectos');
			else {
				//EMMAGATZEMAM RESULTAT
				var postdata = "denominacio="+denominacio+"&pregunta=bb1_p4&bb1_p4_1="+bb1_p4_1+"&bb1_p4_2="+bb1_p4_2+"&bb1_p4_3="+bb1_p4_3+"&bb1_p4_4="+bb1_p4_4+"&bb1_p4_5="+bb1_p4_5;
				$.ajax({

					type: "POST",
					url: "ajax_preguntes_usu.php",
					data: postdata,
					success: function(result) {
						if (result!="ko") document.location.href="icirchot_form_usu_es.php?actiu=bb1&p=5&usu_joomla=<?php echo $usu_joomla. ($terms==1 ? '&terms=ok' : '') . ($es_patrono==1 ? ' &es_patrono=1' : ""); ?>";
						//else document.getElementById("resultats").innerHTML=result;
						//else document.location="ifinances_resultats.php?id_form="+result;
						else {
								 alert(result);
						}
					}	
				});
			}
			break;
		case 'bb1_p5':
			var bb1_p5_1 = parseFloat($("#bb1_p5_1").val().replace('.','').replace(',','.'));
			if ($("#bb1_p5_1").val().length==0 || bb1_p5_1<0 || bb1_p5_1>100) $("#bb1_p5_1").css('border', '1px solid red');	
			else $("#bb1_p5_1").css('border', '1px dashed #bbbcc0');
			
			if ($("#bb1_p5_1").val().length==0) $("#error_bb1_p5").html('* Campos obligatorios');
			else if ( bb1_p5_1<0 || bb1_p5_1>100) $("#error_bb1_p5").html('* Los valores deben ser positivos e iguales o inferiores a 100%');
			
			else{
				//EMMAGATZEMAM RESULTAT
				var postdata = "denominacio="+denominacio+"&pregunta=bb1_p5&bb1_p5_1="+bb1_p5_1;
				$.ajax({

					type: "POST",
					url: "ajax_preguntes_usu.php",
					data: postdata,
					success: function(result) {
						if (result!="ko") document.location.href="icirchot_form_usu_es.php?actiu=bb1&p=6&usu_joomla=<?php echo $usu_joomla. ($terms==1 ? '&terms=ok' : '') . ($es_patrono==1 ? ' &es_patrono=1' : ""); ?>";
						//else document.getElementById("resultats").innerHTML=result;
						//else document.location="ifinances_resultats.php?id_form="+result;
						else {
								 alert(result);
						}
					}	
				});
				
			}
			break;
		case 'bb1_p6':
			var bb1_p6_1 = $("input[name='bb1_p6_1[]']:checked").val();
			var bb1_p6_2 = $("input[name='bb1_p6_2[]']:checked").val();
			var bb1_p6_3 = $("input[name='bb1_p6_3[]']:checked").val();
			var bb1_p6_4 = $("input[name='bb1_p6_4[]']:checked").val();
			var bb1_p6_5 = $("input[name='bb1_p6_5[]']:checked").val();
			var bb1_p6_6 = $("input[name='bb1_p6_6[]']:checked").val();
			var bb1_p6_7 = $("input[name='bb1_p6_7[]']:checked").val();
			
			/****DESAGREGACIÓ ESTABLIMENTS ****/
			var bb1_p6_1h = Array();
			var bb1_p6_2h = Array();
			var bb1_p6_3h = Array();
			var bb1_p6_4h = Array();
			var bb1_p6_5h = Array();
			var bb1_p6_6h = Array();
			var bb1_p6_7h = Array();
			var ids = Array();
			<?php for ($i=0; $i<count($array_hotels); $i++) { ?>
				ids.push(<?php echo $array_hotels[$i]["id"]; ?>);
				bb1_p6_1h.push($("#bb1_p6_1_h<?php echo $array_hotels[$i]["id"]; ?>").val());
				bb1_p6_2h.push($("#bb1_p6_2_h<?php echo $array_hotels[$i]["id"]; ?>").val());
				bb1_p6_3h.push($("#bb1_p6_3_h<?php echo $array_hotels[$i]["id"]; ?>").val());
				bb1_p6_4h.push($("#bb1_p6_4_h<?php echo $array_hotels[$i]["id"]; ?>").val());
				bb1_p6_5h.push($("#bb1_p6_5_h<?php echo $array_hotels[$i]["id"]; ?>").val());
				bb1_p6_6h.push($("#bb1_p6_6_h<?php echo $array_hotels[$i]["id"]; ?>").val());
				bb1_p6_7h.push($("#bb1_p6_7_h<?php echo $array_hotels[$i]["id"]; ?>").val());
			<?php } ?>
			if (bb1_p6_1==undefined || bb1_p6_2==undefined || bb1_p6_3==undefined || bb1_p6_4==undefined || bb1_p6_5==undefined || bb1_p6_6==undefined || bb1_p6_7==undefined)  $("#error_bb1_p6").html('* Seleccionar una de las opciones para cada uno de los procesos');
			else {
				//EMMAGATZEMAM RESULTAT
				var postdata = "denominacio="+denominacio+"&pregunta=bb1_p6&bb1_p6_1="+bb1_p6_1+"&bb1_p6_2="+bb1_p6_2+"&bb1_p6_3="+bb1_p6_3+"&bb1_p6_4="+bb1_p6_4+"&bb1_p6_5="+bb1_p6_5+"&bb1_p6_6="+bb1_p6_6+"&bb1_p6_7="+bb1_p6_7+"&bb1_p6_1h="+bb1_p6_1h+"&bb1_p6_2h="+bb1_p6_2h+"&bb1_p6_3h="+bb1_p6_3h+"&bb1_p6_4h="+bb1_p6_4h+"&bb1_p6_5h="+bb1_p6_5h+"&bb1_p6_6h="+bb1_p6_6h+"&bb1_p6_7h="+bb1_p6_7h+"&ids="+ids;
				$.ajax({

					type: "POST",
					url: "ajax_preguntes_usu.php",
					data: postdata,
					success: function(result) {
						if (result!="ko") document.location.href="icirchot_form_usu_es.php?actiu=bb1&p=7&usu_joomla=<?php echo $usu_joomla. ($terms==1 ? '&terms=ok' : '') . ($es_patrono==1 ? ' &es_patrono=1' : ""); ?>";
						//else document.getElementById("resultats").innerHTML=result;
						//else document.location="ifinances_resultats.php?id_form="+result;
						else {
								 alert(result);
						}
					}	
				});
			}
			break;
		case 'bb1_p7':
			var bb1_p7_1 = parseFloat($("#bb1_p7_1").val().replace('.','').replace(',','.'));
			if ($("#bb1_p7_1").val().length==0 || bb1_p7_1<0 || bb1_p7_1>100) $("#bb1_p7_1").css('border', '1px solid red');	
			else $("#bb1_p7_1").css('border', '1px dashed #bbbcc0');
			
			if ($("#bb1_p7_1").val().length==0) $("#error_bb1_p7").html('* Campos obligatorios');
			else if ( bb1_p7_1<0 || bb1_p7_1>100) $("#error_bb1_p7").html('* Los valores deben ser positivos e iguales o inferiores a 100%');
			
			else{
				//EMMAGATZEMAM RESULTAT
				var postdata = "denominacio="+denominacio+"&pregunta=bb1_p7&bb1_p7_1="+bb1_p7_1;
				$.ajax({

					type: "POST",
					url: "ajax_preguntes_usu.php",
					data: postdata,
					success: function(result) {
						if (result!="ko") document.location.href="icirchot_form_usu_es.php?actiu=bb1&p=8&usu_joomla=<?php echo $usu_joomla. ($terms==1 ? '&terms=ok' : '') . ($es_patrono==1 ? ' &es_patrono=1' : ""); ?>";
						//else document.getElementById("resultats").innerHTML=result;
						//else document.location="ifinances_resultats.php?id_form="+result;
						else {
								 alert(result);
						}
					}	
				});
				
			}
			break;
		case 'bb1_p8':
			var bb1_p8_1 = $("input[name='bb1_p8_1[]']:checked").val();
			var bb1_p8_2 = $("input[name='bb1_p8_2[]']:checked").val();
			var bb1_p8_3 = $("input[name='bb1_p8_3[]']:checked").val();
			var bb1_p8_4 = $("input[name='bb1_p8_4[]']:checked").val();
			var bb1_p8_5 = $("input[name='bb1_p8_5[]']:checked").val();
			var bb1_p8_6 = $("input[name='bb1_p8_6[]']:checked").val();

			if (bb1_p8_1==undefined || bb1_p8_2==undefined || bb1_p8_3==undefined || bb1_p8_4==undefined || bb1_p8_5==undefined || bb1_p8_6==undefined)  $("#error_bb1_p8").html('* Seleccionar una de las opciones para cada una de las características');
			else {
				//EMMAGATZEMAM RESULTAT
				var postdata = "denominacio="+denominacio+"&pregunta=bb1_p8&bb1_p8_1="+bb1_p8_1+"&bb1_p8_2="+bb1_p8_2+"&bb1_p8_3="+bb1_p8_3+"&bb1_p8_4="+bb1_p8_4+"&bb1_p8_5="+bb1_p8_5+"&bb1_p8_6="+bb1_p8_6;
				$.ajax({

					type: "POST",
					url: "ajax_preguntes_usu.php",
					data: postdata,
					success: function(result) {
						if (result!="ko") document.location.href="icirchot_form_usu_es.php?actiu=bb1&p=9&usu_joomla=<?php echo $usu_joomla. ($terms==1 ? '&terms=ok' : '') . ($es_patrono==1 ? ' &es_patrono=1' : ""); ?>";
						//else document.getElementById("resultats").innerHTML=result;
						//else document.location="ifinances_resultats.php?id_form="+result;
						else {
								 alert(result);
						}
					}	
				});
			}
			break;
		case 'bb1_p9':
			var bb1_p9_1 = parseFloat($("#bb1_p9_1").val().replace('.','').replace(',','.'));
			if ($("#bb1_p9_1").val().length==0 || bb1_p9_1<0 || bb1_p9_1>100) $("#bb1_p9_1").css('border', '1px solid red');	
			else $("#bb1_p9_1").css('border', '1px dashed #bbbcc0');
			
			if ($("#bb1_p9_1").val().length==0) $("#error_bb1_p9").html('* Campos obligatorios');
			else if (bb1_p9_1<0 || bb1_p9_1>100) $("#error_bb1_p9").html('* Los valores deben ser positivos e iguales o inferiores a 100%');
			
			else{
				//EMMAGATZEMAM RESULTAT
				var postdata = "denominacio="+denominacio+"&pregunta=bb1_p9&bb1_p9_1="+bb1_p9_1;
				$.ajax({

					type: "POST",
					url: "ajax_preguntes_usu.php",
					data: postdata,
					success: function(result) {
						if (result!="ko") document.location.href="icirchot_form_usu_es.php?actiu=bb1&p=10&usu_joomla=<?php echo $usu_joomla. ($terms==1 ? '&terms=ok' : '') . ($es_patrono==1 ? ' &es_patrono=1' : ""); ?>";
						//else document.getElementById("resultats").innerHTML=result;
						//else document.location="ifinances_resultats.php?id_form="+result;
						else {
								 alert(result);
						}
					}	
				});
				
			}
			break;
		case 'bb1_p10':
			var bb1_p10_1 = $("#bb1_p10_1").val();
			var bb1_p10_2 = $("#bb1_p10_2").prop('checked');
			if (bb1_p10_1.length==0 && !bb1_p10_2) $("#bb1_p10_1").css('border', '1px solid red');	
			else $("#bb1_p10_1").css('border', '1px dashed #bbbcc0');
			
			if (bb1_p10_1.length==0 && !bb1_p10_2) $("#error_bb1_p10").html('* Rellenar alguna de las dos opciones');
			else if ($("#bb1_p10_1").val()!="" && bb1_p10_1<=0) $("#error_bb1_p10").html('* Los valores deben ser positivos');
			
			else{
				//EMMAGATZEMAM RESULTAT
				var postdata = "denominacio="+denominacio+"&pregunta=bb1_p10&bb1_p10_1="+bb1_p10_1+"&bb1_p10_2="+bb1_p10_2;
				$.ajax({

					type: "POST",
					url: "ajax_preguntes_usu.php",
					data: postdata,
					success: function(result) {
						if (result!="ko") document.location.href="icirchot_form_usu_es.php?actiu=bb2&p=1&usu_joomla=<?php echo $usu_joomla. ($terms==1 ? '&terms=ok' : '') . ($es_patrono==1 ? ' &es_patrono=1' : ""); ?>";
						//else document.getElementById("resultats").innerHTML=result;
						//else document.location="ifinances_resultats.php?id_form="+result;
						else {
								 alert(result);
						}
					}	
				});
				
			}
			break;
			/*********** BB2 *****************/
		case 'bb2_p1':
			/*TAULA DESAGREGACIÓ ESTABLIMENTS */
			var ids = Array();
			var bb2_p1_1h = Array();
			var bb2_p1_2h = Array();
			var bb2_p1_3h = Array();
			var bb2_p1_4h = Array();
			var bb2_p1_5h = Array();
			var bb2_p1_6h = Array();
			var bb2_p1_7h = Array();
			var bb2_p1_8h = Array();
			var errors = 0;
			var table = $("#table_bb2_p1").DataTable();
			var ident = 0;
			table.rows().every(function(rowIdx, tableLoop, rowLoop) {
				var id_row = table.cell({ row: rowIdx, column: 0 }).node();
				var identificador = parseInt($('input', id_row).val());
				switch (identificador % 9) {
					case 0:
						var cell_id = table.cell({ row: rowIdx, column: 1 }).node();
						ids.push($('input', cell_id).val());
						break;
					case 1:
						var cell_bb1 = table.cell({ row: rowIdx, column: 3 }).node();
						bb2_p1_1h.push($('input', cell_bb1).prop("checked"));
						break;
					case 2:
						var cell_bb2 = table.cell({ row: rowIdx, column: 3 }).node();
						bb2_p1_2h.push($('input', cell_bb2).prop("checked"));
						break;
					case 3:
						var cell_bb3 = table.cell({ row: rowIdx, column: 3 }).node();
						bb2_p1_3h.push($('input', cell_bb3).prop("checked"));
						break;
					case 4:
						var cell_bb4 = table.cell({ row: rowIdx, column: 3 }).node();
						bb2_p1_4h.push($('input', cell_bb4).prop("checked"));
						break;
					case 5:
						var cell_bb5 = table.cell({ row: rowIdx, column: 3 }).node();
						bb2_p1_5h.push($('input', cell_bb5).prop("checked"));
						break;
					case 6:
						var cell_bb6 = table.cell({ row: rowIdx, column: 3 }).node();
						bb2_p1_6h.push($('input', cell_bb6).prop("checked"));
						break;
					case 7:
						var cell_bb7 = table.cell({ row: rowIdx, column: 3 }).node();
						bb2_p1_7h.push($('input', cell_bb7).prop("checked"));
						break;
					case 8:
						var cell_bb8 = table.cell({ row: rowIdx, column: 3 }).node();
						bb2_p1_8h.push($('input', cell_bb8).prop("checked"));
						
						if (bb2_p1_1h[ident]==1 || bb2_p1_2h[ident]==1 || bb2_p1_3h[ident]==1 || bb2_p1_4h[ident]==1 || bb2_p1_5h[ident]==1 || bb2_p1_6h[ident]==1 || bb2_p1_7h[ident]==1 || bb2_p1_8h[ident]==1) {
							ident++;
						}else{
							errors++;
							ident++;
						}
						break;	
				}
			});
			if (errors>0) $("#error_bb2_p1").html('* Seleccionar al menos una de las opciones para cada uno de los establecimientos');
			else{
				//EMMAGATZEMAM RESULTAT
				var postdata = "denominacio="+denominacio+"&pregunta=bb2_p1&bb2_p1_1="+bb2_p1_1h+"&bb2_p1_2="+bb2_p1_2h+"&bb2_p1_3="+bb2_p1_3h+"&bb2_p1_4="+bb2_p1_4h+"&bb2_p1_5="+bb2_p1_5h+"&bb2_p1_6="+bb2_p1_6h+"&bb2_p1_7="+bb2_p1_7h+"&bb2_p1_8="+bb2_p1_8h+"&ids="+ids;
				$.ajax({

					type: "POST",
					url: "ajax_preguntes_usu.php",
					data: postdata,
					success: function(result) {
						if (result!="ko") document.location.href="icirchot_form_usu_es.php?actiu=bb2&p=2&usu_joomla=<?php echo $usu_joomla. ($terms==1 ? '&terms=ok' : '') . ($es_patrono==1 ? ' &es_patrono=1' : ""); ?>";
						//else document.getElementById("resultats").innerHTML=result;
						//else document.location="ifinances_resultats.php?id_form="+result;
						else {
								 alert(result);
						}
					}	
				});
			}
			break;
		case 'bb2_p2':
			var bb2_p2_1 = parseFloat($("#bb2_p2_1").val().replace('.','').replace(',','.'));
			if ($("#bb2_p2_1").val().length==0 || bb2_p2_1<0 || bb2_p2_1>100) $("#bb2_p2_1").css('border', '1px solid red');	
			else $("#bb2_p2_1").css('border', '1px dashed #bbbcc0');
			
			if ($("#bb2_p2_1").val().length==0) $("#error_bb2_p2").html('* Campos obligatorios');
			else if ( bb2_p2_1<0 || bb2_p2_1>100) $("#error_bb2_p2").html('* Los valores deben ser positivos e iguales o inferiores a 100%');
			
			else{
				//EMMAGATZEMAM RESULTAT
				var postdata = "denominacio="+denominacio+"&pregunta=bb2_p2&bb2_p2_1="+bb2_p2_1;
				$.ajax({

					type: "POST",
					url: "ajax_preguntes_usu.php",
					data: postdata,
					success: function(result) {
						if (result!="ko") document.location.href="icirchot_form_usu_es.php?actiu=bb2&p=3&usu_joomla=<?php echo $usu_joomla. ($terms==1 ? '&terms=ok' : '') . ($es_patrono==1 ? ' &es_patrono=1' : ""); ?>";
						//else document.getElementById("resultats").innerHTML=result;
						//else document.location="ifinances_resultats.php?id_form="+result;
						else {
								 alert(result);
						}
					}	
				});
				
			}
			break;
		case 'bb2_p3':
			/****DESAGREGACIÓ ESTABLIMENTS ****/
			var bb2_p3_1h = Array();
			var ids = Array();
			var errors = 0;
			var table = $("#table_bb2_p3").DataTable();
			table.rows().every(function(rowIdx, tableLoop, rowLoop) {
				var cell_id = table.cell({ row: rowIdx, column: 0 }).node();
				ids.push($('input', cell_id).val());
				var cell_1 = table.cell({ row: rowIdx, column: 2 }).node();
				bb2_p3_1h.push($('select', cell_1).val());
				if ($('select', cell_1).val()=="-1") {
					$('select', cell_1).css('border', '1px solid red');
					errors++;
				}else $('select', cell_1).css('border', '1px dashed #bbbcc0');
			});
			if (errors>0) $("#error_bb2_p3").html('* Seleccionar una de las opciones para cada uno de los establecimientos');
			else{
				//EMMAGATZEMAM RESULTAT
				var postdata = "denominacio="+denominacio+"&pregunta=bb2_p3&bb2_p3_1h="+bb2_p3_1h+"&ids="+ids;
				$.ajax({

					type: "POST",
					url: "ajax_preguntes_usu.php",
					data: postdata,
					success: function(result) {
						if (result!="ko") document.location.href="icirchot_form_usu_es.php?actiu=bb2&p=4&usu_joomla=<?php echo $usu_joomla. ($terms==1 ? '&terms=ok' : '') . ($es_patrono==1 ? ' &es_patrono=1' : ""); ?>";
						//else document.getElementById("resultats").innerHTML=result;
						//else document.location="ifinances_resultats.php?id_form="+result;
						else {
								 alert(result);
						}
					}
				});
			}
			break;
		case 'bb2_p4':
			var bb2_p4_1 = parseFloat($("#bb2_p4_1").val().replace('.','').replace(',','.'));
			if ($("#bb2_p4_1").val().length==0 || bb2_p4_1<0 || bb2_p4_1>100) $("#bb2_p4_1").css('border', '1px solid red');	
			else $("#bb2_p4_1").css('border', '1px dashed #bbbcc0');
			
			if ($("#bb2_p4_1").val().length==0) $("#error_bb2_p4").html('* Campos obligatorios');
			else if ( bb2_p4_1<0 || bb2_p4_1>100) $("#error_bb2_p4").html('* Los valores deben ser positivos e iguales o inferiores a 100%');
			
			else{
				//EMMAGATZEMAM RESULTAT
				var postdata = "denominacio="+denominacio+"&pregunta=bb2_p4&bb2_p4_1="+bb2_p4_1;
				$.ajax({

					type: "POST",
					url: "ajax_preguntes_usu.php",
					data: postdata,
					success: function(result) {
						if (result!="ko") document.location.href="icirchot_form_usu_es.php?actiu=bb2&p=5&usu_joomla=<?php echo $usu_joomla. ($terms==1 ? '&terms=ok' : '') . ($es_patrono==1 ? ' &es_patrono=1' : ""); ?>";
						//else document.getElementById("resultats").innerHTML=result;
						//else document.location="ifinances_resultats.php?id_form="+result;
						else {
								 alert(result);
						}
					}	
				});
				
			}
			break;
		case 'bb2_p5':
			var bb2_p5_1 = parseFloat($("#bb2_p5_1").val().replace('.','').replace(',','.'));
			var bb2_p5_2 = parseFloat($("#bb2_p5_2").val().replace('.','').replace(',','.'));
			var bb2_p5_3 = parseFloat($("#bb2_p5_3").val().replace('.','').replace(',','.'));
			var bb2_p5_4 = parseFloat($("#bb2_p5_4").val().replace('.','').replace(',','.'));
			if ($("#bb2_p5_1").val().length==0 || bb2_p5_1<0 || bb2_p5_1>100) $("#bb2_p5_1").css('border', '1px solid red');	
			else $("#bb2_p5_1").css('border', '1px dashed #bbbcc0');
			if ($("#bb2_p5_2").val().length==0 || bb2_p5_2<0 || bb2_p5_2>100) $("#bb2_p5_2").css('border', '1px solid red');	
			else $("#bb2_p5_2").css('border', '1px dashed #bbbcc0');
			if ($("#bb2_p5_3").val().length==0 || bb2_p5_3<0 || bb2_p5_3>100) $("#bb2_p5_3").css('border', '1px solid red');	
			else $("#bb2_p5_3").css('border', '1px dashed #bbbcc0');
			if ($("#bb2_p5_4").val().length==0 || bb2_p5_4<0 || bb2_p5_4>100) $("#bb2_p5_4").css('border', '1px solid red');	
			else $("#bb2_p5_5").css('border', '1px dashed #bbbcc0');
			console.log(bb2_p5_1 + bb2_p5_2 + bb2_p5_3 + bb2_p5_4);
			if ($("#bb2_p5_1").val().length==0 || $("#bb2_p5_2").val().length==0 || $("#bb2_p5_3").val().length==0 || $("#bb2_p5_4").val().length==0) $("#error_bb2_p5").html('* Campos obligatorios');
			else if ( bb2_p5_1<0 || bb2_p5_1>100 || bb2_p5_2<0 || bb2_p5_2>100 || bb2_p5_3<0 || bb2_p5_3>100 || bb2_p5_4<0 || bb2_p5_4>100) $("#error_bb2_p5").html('* Los valores deben ser positivos e iguales o inferiores al 100%');
			else if((bb2_p5_1 + bb2_p5_2 + bb2_p5_3 + bb2_p5_4)>100) $("#error_bb2_p5").html('* La suma de los diferentes formatos debe ser igual o inferior al 100%');
			
			else{
				//EMMAGATZEMAM RESULTAT
				var postdata = "denominacio="+denominacio+"&pregunta=bb2_p5&bb2_p5_1="+bb2_p5_1+"&bb2_p5_2="+bb2_p5_2+"&bb2_p5_3="+bb2_p5_3+"&bb2_p5_4="+bb2_p5_4;
				$.ajax({

					type: "POST",
					url: "ajax_preguntes_usu.php",
					data: postdata,
					success: function(result) {
						if (result!="ko") document.location.href="icirchot_form_usu_es.php?actiu=bb2&p=6&usu_joomla=<?php echo $usu_joomla. ($terms==1 ? '&terms=ok' : '') . ($es_patrono==1 ? ' &es_patrono=1' : ""); ?>";
						//else document.getElementById("resultats").innerHTML=result;
						//else document.location="ifinances_resultats.php?id_form="+result;
						else {
								 alert(result);
						}
					}	
				});
				
			}
			break;
		case 'bb2_p6':
			/****DESAGREGACIÓ ESTABLIMENTS ****/
			var bb2_p6_1h = Array();
			var bb2_p6_2h = Array();
			var bb2_p6_3h = Array();
			var ids = Array();
			var errors = 0;
			var errors_per = 0;
			var errors_suma = 0;
			var table = $("#table_bb2_p6").DataTable();
			table.rows().every(function(rowIdx, tableLoop, rowLoop) {
				var cell_id = table.cell({ row: rowIdx, column: 0 }).node();
				ids.push($('input', cell_id).val());
				var cell_1 = table.cell({ row: rowIdx, column: 2 }).node();
				bb2_p6_1h.push($('input', cell_1).val().split('.').join('').replace(',','.'));
				if ($('input', cell_1).val()=="") {
					$('input', cell_1).css('border', '1px solid red');
					errors++;
				}else if (parseFloat($('input', cell_1).val().split('.').join('').replace(',','.'))>100 ||
						 parseFloat($('input', cell_1).val().split('.').join('').replace(',','.'))<0) {
					$('input', cell_1).css('border', '1px solid red');
					errors_per++;
				}else $('input', cell_1).css('border', '1px dashed #bbbcc0');
				
				var cell_2 = table.cell({ row: rowIdx, column: 4 }).node();
				bb2_p6_2h.push($('input', cell_2).val().split('.').join('').replace(',','.'));
				if ($('input', cell_2).val()=="") {
					$('input', cell_2).css('border', '1px solid red');
					errors++;
				}else if (parseFloat($('input', cell_2).val().split('.').join('').replace(',','.'))>100 ||
						 parseFloat($('input', cell_2).val().split('.').join('').replace(',','.'))<0) {
					$('input', cell_2).css('border', '1px solid red');
					errors_per++;
				}else $('input', cell_2).css('border', '1px dashed #bbbcc0');
				
				var cell_3 = table.cell({ row: rowIdx, column: 6 }).node();
				bb2_p6_3h.push($('input', cell_3).val().split('.').join('').replace(',','.'));
				if ($('input', cell_3).val()=="") {
					$('input', cell_3).css('border', '1px solid red');
					errors++;
				}else if (parseFloat($('input', cell_3).val().split('.').join('').replace(',','.'))>100 ||
						 parseFloat($('input', cell_3).val().split('.').join('').replace(',','.'))<0) {
					$('input', cell_3).css('border', '1px solid red');
					errors_per++;
				}else $('input', cell_3).css('border', '1px dashed #bbbcc0');
				
				if ((parseFloat($('input', cell_3).val().split('.').join('').replace(',','.'))+parseFloat($('input', cell_2).val().split('.').join('').replace(',','.'))+parseFloat($('input', cell_1).val().split('.').join('').replace(',','.')))!=100) {
					$('input', cell_3).css('border', '1px solid red');
					$('input', cell_2).css('border', '1px solid red');
					$('input', cell_1).css('border', '1px solid red');
					errors_suma++;
				}else{
					 $('input', cell_3).css('border', '1px dashed #bbbcc0');
					 $('input', cell_2).css('border', '1px dashed #bbbcc0');
					 $('input', cell_1).css('border', '1px dashed #bbbcc0');
				}
			});
			if (errors>0) $("#error_bb2_p6").html('* Campos obligatorios');
			else if (errors_per>0) $("#error_bb2_p6").html('* Los valores deben ser positivos e iguales o inferiores a 100%');
			else if (errors_suma>0) $("#error_bb2_p6").html('* La suma de los diferentes tipos de fuentes debe ser igual al 100%');
			else{
				//EMMAGATZEMAM RESULTAT
				var postdata = "denominacio="+denominacio+"&pregunta=bb2_p6&bb2_p6_1h="+bb2_p6_1h+"&bb2_p6_2h="+bb2_p6_2h+"&bb2_p6_3h="+bb2_p6_3h+"&ids="+ids;
				$.ajax({

					type: "POST",
					url: "ajax_preguntes_usu.php",
					data: postdata,
					success: function(result) {
						if (result!="ko") document.location.href="icirchot_form_usu_es.php?actiu=bb2&p=12&usu_joomla=<?php echo $usu_joomla. ($terms==1 ? '&terms=ok' : '') . ($es_patrono==1 ? ' &es_patrono=1' : ""); ?>";
						//else document.getElementById("resultats").innerHTML=result;
						//else document.location="ifinances_resultats.php?id_form="+result;
						else {
								 alert(result);
						}
					}
				});
			}
			break;
			
		case 'bb2_p7':
			var bb2_p7_1 = $("input[name='bb2_p7_1[]']:checked").val();
			var bb2_p7_2 = $("input[name='bb2_p7_2[]']:checked").val();
			var bb2_p7_3 = $("input[name='bb2_p7_3[]']:checked").val();
			var bb2_p7_4 = $("input[name='bb2_p7_4[]']:checked").val();
			var bb2_p7_5 = $("input[name='bb2_p7_5[]']:checked").val();
			var bb2_p7_6 = $("input[name='bb2_p7_6[]']:checked").val();
			var bb2_p7_7 = $("input[name='bb2_p7_7[]']:checked").val();
			
			if (bb2_p7_1==undefined
			   || bb2_p7_2==undefined
			   || bb2_p7_3==undefined
			   || bb2_p7_4==undefined
			   || bb2_p7_5==undefined
			   || bb2_p7_6==undefined
			   || bb2_p7_7==undefined)  $("#error_bb2_p7").html('* Seleccionar una de las opciones para cada uno de los factores');
			else {
				//EMMAGATZEMAM RESULTAT
				var postdata = "denominacio="+denominacio+"&pregunta=bb2_p7&bb2_p7_1="+bb2_p7_1+"&bb2_p7_2="+bb2_p7_2+"&bb2_p7_3="+bb2_p7_3+"&bb2_p7_4="+bb2_p7_4+"&bb2_p7_5="+bb2_p7_5+"&bb2_p7_6="+bb2_p7_6+"&bb2_p7_7="+bb2_p7_7;
				$.ajax({

					type: "POST",
					url: "ajax_preguntes_usu.php",
					data: postdata,
					success: function(result) {
						if (result!="ko") document.location.href="icirchot_form_usu_es.php?actiu=bb2&p=8&usu_joomla=<?php echo $usu_joomla. ($terms==1 ? '&terms=ok' : '') . ($es_patrono==1 ? ' &es_patrono=1' : ""); ?>";
						//else document.getElementById("resultats").innerHTML=result;
						//else document.location="ifinances_resultats.php?id_form="+result;
						else {
								 alert(result);
						}
					}	
				});
			}
			break;
		case 'bb2_p8':
			var bb2_p8_1 = parseFloat($("#bb2_p8_1").val().replace('.','').replace(',','.'));
			var bb2_p8_2 = parseFloat($("#bb2_p8_2").val().replace('.','').replace(',','.'));
			var bb2_p8_3 = parseFloat($("#bb2_p8_3").val().replace('.','').replace(',','.'));
			var bb2_p8_4 = parseFloat($("#bb2_p8_4").val().replace('.','').replace(',','.'));
			if ($("#bb2_p8_1").val().length==0 || bb2_p8_1<0 || bb2_p8_1>100) $("#bb2_p8_1").css('border', '1px solid red');	
			else $("#bb2_p8_1").css('border', '1px dashed #bbbcc0');
			if ($("#bb2_p8_2").val().length==0 || bb2_p8_2<0 || bb2_p8_2>100) $("#bb2_p8_2").css('border', '1px solid red');	
			else $("#bb2_p8_2").css('border', '1px dashed #bbbcc0');
			if ($("#bb2_p8_3").val().length==0 || bb2_p8_3<0 || bb2_p8_3>100) $("#bb2_p8_3").css('border', '1px solid red');	
			else $("#bb2_p8_3").css('border', '1px dashed #bbbcc0');
			if ($("#bb2_p8_4").val().length==0 || bb2_p8_4<0 || bb2_p8_4>100) $("#bb2_p8_4").css('border', '1px solid red');	
			else $("#bb2_p8_4").css('border', '1px dashed #bbbcc0');
			
			if ($("#bb2_p8_1").val().length==0 || $("#bb2_p8_2").val().length==0 || $("#bb2_p8_3").val().length==0 || $("#bb2_p8_4").val().length==0) $("#error_bb2_p8").html('* Campos obligatorios');
			else if ( bb2_p8_1<0 || bb2_p8_1>100 || bb2_p8_2<0 || bb2_p8_2>100 || bb2_p8_3<0 || bb2_p8_3>100 || bb2_p8_4<0 || bb2_p8_4>100) $("#error_bb2_p8").html('* Los valores deben ser positivos e iguales o inferiores a 100%');
			
			else{
				//EMMAGATZEMAM RESULTAT
				var postdata = "denominacio="+denominacio+"&pregunta=bb2_p8&bb2_p8_1="+bb2_p8_1+"&bb2_p8_2="+bb2_p8_2+"&bb2_p8_3="+bb2_p8_3+"&bb2_p8_4="+bb2_p8_4;
				$.ajax({

					type: "POST",
					url: "ajax_preguntes_usu.php",
					data: postdata,
					success: function(result) {
						if (result!="ko") document.location.href="icirchot_form_usu_es.php?actiu=bb2&p=9&usu_joomla=<?php echo $usu_joomla. ($terms==1 ? '&terms=ok' : '') . ($es_patrono==1 ? ' &es_patrono=1' : ""); ?>";
						//else document.getElementById("resultats").innerHTML=result;
						//else document.location="ifinances_resultats.php?id_form="+result;
						else {
								 alert(result);
						}
					}	
				});
				
			}
			break;
			
		case 'bb2_p9':
			var bb2_p9_1 = $("input[name='bb2_p9_1[]']:checked").val();
			var bb2_p9_2 = $("input[name='bb2_p9_2[]']:checked").val();
			var bb2_p9_3 = $("input[name='bb2_p9_3[]']:checked").val();
			var bb2_p9_4 = $("input[name='bb2_p9_4[]']:checked").val();
			
			if (bb2_p9_1==undefined
			   || bb2_p9_2==undefined
			   || bb2_p9_3==undefined
			   || bb2_p9_4==undefined)  $("#error_bb2_p9").html('* Seleccionar una de las opciones para cada una de las vías de aprovechamiento');
			else {
				//EMMAGATZEMAM RESULTAT
				var postdata = "denominacio="+denominacio+"&pregunta=bb2_p9&bb2_p9_1="+bb2_p9_1+"&bb2_p9_2="+bb2_p9_2+"&bb2_p9_3="+bb2_p9_3+"&bb2_p9_4="+bb2_p9_4;
				$.ajax({

					type: "POST",
					url: "ajax_preguntes_usu.php",
					data: postdata,
					success: function(result) {
						if (result!="ko") document.location.href="icirchot_form_usu_es.php?actiu=bb2&p=10&usu_joomla=<?php echo $usu_joomla. ($terms==1 ? '&terms=ok' : '') . ($es_patrono==1 ? ' &es_patrono=1' : ""); ?>";
						//else document.getElementById("resultats").innerHTML=result;
						//else document.location="ifinances_resultats.php?id_form="+result;
						else {
								 alert(result);
						}
					}	
				});
			}
			break;
		case 'bb2_p10':
			/****DESAGREGACIÓ ESTABLIMENTS ****/
			var bb2_p10_1h = Array();
			var bb2_p10_2h = Array();
			var bb2_p10_3h = Array();
			var bb2_p10_4h = Array();
			var bb2_p10_5h = Array();
			var bb2_p10_6h = Array();
			var ids = Array();
			var errors = 0;
			var errors_neg = 0;
			var table = $("#table_bb2_p10").DataTable();
			table.rows().every(function(rowIdx, tableLoop, rowLoop) {
				var cell_id = table.cell({ row: rowIdx, column: 0 }).node();
				ids.push($('input', cell_id).val());
				var cell_1 = table.cell({ row: rowIdx, column: 2 }).node();
				bb2_p10_1h.push($('input', cell_1).val().split('.').join('').replace(',','.'));
				if ($('input', cell_1).val()=="") {
					$('input', cell_1).css('border', '1px solid red');
					errors++;
				}else if (parseFloat($('input', cell_1).val())<0) {
					$('input', cell_1).css('border', '1px solid red');
					errors_neg++;
				}else $('input', cell_1).css('border', '1px dashed #bbbcc0');
				
				var cell_2 = table.cell({ row: rowIdx, column: 4 }).node();
				bb2_p10_2h.push($('input', cell_2).val().split('.').join('').replace(',','.'));
				if ($('input', cell_2).val()=="") {
					$('input', cell_2).css('border', '1px solid red');
					errors++;
				}else if (parseFloat($('input', cell_2).val())<0) {
					$('input', cell_2).css('border', '1px solid red');
					errors_neg++;
				}else $('input', cell_2).css('border', '1px dashed #bbbcc0');
				
				var cell_3 = table.cell({ row: rowIdx, column: 6 }).node();
				bb2_p10_3h.push($('input', cell_3).val().split('.').join('').replace(',','.'));
				if ($('input', cell_3).val()=="") {
					$('input', cell_3).css('border', '1px solid red');
					errors++;
				}else if (parseFloat($('input', cell_3).val())<0) {
					$('input', cell_3).css('border', '1px solid red');
					errors_neg++;
				}else $('input', cell_3).css('border', '1px dashed #bbbcc0');
				
				var cell_4 = table.cell({ row: rowIdx, column: 8 }).node();
				bb2_p10_4h.push($('input', cell_4).val().split('.').join('').replace(',','.'));
				if ($('input', cell_4).val()=="") {
					$('input', cell_4).css('border', '1px solid red');
					errors++;
				}else if (parseFloat($('input', cell_4).val())<0) {
					$('input', cell_4).css('border', '1px solid red');
					errors_neg++;
				}else $('input', cell_4).css('border', '1px dashed #bbbcc0');
				
				var cell_5 = table.cell({ row: rowIdx, column: 10 }).node();
				bb2_p10_5h.push($('input', cell_5).val().split('.').join('').replace(',','.'));
				if ($('input', cell_5).val()=="") {
					$('input', cell_5).css('border', '1px solid red');
					errors++;
				}else $('input', cell_5).css('border', '1px dashed #bbbcc0');
				
				var cell_6 = table.cell({ row: rowIdx, column: 12 }).node();
				bb2_p10_6h.push($('input', cell_6).val().split('.').join('').replace(',','.'));
				if ($('input', cell_6).val()=="") {
					$('input', cell_6).css('border', '1px solid red');
					errors++;
				}else $('input', cell_6).css('border', '1px dashed #bbbcc0');
			});
			if (errors>0) $("#error_bb2_p10").html('* Campos obligatorios');
			else if (errors_neg>0) $("#error_bb2_p10").html('* Los valores deben ser positivos');
			else{
				//EMMAGATZEMAM RESULTAT
				var postdata = "denominacio="+denominacio+"&pregunta=bb2_p10&bb2_p10_1h="+bb2_p10_1h+"&bb2_p10_2h="+bb2_p10_2h+"&bb2_p10_3h="+bb2_p10_3h+"&bb2_p10_4h="+bb2_p10_4h+"&bb2_p10_5h="+bb2_p10_5h+"&bb2_p10_6h="+bb2_p10_6h+"&ids="+ids;
				$.ajax({

					type: "POST",
					url: "ajax_preguntes_usu.php",
					data: postdata,
					success: function(result) {
						if (result!="ko") document.location.href="icirchot_form_usu_es.php?actiu=bb2&p=11&usu_joomla=<?php echo $usu_joomla. ($terms==1 ? '&terms=ok' : '') . ($es_patrono==1 ? ' &es_patrono=1' : ""); ?>";
						//else document.getElementById("resultats").innerHTML=result;
						//else document.location="ifinances_resultats.php?id_form="+result;
						else {
								 alert(result);
						}
					}
				});
			}
			break;
		case 'bb2_p11':
			/****DESAGREGACIÓ ESTABLIMENTS ****/
			var bb2_p11_1h = Array();
			var ids = Array();
			var errors = 0;
			var errors_neg=0;
			var table = $("#table_bb2_p11").DataTable();
			table.rows().every(function(rowIdx, tableLoop, rowLoop) {
				var cell_id = table.cell({ row: rowIdx, column: 0 }).node();
				ids.push($('input', cell_id).val());
				var cell_1 = table.cell({ row: rowIdx, column: 2 }).node();
				bb2_p11_1h.push($('input', cell_1).val().split('.').join('').replace(',','.'));
				if ($('input', cell_1).val()=="") {
					$('input', cell_1).css('border', '1px solid red');
					errors++;
				}else if (parseFloat($('input', cell_1).val())<0) {
					$('input', cell_1).css('border', '1px solid red');
					errors_neg++;
				}else $('input', cell_1).css('border', '1px dashed #bbbcc0');
			});
			if (errors>0) $("#error_bb2_p11").html('* Campos obligatorios');
			else if (errors_neg>0) $("#error_bb2_p11").html('* Los valores deben ser positivos');
			else{
				//EMMAGATZEMAM RESULTAT
				var postdata = "denominacio="+denominacio+"&pregunta=bb2_p11&bb2_p11_1h="+bb2_p11_1h+"&ids="+ids;
				$.ajax({

					type: "POST",
					url: "ajax_preguntes_usu.php",
					data: postdata,
					success: function(result) {
						if (result!="ko") document.location.href="icirchot_form_usu_es.php?actiu=bb3&p=1&usu_joomla=<?php echo $usu_joomla. ($terms==1 ? '&terms=ok' : '') . ($es_patrono==1 ? ' &es_patrono=1' : ""); ?>";
						//else document.getElementById("resultats").innerHTML=result;
						//else document.location="ifinances_resultats.php?id_form="+result;
						else {
								 alert(result);
						}
					}
				});
			}
			break;
		case 'bb2_p12':
			/****DESAGREGACIÓ ESTABLIMENTS ****/
			var bb2_p12_1h = Array();
			var bb2_p12_2h = Array();
			var ids = Array();
			var errors = 0;
			var errors_per = 0;
			var errors_suma = 0;
			var table = $("#table_bb2_p12").DataTable();
			table.rows().every(function(rowIdx, tableLoop, rowLoop) {
				var cell_id = table.cell({ row: rowIdx, column: 0 }).node();
				ids.push($('input', cell_id).val());
				var cell_1 = table.cell({ row: rowIdx, column: 2 }).node();
				bb2_p12_1h.push($('input', cell_1).val().split('.').join('').replace(',','.'));
				if ($('input', cell_1).val()=="") {
					$('input', cell_1).css('border', '1px solid red');
					errors++;
				}else if (parseFloat($('input', cell_1).val().split('.').join('').replace(',','.'))>100) {
					$('input', cell_1).css('border', '1px solid red');
					errors_per++;
				}else $('input', cell_1).css('border', '1px dashed #bbbcc0');
				
				var cell_2 = table.cell({ row: rowIdx, column: 4 }).node();
				bb2_p12_2h.push($('input', cell_2).val().split('.').join('').replace(',','.'));
				if ($('input', cell_2).val()=="") {
					$('input', cell_2).css('border', '1px solid red');
					errors++;
				}else if (parseFloat($('input', cell_2).val().split('.').join('').replace(',','.'))>100) {
					$('input', cell_2).css('border', '1px solid red');
					errors_per++;
				}else $('input', cell_2).css('border', '1px dashed #bbbcc0');
				
				if ((parseFloat($('input', cell_2).val().split('.').join('').replace(',','.'))+parseFloat($('input', cell_1).val().split('.').join('').replace(',','.')))!=100) {
					$('input', cell_2).css('border', '1px solid red');
					$('input', cell_1).css('border', '1px solid red');
					errors_suma++;
				}else{
					 $('input', cell_2).css('border', '1px dashed #bbbcc0');
					 $('input', cell_1).css('border', '1px dashed #bbbcc0');
				}
			});
			if (errors>0) $("#error_bb2_p12").html('* Campos obligatorios');
			else if (errors_per>0) $("#error_bb2_p12").html('* Los valores deben ser positivos e iguales o inferiores a 100%');
			else if (errors_suma>0) $("#error_bb2_p12").html('* La suma de los diferentes tipos de fuentes debe ser igual al 100%');
			else{
				//EMMAGATZEMAM RESULTAT
				var postdata = "pregunta=bb2_p12&bb2_p12_1h="+bb2_p12_1h+"&bb2_p12_2h="+bb2_p12_2h+"&ids="+ids;
				$.ajax({

					type: "POST",
					url: "ajax_preguntes_usu.php",
					data: postdata,
					success: function(result) {
						if (result!="ko") document.location.href="icirchot_form_usu_es.php?actiu=bb2&p=7&usu_joomla=<?php echo $usu_joomla. ($terms==1 ? '&terms=ok' : '') . ($es_patrono==1 ? ' &es_patrono=1' : ""); ?>";
						//else document.getElementById("resultats").innerHTML=result;
						//else document.location="ifinances_resultats.php?id_form="+result;
						else {
								 alert(result);
						}
					}
				});
			}
			break;
			
			
			/******************** BB3 *****************************/
		case 'bb3_p1':
			var bb3_p1_1 = parseFloat($("#bb3_p1_1").val().replace('.','').replace(',','.'));
			var bb3_p1_2 = parseFloat($("#bb3_p1_2").val().replace('.','').replace(',','.'));
			var bb3_p1_3 = parseFloat($("#bb3_p1_3").val().replace('.','').replace(',','.'));
			var bb3_p1_4 = parseFloat($("#bb3_p1_4").val().replace('.','').replace(',','.'));
			if ($("#bb3_p1_1").val().length==0 || bb3_p1_1<0) $("#bb3_p1_1").css('border', '1px solid red');	
			else $("#bb3_p1_1").css('border', '1px dashed #bbbcc0');
			if ($("#bb3_p1_2").val().length==0 || bb3_p1_2<0) $("#bb3_p1_2").css('border', '1px solid red');	
			else $("#bb3_p1_2").css('border', '1px dashed #bbbcc0');
			if ($("#bb3_p1_3").val().length==0 || bb3_p1_3<0) $("#bb3_p1_3").css('border', '1px solid red');	
			else $("#bb3_p1_3").css('border', '1px dashed #bbbcc0');
			if ($("#bb3_p1_4").val().length==0 || bb3_p1_4<0) $("#bb3_p1_4").css('border', '1px solid red');	
			else $("#bb3_p1_5").css('border', '1px dashed #bbbcc0');
			console.log(bb3_p1_1 + bb3_p1_2 + bb3_p1_3 + bb3_p1_4);
			if ($("#bb3_p1_1").val().length==0 || $("#bb3_p1_2").val().length==0 || $("#bb3_p1_3").val().length==0 || $("#bb3_p1_4").val().length==0) $("#error_bb3_p1").html('* Campos obligatorios');
			else if ( bb3_p1_1<0 || bb3_p1_2<0 || bb3_p1_3<0 || bb3_p1_4<0) $("#error_bb3_p1").html('* Los valores deben ser positivos');
			
			else{
				//EMMAGATZEMAM RESULTAT
				var postdata = "denominacio="+denominacio+"&pregunta=bb3_p1&bb3_p1_1="+bb3_p1_1+"&bb3_p1_2="+bb3_p1_2+"&bb3_p1_3="+bb3_p1_3+"&bb3_p1_4="+bb3_p1_4;
				$.ajax({

					type: "POST",
					url: "ajax_preguntes_usu.php",
					data: postdata,
					success: function(result) {
						if (result!="ko") document.location.href="icirchot_form_usu_es.php?actiu=bb3&p=2&usu_joomla=<?php echo $usu_joomla. ($terms==1 ? '&terms=ok' : '') . ($es_patrono==1 ? ' &es_patrono=1' : ""); ?>";
						//else document.getElementById("resultats").innerHTML=result;
						//else document.location="ifinances_resultats.php?id_form="+result;
						else {
								 alert(result);
						}
					}	
				});
				
			}
			break;
		case 'bb3_p2':
			var bb3_p2_1 = parseFloat($("#bb3_p2_1").val().replace('.','').replace(',','.'));
			var bb3_p2_2 = parseFloat($("#bb3_p2_2").val().replace('.','').replace(',','.'));
			var bb3_p2_3 = parseFloat($("#bb3_p2_3").val().replace('.','').replace(',','.'));
			var bb3_p2_4 = parseFloat($("#bb3_p2_4").val().replace('.','').replace(',','.'));
			
			/*TAULA DESAGREGACIÓ ESTABLIMENTS */
			var ids = Array();
			var bb3_p2_2h = Array();
			var bb3_p2_3h = Array();
			var bb3_p2_4h = Array();
			var errors = 0;

			var table = $("#table_bb3_p2").DataTable();
			table.rows().every(function(rowIdx, tableLoop, rowLoop) {
				var cell_id = table.cell({ row: rowIdx, column: 0 }).node();
				ids.push($('input', cell_id).val().replace('.','').replace(',','.'));
				var cell_1 = table.cell({ row: rowIdx, column: 2 }).node();
				bb3_p2_2h.push($('input', cell_1).val().replace('.','').replace(',','.'));
				var cell_2 = table.cell({ row: rowIdx, column: 4 }).node();
				bb3_p2_3h.push($('input', cell_2).val().replace('.','').replace(',','.'));
				var cell_3 = table.cell({ row: rowIdx, column: 6 }).node();
				bb3_p2_4h.push($('input', cell_3).val().replace('.','').replace(',','.'));
				if ($('input', cell_1).val().length>0 && parseFloat($('input', cell_1).val().replace('.','').replace(',','.'))>100 || parseFloat($('input', cell_1).val().replace('.','').replace(',','.'))<0){
					errors++;
					$('input', cell_1).css('border', '1px solid red');
				}
				if ($('input', cell_2).val().length>0 && parseFloat($('input', cell_2).val().replace('.','').replace(',','.'))>100 || parseFloat($('input', cell_2).val().replace('.','').replace(',','.'))<0){
					errors++;
					$('input', cell_2).css('border', '1px solid red');
				}
				if ($('input', cell_3).val().length>0 && parseFloat($('input', cell_3).val().replace('.','').replace(',','.'))>100 || parseFloat($('input', cell_3).val().replace('.','').replace(',','.'))<0){
					errors++;
					$('input', cell_3).css('border', '1px solid red');
				}
			});
			
			if ($("#bb3_p2_1").val().length==0 || bb3_p2_1<0 || bb3_p2_1>100) $("#bb3_p2_1").css('border', '1px solid red');	
			else $("#bb3_p2_1").css('border', '1px dashed #bbbcc0');
			
			if ($("#bb3_p2_2").val().length==0 || bb3_p2_2<0 || bb3_p2_2>100) $("#bb3_p2_2").css('border', '1px solid red');
			else $("#bb3_p2_2").css('border', '1px dashed #bbbcc0');
			
			if ($("#bb3_p2_3").val().length==0 || bb3_p2_3<0 || bb3_p2_3>100) $("#bb3_p2_3").css('border', '1px solid red');
			else $("#bb3_p2_3").css('border', '1px dashed #bbbcc0');
			
			if ($("#bb3_p2_4").val().length==0 || bb3_p2_4<0 || bb3_p2_4>100) $("#bb3_p2_4").css('border', '1px solid red');
			else $("#bb3_p2_4").css('border', '1px dashed #bbbcc0');
			
			if ($("#bb3_p2_1").val().length==0 || $("#bb3_p2_2").val().length==0 ||$("#bb3_p2_3").val().length==0 ||$("#bb3_p2_4").val().length==0) $("#error_bb3_p2").html('* Campos obligatorios');
			else if ( bb3_p2_1<0 || bb3_p2_1>100 || bb3_p2_2<0 || bb3_p2_2>100 || bb3_p2_3<0 || bb3_p2_3>100 || bb3_p2_4<0 || bb3_p2_4>100 || errors>0) $("#error_bb3_p2").html('* Los valores deben ser positivos e iguales o inferiores a 100%');
			//else if (parseFloat(bb3_p2_1) + parseFloat(bb3_p2_2) + parseFloat(bb3_p2_3) > 100) $("#error_bb3_p2").html('* Porcentaje total mayor que 100');
			
			else{
				//EMMAGATZEMAM RESULTAT
				var postdata = "denominacio="+denominacio+"&pregunta=bb3_p2&bb3_p2_1="+bb3_p2_1+"&bb3_p2_2="+bb3_p2_2+"&bb3_p2_3="+bb3_p2_3+"&bb3_p2_4="+bb3_p2_4+"&bb3_p2_2h="+bb3_p2_2h+"&bb3_p2_3h="+bb3_p2_3h+"&bb3_p2_4h="+bb3_p2_4h+"&ids="+ids;
				$.ajax({

					type: "POST",
					url: "ajax_preguntes_usu.php",
					data: postdata,
					success: function(result) {
						if (result!="ko") document.location.href="icirchot_form_usu_es.php?actiu=bb3&p=3&usu_joomla=<?php echo $usu_joomla. ($terms==1 ? '&terms=ok' : '') . ($es_patrono==1 ? ' &es_patrono=1' : ""); ?>";
						//else document.getElementById("resultats").innerHTML=result;
						//else document.location="ifinances_resultats.php?id_form="+result;
						else {
								 alert(result);
						}
					}	
				});
				
			}
			break;
			
		case 'bb3_p3':
			var bb3_p3_1 = $("#bb3_p3_1").prop('checked');
			var bb3_p3_2 = $("#bb3_p3_2").prop('checked');
			var bb3_p3_3 = $("#bb3_p3_3").prop('checked');
			var bb3_p3_4 = $("#bb3_p3_4").prop('checked');
			
			if (!bb3_p3_1 && !bb3_p3_2 && !bb3_p3_3 && !bb3_p3_4)  $("#error_bb3_p3").html('* Seleccionar al menos una de las opciones');
			else {
				//EMMAGATZEMAM RESULTAT
				var postdata = "denominacio="+denominacio+"&pregunta=bb3_p3&bb3_p3_1="+bb3_p3_1+"&bb3_p3_2="+bb3_p3_2+"&bb3_p3_3="+bb3_p3_3+"&bb3_p3_4="+bb3_p3_4;
				$.ajax({

					type: "POST",
					url: "ajax_preguntes_usu.php",
					data: postdata,
					success: function(result) {
						if (result!="ko") document.location.href="icirchot_form_usu_es.php?actiu=bb3&p=4&usu_joomla=<?php echo $usu_joomla. ($terms==1 ? '&terms=ok' : '') . ($es_patrono==1 ? ' &es_patrono=1' : ""); ?>";
						//else document.getElementById("resultats").innerHTML=result;
						//else document.location="ifinances_resultats.php?id_form="+result;
						else {
								 alert(result);
						}
					}	
				});
			}
			break;
		case 'bb3_p4':
			var bb3_p4_1 = parseFloat($("#bb3_p4_1").val().replace('.','').replace(',','.'));
			var bb3_p4_2 = parseFloat($("#bb3_p4_2").val().replace('.','').replace(',','.'));
			if ($("#bb3_p4_1").val().length==0 || bb3_p4_1<0) $("#bb3_p4_1").css('border', '1px solid red');	
			else $("#bb3_p4_1").css('border', '1px dashed #bbbcc0');
			if ($("#bb3_p4_2").val().length==0 || bb3_p4_2<0) $("#bb3_p4_2").css('border', '1px solid red');	
			else $("#bb3_p4_2").css('border', '1px dashed #bbbcc0');
			if ($("#bb3_p4_1").val().length==0 || $("#bb3_p4_2").val().length==0) $("#error_bb3_p4").html('* Campos obligatorios');
			else if ( bb3_p4_1<0 || bb3_p4_2<0) $("#error_bb3_p4").html('* Los valores deben ser positivos');
			
			else{
				//EMMAGATZEMAM RESULTAT
				var postdata = "denominacio="+denominacio+"&pregunta=bb3_p4&bb3_p4_1="+bb3_p4_1+"&bb3_p4_2="+bb3_p4_2;
				$.ajax({

					type: "POST",
					url: "ajax_preguntes_usu.php",
					data: postdata,
					success: function(result) {
						if (result!="ko") document.location.href="icirchot_form_usu_es.php?actiu=bb3&p=5&usu_joomla=<?php echo $usu_joomla. ($terms==1 ? '&terms=ok' : '') . ($es_patrono==1 ? ' &es_patrono=1' : ""); ?>";
						//else document.getElementById("resultats").innerHTML=result;
						//else document.location="ifinances_resultats.php?id_form="+result;
						else {
								 alert(result);
						}
					}	
				});
				
			}
			break;
		case 'bb3_p5':
			var bb3_p5_1 = parseFloat($("#bb3_p5_1").val().replace('.','').replace(',','.'));
			if ($("#bb3_p5_1").val().length==0 || bb3_p5_1<0 || bb3_p5_1>100) $("#bb3_p5_1").css('border', '1px solid red');	
			else $("#bb3_p5_1").css('border', '1px dashed #bbbcc0');
			
			if ($("#bb3_p5_1").val().length==0) $("#error_bb3_p5").html('* Campos obligatorios');
			else if ( bb3_p5_1<0 || bb3_p5_1>100) $("#error_bb3_p5").html('* Los valores deben ser positivos e iguales o inferiores a 100%');
			
			else{
				//EMMAGATZEMAM RESULTAT
				var postdata = "denominacio="+denominacio+"&pregunta=bb3_p5&bb3_p5_1="+bb3_p5_1;
				$.ajax({

					type: "POST",
					url: "ajax_preguntes_usu.php",
					data: postdata,
					success: function(result) {
						if (result!="ko") document.location.href="icirchot_form_usu_es.php?actiu=bb3&p=6&usu_joomla=<?php echo $usu_joomla. ($terms==1 ? '&terms=ok' : '') . ($es_patrono==1 ? ' &es_patrono=1' : ""); ?>";
						//else document.getElementById("resultats").innerHTML=result;
						//else document.location="ifinances_resultats.php?id_form="+result;
						else {
								 alert(result);
						}
					}	
				});
				
			}
			break;
			
		case 'bb3_p6':
			var bb3_p6_1 = $("input[name='bb3_p6_1[]']:checked").val();
			console.log(bb3_p6_1);
			if (bb3_p6_1==undefined)  $("#error_bb3_p6").html('* Seleccionar una de las opciones');
			else {
				//EMMAGATZEMAM RESULTAT
				var postdata = "denominacio="+denominacio+"&pregunta=bb3_p6&bb3_p6_1="+bb3_p6_1;
				$.ajax({

					type: "POST",
					url: "ajax_preguntes_usu.php",
					data: postdata,
					success: function(result) {
						if (result!="ko") document.location.href="icirchot_form_usu_es.php?actiu=bb3&p=7&usu_joomla=<?php echo $usu_joomla. ($terms==1 ? '&terms=ok' : '') . ($es_patrono==1 ? ' &es_patrono=1' : ""); ?>";
						//else document.getElementById("resultats").innerHTML=result;
						//else document.location="ifinances_resultats.php?id_form="+result;
						else {
								 alert(result);
						}
					}	
				});
			}
			break;
		case 'bb3_p7':
			var bb3_p7_1 = parseFloat($("#bb3_p7_1").val().replace('.','').replace(',','.'));
			var bb3_p7_2 = parseFloat($("#bb3_p7_2").val().replace('.','').replace(',','.'));
			var bb3_p7_3 = parseFloat($("#bb3_p7_3").val().replace('.','').replace(',','.'));
			if ($("#bb3_p7_1").val().length==0 || bb3_p7_1<0) $("#bb3_p7_1").css('border', '1px solid red');	
			else $("#bb3_p7_1").css('border', '1px dashed #bbbcc0');
			if ($("#bb3_p7_2").val().length==0 || bb3_p7_2<0) $("#bb3_p7_2").css('border', '1px solid red');	
			else $("#bb3_p7_2").css('border', '1px dashed #bbbcc0');
			if ($("#bb3_p7_3").val().length==0 || bb3_p7_3<0) $("#bb3_p7_3").css('border', '1px solid red');	
			else $("#bb3_p7_3").css('border', '1px dashed #bbbcc0');
			if ($("#bb3_p7_1").val().length==0 || $("#bb3_p7_2").val().length==0 || $("#bb3_p7_3").val().length==0) $("#error_bb3_p7").html('* Campos obligatorios');
			else if ( bb3_p7_1<0 || bb3_p7_2<0 || bb3_p7_3<0) $("#error_bb3_p7").html('* Los valores deben ser positivos');
			
			else{
				//EMMAGATZEMAM RESULTAT
				var postdata = "denominacio="+denominacio+"&pregunta=bb3_p7&bb3_p7_1="+bb3_p7_1+"&bb3_p7_2="+bb3_p7_2+"&bb3_p7_3="+bb3_p7_3;
				$.ajax({

					type: "POST",
					url: "ajax_preguntes_usu.php",
					data: postdata,
					success: function(result) {
						if (result!="ko") document.location.href="icirchot_form_usu_es.php?actiu=bb3&p=8&usu_joomla=<?php echo $usu_joomla. ($terms==1 ? '&terms=ok' : '') . ($es_patrono==1 ? ' &es_patrono=1' : ""); ?>";
						//else document.getElementById("resultats").innerHTML=result;
						//else document.location="ifinances_resultats.php?id_form="+result;
						else {
								 alert(result);
						}
					}	
				});
				
			}
			break;
		case 'bb3_p8':
			var bb3_p8_1 = parseFloat($("#bb3_p8_1").val().replace('.','').replace(',','.'));
			var bb3_p8_2 = parseFloat($("#bb3_p8_2").val().replace('.','').replace(',','.'));
			var bb3_p8_3 = parseFloat($("#bb3_p8_3").val().replace('.','').replace(',','.'));
			var bb3_p8_4 = parseFloat($("#bb3_p8_4").val().replace('.','').replace(',','.'));
			var bb3_p8_5 = parseFloat($("#bb3_p8_5").val().replace('.','').replace(',','.'));
			if ($("#bb3_p8_1").val().length==0 || bb3_p8_1<0) $("#bb3_p8_1").css('border', '1px solid red');	
			else $("#bb3_p8_1").css('border', '1px dashed #bbbcc0');
			if ($("#bb3_p8_2").val().length==0 || bb3_p8_2<0) $("#bb3_p8_2").css('border', '1px solid red');	
			else $("#bb3_p8_2").css('border', '1px dashed #bbbcc0');
			if ($("#bb3_p8_3").val().length==0 || bb3_p8_3<0) $("#bb3_p8_3").css('border', '1px solid red');	
			else $("#bb3_p8_3").css('border', '1px dashed #bbbcc0');
			if ($("#bb3_p8_4").val().length==0 || bb3_p8_4<0) $("#bb3_p8_4").css('border', '1px solid red');	
			else $("#bb3_p8_4").css('border', '1px dashed #bbbcc0');
			if ($("#bb3_p8_5").val().length==0 || bb3_p8_5<0) $("#bb3_p8_5").css('border', '1px solid red');	
			else $("#bb3_p8_5").css('border', '1px dashed #bbbcc0');
			if ($("#bb3_p8_1").val().length==0 || $("#bb3_p8_2").val().length==0 || $("#bb3_p8_3").val().length==0 || $("#bb3_p8_4").val().length==0 || $("#bb3_p8_5").val().length==0) $("#error_bb3_p8").html('* Campos obligatorios');
			else if ( bb3_p8_1<0 || bb3_p8_2<0 || bb3_p8_3<0 || bb3_p8_4<0 || bb3_p8_5<0) $("#error_bb3_p8").html('* Los valores deben ser positivos');
			
			else{
				//EMMAGATZEMAM RESULTAT
				var postdata = "denominacio="+denominacio+"&pregunta=bb3_p8&bb3_p8_1="+bb3_p8_1+"&bb3_p8_2="+bb3_p8_2+"&bb3_p8_3="+bb3_p8_3+"&bb3_p8_4="+bb3_p8_4+"&bb3_p8_5="+bb3_p8_5;
				$.ajax({

					type: "POST",
					url: "ajax_preguntes_usu.php",
					data: postdata,
					success: function(result) {
						if (result!="ko") document.location.href="icirchot_form_usu_es.php?actiu=bb3&p=9&usu_joomla=<?php echo $usu_joomla. ($terms==1 ? '&terms=ok' : '') . ($es_patrono==1 ? ' &es_patrono=1' : ""); ?>";
						//else document.getElementById("resultats").innerHTML=result;
						//else document.location="ifinances_resultats.php?id_form="+result;
						else {
								 alert(result);
						}
					}	
				});
				
			}
			break;
		case 'bb3_p9':
			var bb3_p9_1 = parseFloat($("#bb3_p9_1").val().replace('.','').replace(',','.'));
			var bb3_p9_2 = parseFloat($("#bb3_p9_2").val().replace('.','').replace(',','.'));
			var bb3_p9_3 = parseFloat($("#bb3_p9_3").val().replace('.','').replace(',','.'));
			var bb3_p9_4 = parseFloat($("#bb3_p9_4").val().replace('.','').replace(',','.'));
			var bb3_p9_5 = parseFloat($("#bb3_p9_5").val().replace('.','').replace(',','.'));
			var bb3_p9_6 = parseFloat($("#bb3_p9_6").val().replace('.','').replace(',','.'));
			var bb3_p9_7 = parseFloat($("#bb3_p9_7").val().replace('.','').replace(',','.'));
			
			/*TAULA DESAGREGACIÓ ESTABLIMENTS */
			var ids = Array();
			var bb3_p9_1h = Array();
			var bb3_p9_2h = Array();
			var bb3_p9_3h = Array();
			var bb3_p9_4h = Array();
			var bb3_p9_5h = Array();
			var bb3_p9_6h = Array();
			var bb3_p9_7h = Array();
			var errors = 0;

			var table = $("#table_bb3_p9").DataTable();
			table.rows().every(function(rowIdx, tableLoop, rowLoop) {
				var cell_id = table.cell({ row: rowIdx, column: 0 }).node();
				ids.push($('input', cell_id).val().replace('.','').replace(',','.'));
				var cell_1 = table.cell({ row: rowIdx, column: 2 }).node();
				bb3_p9_1h.push($('input', cell_1).val().replace('.','').replace(',','.'));
				var cell_2 = table.cell({ row: rowIdx, column: 3 }).node();
				bb3_p9_2h.push($('input', cell_2).val().replace('.','').replace(',','.'));
				var cell_3 = table.cell({ row: rowIdx, column: 4 }).node();
				bb3_p9_3h.push($('input', cell_3).val().replace('.','').replace(',','.'));
				var cell_4 = table.cell({ row: rowIdx, column: 5 }).node();
				bb3_p9_4h.push($('input', cell_4).val().replace('.','').replace(',','.'));
				var cell_5 = table.cell({ row: rowIdx, column: 6 }).node();
				bb3_p9_5h.push($('input', cell_5).val().replace('.','').replace(',','.'));
				var cell_6 = table.cell({ row: rowIdx, column: 7 }).node();
				bb3_p9_6h.push($('input', cell_6).val().replace('.','').replace(',','.'));
				var cell_7 = table.cell({ row: rowIdx, column: 8 }).node();
				bb3_p9_7h.push($('input', cell_7).val().replace('.','').replace(',','.'));
				if ($('input', cell_1).val().length>0 && parseFloat($('input', cell_1).val().replace('.','').replace(',','.'))<0){
					errors++;
					$('input', cell_1).css('border', '1px solid red');
				}
				if ($('input', cell_2).val().length>0 && parseFloat($('input', cell_2).val().replace('.','').replace(',','.'))<0){
					errors++;
					$('input', cell_2).css('border', '1px solid red');
				}
				if ($('input', cell_3).val().length>0 && parseFloat($('input', cell_3).val().replace('.','').replace(',','.'))<0){
					errors++;
					$('input', cell_3).css('border', '1px solid red');
				}
				if ($('input', cell_4).val().length>0 && parseFloat($('input', cell_4).val().replace('.','').replace(',','.'))<0){
					errors++;
					$('input', cell_4).css('border', '1px solid red');
				}
				if ($('input', cell_5).val().length>0 && parseFloat($('input', cell_5).val().replace('.','').replace(',','.'))<0){
					errors++;
					$('input', cell_5).css('border', '1px solid red');
				}
				if ($('input', cell_6).val().length>0 && parseFloat($('input', cell_6).val().replace('.','').replace(',','.'))<0){
					errors++;
					$('input', cell_6).css('border', '1px solid red');
				}
				if ($('input', cell_7).val().length>0 && parseFloat($('input', cell_7).val().replace('.','').replace(',','.'))<0){
					errors++;
					$('input', cell_7).css('border', '1px solid red');
				}
			});
			if ($("#bb3_p9_1").val().length==0 || bb3_p9_1<0) $("#bb3_p9_1").css('border', '1px solid red');	
			else $("#bb3_p9_1").css('border', '1px dashed #bbbcc0');
			
			if ($("#bb3_p9_2").val().length==0 || bb3_p9_2<0) $("#bb3_p9_2").css('border', '1px solid red');
			else $("#bb3_p9_2").css('border', '1px dashed #bbbcc0');
			
			if ($("#bb3_p9_3").val().length==0 || bb3_p9_3<0) $("#bb3_p9_3").css('border', '1px solid red');
			else $("#bb3_p9_3").css('border', '1px dashed #bbbcc0');
			
			if ($("#bb3_p9_4").val().length==0 || bb3_p9_4<0) $("#bb3_p9_4").css('border', '1px solid red');
			else $("#bb3_p9_4").css('border', '1px dashed #bbbcc0');
			
			if ($("#bb3_p9_5").val().length==0 || bb3_p9_5<0) $("#bb3_p9_5").css('border', '1px solid red');
			else $("#bb3_p9_5").css('border', '1px dashed #bbbcc0');
			
			if ($("#bb3_p9_6").val().length==0 || bb3_p9_6<0) $("#bb3_p9_6").css('border', '1px solid red');
			else $("#bb3_p9_6").css('border', '1px dashed #bbbcc0');
			
			if ($("#bb3_p9_7").val().length==0 || bb3_p9_7<0) $("#bb3_p9_7").css('border', '1px solid red');
			else $("#bb3_p9_7").css('border', '1px dashed #bbbcc0');
			
			if ($("#bb3_p9_1").val().length==0 || $("#bb3_p9_2").val().length==0 || $("#bb3_p9_3").val().length==0 || $("#bb3_p9_4").val().length==0 || $("#bb3_p9_5").val().length==0 || $("#bb3_p9_6").val().length==0 || $("#bb3_p9_7").val().length==0) $("#error_bb3_p9").html('* Campos obligatorios');
			else if ( bb3_p9_1<0 || bb3_p9_2<0 || bb3_p9_3<0 || bb3_p9_4<0 || bb3_p9_5<0 || bb3_p9_6<0 || bb3_p9_7<0 || errors>0) $("#error_bb3_p9").html('* Los valores deben ser positivos');
			//else if (parseFloat(bb3_p9_1) + parseFloat(bb3_p9_2) + parseFloat(bb3_p9_3) > 100) $("#error_bb3_p9").html('* Porcentaje total mayor que 100');
			
			else{
				//EMMAGATZEMAM RESULTAT
				var postdata = "denominacio="+denominacio+"&pregunta=bb3_p9&bb3_p9_1="+bb3_p9_1+"&bb3_p9_2="+bb3_p9_2+"&bb3_p9_3="+bb3_p9_3+"&bb3_p9_4="+bb3_p9_4+"&bb3_p9_5="+bb3_p9_5+"&bb3_p9_6="+bb3_p9_6+"&bb3_p9_7="+bb3_p9_7+"&bb3_p9_1h="+bb3_p9_1h+"&bb3_p9_2h="+bb3_p9_2h+"&bb3_p9_3h="+bb3_p9_3h+"&bb3_p9_4h="+bb3_p9_4h+"&bb3_p9_5h="+bb3_p9_5h+"&bb3_p9_6h="+bb3_p9_6h+"&bb3_p9_7h="+bb3_p9_7h+"&ids="+ids;
				$.ajax({

					type: "POST",
					url: "ajax_preguntes_usu.php",
					data: postdata,
					success: function(result) {
						if (result!="ko") document.location.href="icirchot_form_usu_es.php?actiu=bb3&p=10&usu_joomla=<?php echo $usu_joomla. ($terms==1 ? '&terms=ok' : '') . ($es_patrono==1 ? ' &es_patrono=1' : ""); ?>";
						//else document.getElementById("resultats").innerHTML=result;
						//else document.location="ifinances_resultats.php?id_form="+result;
						else {
								 alert(result);
						}
					}	
				});
				
			}
			break;
			
		case 'bb3_p10':
			var bb3_p10_1 = $("#bb3_p10_1").prop('checked');
			var bb3_p10_2 = $("#bb3_p10_2").prop('checked');
			var bb3_p10_3 = $("#bb3_p10_3").prop('checked');
			var bb3_p10_4 = $("#bb3_p10_4").prop('checked');
			
			if (!bb3_p10_1 && !bb3_p10_2 && !bb3_p10_3 && !bb3_p10_4)  $("#error_bb3_p10").html('* Seleccionar al menos una de las opciones');
			else {
				//EMMAGATZEMAM RESULTAT
				var postdata = "denominacio="+denominacio+"&pregunta=bb3_p10&bb3_p10_1="+bb3_p10_1+"&bb3_p10_2="+bb3_p10_2+"&bb3_p10_3="+bb3_p10_3+"&bb3_p10_4="+bb3_p10_4;
				$.ajax({

					type: "POST",
					url: "ajax_preguntes_usu.php",
					data: postdata,
					success: function(result) {
						if (result!="ko") document.location.href="icirchot_form_usu_es.php?actiu=bb3&p=11&usu_joomla=<?php echo $usu_joomla. ($terms==1 ? '&terms=ok' : '') . ($es_patrono==1 ? ' &es_patrono=1' : ""); ?>";
						//else document.getElementById("resultats").innerHTML=result;
						//else document.location="ifinances_resultats.php?id_form="+result;
						else {
								 alert(result);
						}
					}	
				});
			}
			break;
		case 'bb3_p11':
			var bb3_p11_1 = parseFloat($("#bb3_p11_1").val().replace('.','').replace(',','.'));
			if ($("#bb3_p11_1").val().length==0 || bb3_p11_1<0) $("#bb3_p11_1").css('border', '1px solid red');	
			else $("#bb3_p11_1").css('border', '1px dashed #bbbcc0');
			
			if ($("#bb3_p11_1").val().length==0) $("#error_bb3_p11").html('* Campos obligatorios');
			else if ( bb3_p11_1<0) $("#error_bb3_p11").html('* Los valores deben ser positivos');
			
			else{
				//EMMAGATZEMAM RESULTAT
				var postdata = "denominacio="+denominacio+"&pregunta=bb3_p11&bb3_p11_1="+bb3_p11_1;
				$.ajax({

					type: "POST",
					url: "ajax_preguntes_usu.php",
					data: postdata,
					success: function(result) {
						if (result!="ko") document.location.href="icirchot_form_usu_es.php?usu_joomla=<?php echo $usu_joomla. ($terms==1 ? '&terms=ok' : '') . ($es_patrono==1 ? ' &es_patrono=1' : ""); ?>";
						//else document.getElementById("resultats").innerHTML=result;
						//else document.location="ifinances_resultats.php?id_form="+result;
						else {
								 alert(result);
						}
					}	
				});
				
			}
			break;
	}
}


function recupera_formulari(id_form, usu_joomla, terms){
	//EMMAGATZEMAM RESULTAT
	var url = "ajax_duplica_form_plantilla.php";
	if (id_form==-2){ //venim de resultats recuperam el darrer formulari
		var postdata = "id_form=0&usu_joomla="+usu_joomla+"&terms="+terms;
		url="ajax_duplica_form.php";
	}else{
		var postdata = "id_form="+id_form+"&usu_joomla="+usu_joomla+"&terms="+terms;
		url="ajax_duplica_form_plantilla.php";
	}
	
	if (id_form==0) {
		document.location.href="icirchot_form_usu_es.php?form=blanc&usu_joomla=<?php echo $usu_joomla. ($terms==1 ? '&terms=ok' : '') . ($es_patrono==1 ? ' &es_patrono=1' : ""); ?>";
	}else{
		$.ajax({

			type: "POST",
			url: url,
			data: postdata,
			success: function(result) {
				//alert(result);
				if (result!="ko") document.location.href="icirchot_form_usu_es.php?usu_joomla=<?php echo $usu_joomla. ($terms==1 ? '&terms=ok' : '') . ($es_patrono==1 ? ' &es_patrono=1' : ""); ?>";
				//else document.getElementById("resultats").innerHTML=result;
				//else document.location="ifinances_resultats.php?id_form="+result;
				else {
						alert(result);
				}
			}	
		});
	}
}
</script>