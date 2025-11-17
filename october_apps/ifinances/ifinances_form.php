<?php 
$idioma = 'es';
include('dades_form.php');
?>

<!DOCTYPE html>
<html>
   <head>
    <title>i|finances</title>

    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<link rel="stylesheet" href="css/kube.css<?php echo '?'.mt_rand(); ?>" />
	<link rel="stylesheet" href="css/style.css<?php echo '?'.mt_rand(); ?>" />
	
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/5.0.0/normalize.min.css">
    <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" />
	   
    <link rel='stylesheet prefetch' href='//cdnjs.cloudflare.com/ajax/libs/font-awesome/4.6.3/css/font-awesome.min.css'>
    <script src="//ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="//code.jquery.com/ui/1.11.0/jquery-ui.js"></script>
    <link rel="stylesheet" href="//ajax.googleapis.com/ajax/libs/jqueryui/1.8.16/themes/base/jquery-ui.css">
	<link rel="stylesheet" href="css/custom.css?<?php echo '?'.mt_rand(); ?>" />
	<script src="js/basics.js?<?php echo '?'.mt_rand(); ?>"></script>

</head>
<body style="padding:0 !important;">
<h1 style="font-weight:500;">Mis datos</h1>
<p>A través del siguiente formulario es posible introducir el valor de los principales parámetros contables de la empresa, los cuales se referencian a las casillas de los modelos oficiales (pyme, abreviado o normal), correspondientes a:</p>
		<p><span style="color:#ffa101; margin-right:5px;">•</span>Situación de partida, como valoración inicial del riesgo financiero a la que la empresa desea sujetar la proyección de escenarios. Dicha situación puede apelar a las últimas cuentas aprobadas, el estado de las cuentas en el momento actual o las cuentas correspondientes a un ejercicio especial para la empresa por su nivel de actividad, política de inversión, etc.</p>
		<p><span style="color:#ffa101; margin-right:5px;">•</span>Escenarios, como valoración de la sensibilidad del riesgo financiero en situaciones concretas que la empresa desea contrastar antes de tomar nuevas decisiones. Estos escenarios se pueden trazar de acuerdo con eventos y cambios de contexto económico esperados por la empresa, modificaciones de las condiciones financieras asumidas, impacto de la planificación de nuevas operaciones de endeudamiento e inversión, etc.</p>

		<p style="margin-top:30px; font-size:11px;"><span style="color:#ffa101; font-size:11px;"">Nota:</span> Si no se desea trazar escenarios, <span style="color:#ffa101; font-size:11px;"">i|finanzas</span> se puede utilizar para obtener el autodiagnóstico restringido únicamente a la situación de partida. Así mismo, una vez visualizados los resultados, es posible volver al formulario y modificar o completar los datos introducidos inicialmente.</p>
	<div id="resultats"></div>
  <center><p><section id="contingut_1" class="hidden1" style="padding-top: 0px; padding-bottom:10px;padding-left:0px; padding-right:0px;">
  <div style=" width:100%; text-align:center; padding:0px;">
        
        <section>
            
			<form method="post" name="form_impulsa" class="forms forms-inline-list" style="margin-top:0px" ><!-- action="resultats.php" onSubmit="return validacio_formulari();"-->
              <fieldset>
				  <input type="hidden" id="idioma" value="es"/>
				  <span class="width-20" >&nbsp;</span>
				  <span class="width-20 titular" id="esc0_desc" name="esc0_desc"><?php echo $desc_esc0; ?></span>
				  <span class="width-20 titular2" id="esc1_desc" name="esc1_desc"><?php echo $desc_esc1; ?></span>
				  <span class="width-20 titular2" id="esc2_desc" name="esc2_desc"><?php echo $desc_esc2; ?></span>
				  <span class="width-20 titular2" id="esc3_desc" name="esc3_desc"><?php echo $desc_esc3; ?></span>
				  <div style=" border:0px dotted #ccc; padding:5px; padding-bottom: 25px; border-top: none;"> 
					  <label>
						  <span class="width-20" >&nbsp;</span>
						  <span class="width-20 editable" style="text-align: right; color:#ffa101; text-decoration:underline; font-size: 13px;" id="esc0_edit" name="esc0_edit">Renombrar</span>
						  <span class="width-20 editable1" style="text-align: right; color:#444; text-decoration:underline; font-size: 13px;" id="esc1_edit" name="esc1_edit">Renombrar</span>
						  <span class="width-20 editable2" style="text-align: right; color:#444; text-decoration:underline; font-size: 13px;" id="esc2_edit" name="esc2_edit">Renombrar</span>
						  <span class="width-20 editable3" style="text-align: right; color:#444; text-decoration:underline; font-size: 13px;" id="esc3_edit" name="esc3_edit">Renombrar</span>
					  </label>
				  </div>
		
					<div style=" border:0px dotted #ccc; padding:5px; padding-bottom: 25px; border-top: none;"> 
					  <!-- titols columnes-->
					  <label style="padding-top: 10px; padding-bottom: 0px;"><h1 style="font-size:17px; color:#ffa101;">Balance</h1> 
					  <span class="width-20">&nbsp;</span>
					  <span class="width-8" style="text-align: center;margin-left:5px;margin-right:10px; color:#ffa101; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 83% 0%; cursor: help; " onMouseOver="javascript:show('tooltip_unitat');" onMouseOut="javascript:hide('tooltip_unitat');">Unidad</span>
					  <span class="width-10" style="text-align: center;margin-left:0px;margin-right:5px; color:#ffa101; ">Valor</span>
					  <span class="width-10" style="text-align: center;margin-left:4px;margin-right:5px; ">Valor</span>
					  <span class="width-8" style="text-align: center;margin-left:0px;margin-right:10px;background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 70% 0%; cursor: help; " onMouseOver="javascript:show('tooltip_variacio');" onMouseOut="javascript:hide('tooltip_variacio');">Var.</span>
					  <span class="width-10" style="text-align: center;margin-left:4px;margin-right:5px; ">Valor</span>
					  <span class="width-8" style="text-align: center;margin-left:0px;margin-right:10px; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 70% 0%; cursor: help; " onMouseOver="javascript:show('tooltip_variacio');" onMouseOut="javascript:hide('tooltip_variacio');">Var.</span>
					  <span class="width-10" style="text-align: center;margin-left:4px;margin-right:5px; ">Valor</span>
					  <span class="width-8" style="text-align: center;background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 70% 0%; cursor: help; " onMouseOver="javascript:show('tooltip_variacio');" onMouseOut="javascript:hide('tooltip_variacio');">Var.</span>

					  <label id="camp_total_actiu">
						  <span class="width-20" style="background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 53% 0%; cursor: help; " onMouseOver="javascript:show('casella_actiu_total');" onMouseOut="javascript:hide('casella_actiu_total');">&nbsp;&nbsp;&nbsp;Activo total</span>
						  <select name="unitat" id="unitat" class="width-8" style="color:#444; font-family: Inter,Arial,sans-serif;margin-left:0px;margin-right:5px; border-color: #ffa101; height: 33px;" tabindex="1">
						    <option value="0" <?php if ($unitats == 0) echo "selected"; ?> style="color:#999;">Elegir una opción</option> 
						    <option value="1" <?php if ($unitats == 1) echo "selected"; ?> style="color:#444;">Euros</option> 
                            <option value="2" <?php if ($unitats == 2) echo "selected"; ?> style="color:#444;">Miles de euros</option> 
							<option value="3" <?php if ($unitats == 3) echo "selected"; ?> style="color:#444;">Millones de euros</option> 
                          </select>
						  <input type="text" name="actiu_total_esc0" id="actiu_total_esc0" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:10px; border-color: #ffa101;" value="<?php echo $actiu_total_esc0; ?>" tabindex="2"/>

						  <input type="text" name="actiu_total_esc1" id="actiu_total_esc1" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:4px;margin-right:5px; border-color: #444;" value="<?php echo $actiu_total_esc1; ?>" tabindex="18"/>
						  <input type="text" name="var_actiu_total_esc1" id="var_actiu_total_esc1" class="width-8" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:10px; border-color: #999; background-color: #eee" value="<?php echo $var_actiu_total_esc1; ?>" readonly/>

						  <input type="text" name="actiu_total_esc2" id="actiu_total_esc2" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:4px;margin-right:5px; border-color: #444;" value="<?php echo $actiu_total_esc2; ?>" tabindex="34"/>
						  <input type="text" name="var_actiu_total_esc2" id="var_actiu_total_esc2" class="width-8" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:10px; border-color: #999; background-color: #eee" value="<?php echo $var_actiu_total_esc2; ?>" readonly/>

						  <input type="text" name="actiu_total_esc3" id="actiu_total_esc3" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:4px;margin-right:5px; border-color: #444;" value="<?php echo $actiu_total_esc3; ?>" tabindex="50"/>
						  <input type="text" name="var_actiu_total_esc3" id="var_actiu_total_esc3" class="width-8" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:0px; border-color: #999; background-color: #eee" value="<?php echo $var_actiu_total_esc3; ?>" readonly/>
						</label>
						  
						  
						<label id="camp_actiu_no_corrent">
						  <span class="width-20" style="background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 80% 0%; cursor: help; " onMouseOver="javascript:show('casella_actiu_no_corrent');" onMouseOut="javascript:hide('casella_actiu_no_corrent');">&nbsp;&nbsp;&nbsp;Activo no corriente</span>
						  <input type="text"  class="width-8 unitat" style="margin-left:0px;margin-right:5px; border-color: #ffa101; background-color: #eee" value="<?php echo $text_unitats; ?>" readonly/>
						  <input type="text" name="actiu_no_corr_esc0" id="actiu_no_corr_esc0" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:10px; border-color: #ffa101;" value="<?php echo $actiu_no_corr_esc0; ?>" tabindex="3"/>

						  <input type="text" name="actiu_no_corr_esc1" id="actiu_no_corr_esc1" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:4px;margin-right:5px; border-color: #444;" value="<?php echo $actiu_no_corr_esc1; ?>" tabindex="19"/>
						  <input type="text" name="var_actiu_no_corr_esc1" id="var_actiu_no_corr_esc1" class="width-8" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:10px; border-color: #999; background-color: #eee" value="<?php echo $var_actiu_no_corr_esc1; ?>" readonly/>

						  <input type="text" name="actiu_no_corr_esc2" id="actiu_no_corr_esc2" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:4px;margin-right:5px; border-color: #444;" value="<?php echo $actiu_no_corr_esc2; ?>" tabindex="35"/>
						  <input type="text" name="var_actiu_no_corr_esc2" id="var_actiu_no_corr_esc2" class="width-8" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:10px; border-color: #999; background-color: #eee" value="<?php echo $var_actiu_no_corr_esc2; ?>" readonly/>

						  <input type="text" name="actiu_no_corr_esc3" id="actiu_no_corr_esc3" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:4px;margin-right:5px; border-color: #444;" value="<?php echo $actiu_no_corr_esc3; ?>" tabindex="51"/>
						  <input type="text" name="var_actiu_no_corr_esc3" id="var_actiu_no_corr_esc3" class="width-8" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:0px; border-color: #999; background-color: #eee" value="<?php echo $var_actiu_no_corr_esc3; ?>" readonly/>
						</label>
						  
						  
						<label id="camp_actiu_corrent">
						  <span class="width-20" style="background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 70% 0%; cursor: help; " onMouseOver="javascript:show('casella_actiu_corrent');" onMouseOut="javascript:hide('casella_actiu_corrent');">&nbsp;&nbsp;&nbsp;Activo corriente</span>
						  <input type="text"  class="width-8 unitat" style="margin-left:0px;margin-right:5px; border-color: #ffa101; background-color: #eee" value="<?php echo $text_unitats; ?>" readonly/>
						  <input type="text" name="actiu_corr_esc0" id="actiu_corr_esc0" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:10px; border-color: #ffa101;" value="<?php echo $actiu_corr_esc0; ?>" tabindex="4"/>

						  <input type="text" name="actiu_corr_esc1" id="actiu_corr_esc1" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:4px;margin-right:5px; border-color: #444;" value="<?php echo $actiu_corr_esc1; ?>" tabindex="20"/>
						  <input type="text" name="var_actiu_corr_esc1" id="var_actiu_corr_esc1" class="width-8" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:10px; border-color: #999; background-color: #eee" value="<?php echo $var_actiu_corr_esc1; ?>" readonly/>

						  <input type="text" name="actiu_corr_esc2" id="actiu_corr_esc2" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:4px;margin-right:5px; border-color: #444;" value="<?php echo $actiu_corr_esc2; ?>" tabindex="36"/>
						  <input type="text" name="var_actiu_corr_esc2" id="var_actiu_corr_esc2" class="width-8" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:10px; border-color: #999; background-color: #eee" value="<?php echo $var_actiu_corr_esc2; ?>" readonly/>

						  <input type="text" name="actiu_corr_esc3" id="actiu_corr_esc3" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:4px;margin-right:5px; border-color: #444;" value="<?php echo $actiu_corr_esc3; ?>" tabindex="52"/>
						  <input type="text" name="var_actiu_corr_esc3" id="var_actiu_corr_esc3" class="width-8" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:0px; border-color: #999; background-color: #eee" value="<?php echo $var_actiu_corr_esc3; ?>" readonly/>
						</label>
						  
						  
						<label id="camp_patrimoni_net">
						  <span class="width-20" style="background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 68% 0%; cursor: help; " onMouseOver="javascript:show('casella_patrimoni_net');" onMouseOut="javascript:hide('casella_patrimoni_net');">&nbsp;&nbsp;&nbsp;Patrimonio neto</span>
						  <input type="text"  class="width-8 unitat" style="margin-left:0px;margin-right:5px; border-color: #ffa101; background-color: #eee" value="<?php echo $text_unitats; ?>" readonly/>
						  <input type="text" name="patrimoni_net_esc0" id="patrimoni_net_esc0" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:10px; border-color: #ffa101;" value="<?php echo $patrimoni_net_esc0; ?>" tabindex="5"/>

						  <input type="text" name="patrimoni_net_esc1" id="patrimoni_net_esc1" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:4px;margin-right:5px; border-color: #444;" value="<?php echo $patrimoni_net_esc1; ?>" tabindex="21"/>
						  <input type="text" name="var_patrimoni_net_esc1" id="var_patrimoni_net_esc1" class="width-8" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:10px; border-color: #999; background-color: #eee" value="<?php echo $var_patrimoni_net_esc1; ?>" readonly/>

						  <input type="text" name="patrimoni_net_esc2" id="patrimoni_net_esc2" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:4px;margin-right:5px; border-color: #444;" value="<?php echo $patrimoni_net_esc2; ?>" tabindex="37"/>
						  <input type="text" name="var_patrimoni_net_esc2" id="var_patrimoni_net_esc2" class="width-8" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:10px; border-color: #999; background-color: #eee" value="<?php echo $var_patrimoni_net_esc2; ?>" readonly/>

						  <input type="text" name="patrimoni_net_esc3" id="patrimoni_net_esc3" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:4px;margin-right:5px; border-color: #444;" value="<?php echo $patrimoni_net_esc3; ?>" tabindex="53"/>
						  <input type="text" name="var_patrimoni_net_esc3" id="var_patrimoni_net_esc3" class="width-8" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:0px; border-color: #999; background-color: #eee" value="<?php echo $var_patrimoni_net_esc3; ?>" readonly/>
						</label>
						  
						  
						<label id="camp_passiu_no_corr">
						  <span class="width-20" style="background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 80% 0%; cursor: help; " onMouseOver="javascript:show('casella_passiu_no_corr');" onMouseOut="javascript:hide('casella_passiu_no_corr');">&nbsp;&nbsp;&nbsp;Pasivo no corriente</span>
						  <input type="text"  class="width-8 unitat" style="margin-left:0px;margin-right:5px; border-color: #ffa101; background-color: #eee" value="<?php echo $text_unitats; ?>" readonly/>
						  <input type="text" name="passiu_no_corr_esc0" id="passiu_no_corr_esc0" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:10px; border-color: #ffa101;" value="<?php echo $passiu_no_corr_esc0; ?>" tabindex="6"/>

						  <input type="text" name="passiu_no_corr_esc1" id="passiu_no_corr_esc1" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:4px;margin-right:5px; border-color: #444;" value="<?php echo $passiu_no_corr_esc1; ?>" tabindex="22"/>
						  <input type="text" name="var_passiu_no_corr_esc1" id="var_passiu_no_corr_esc1" class="width-8" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:10px; border-color: #999; background-color: #eee" value="<?php echo $var_passiu_no_corr_esc1; ?>" readonly/>

						  <input type="text" name="passiu_no_corr_esc2" id="passiu_no_corr_esc2" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:4px;margin-right:5px; border-color: #444;" value="<?php echo $passiu_no_corr_esc2; ?>" tabindex="38"/>
						  <input type="text" name="var_passiu_no_corr_esc2" id="var_passiu_no_corr_esc2" class="width-8" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:10px; border-color: #999; background-color: #eee" value="<?php echo $var_passiu_no_corr_esc2; ?>" readonly/>

						  <input type="text" name="passiu_no_corr_esc3" id="passiu_no_corr_esc3" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:4px;margin-right:5px; border-color: #444;" value="<?php echo $passiu_no_corr_esc3; ?>" tabindex="54"/>
						  <input type="text" name="var_passiu_no_corr_esc3" id="var_passiu_no_corr_esc3" class="width-8" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:0px; border-color: #999; background-color: #eee" value="<?php echo $var_passiu_no_corr_esc3; ?>" readonly/>
						</label>
						  
						  
						<label id="camp_passiu_corr">
						  <span class="width-20" style="background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 69% 0%; cursor: help; " onMouseOver="javascript:show('casella_passiu_corr');" onMouseOut="javascript:hide('casella_passiu_corr');">&nbsp;&nbsp;&nbsp;Pasivo corriente</span>
						  <input type="text"  class="width-8 unitat" style="margin-left:0px;margin-right:5px; border-color: #ffa101; background-color: #eee" value="<?php echo $text_unitats; ?>" readonly/>
						  <input type="text" name="passiu_corr_esc0" id="passiu_corr_esc0" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:10px; border-color: #ffa101;" value="<?php echo $passiu_corr_esc0; ?>" tabindex="7"/>

						  <input type="text" name="passiu_corr_esc1" id="passiu_corr_esc1" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:4px;margin-right:5px; border-color: #444;" value="<?php echo $passiu_corr_esc1; ?>" tabindex="23"/>
						  <input type="text" name="var_passiu_corr_esc1" id="var_passiu_corr_esc1" class="width-8" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:10px; border-color: #999; background-color: #eee" value="<?php echo $var_passiu_corr_esc1; ?>" readonly/>

						  <input type="text" name="passiu_corr_esc2" id="passiu_corr_esc2" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:4px;margin-right:5px; border-color: #444;" value="<?php echo $passiu_corr_esc2; ?>" tabindex="39"/>
						  <input type="text" name="var_passiu_corr_esc2" id="var_passiu_corr_esc2" class="width-8" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:10px; border-color: #999; background-color: #eee" value="<?php echo $var_passiu_corr_esc2; ?>" readonly/>

						  <input type="text" name="passiu_corr_esc3" id="passiu_corr_esc3" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:4px;margin-right:5px; border-color: #444;" value="<?php echo $passiu_corr_esc3; ?>" tabindex="55"/>
						  <input type="text" name="var_passiu_corr_esc3" id="var_passiu_corr_esc3" class="width-8" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:0px; border-color: #999; background-color: #eee" value="<?php echo $var_passiu_corr_esc3; ?>" readonly/>
						</label>
						  
						  
						<label id="camp_efectiu">
						  <span class="width-20" style="background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 95% 0%; cursor: help; " onMouseOver="javascript:show('casella_efectiu');" onMouseOut="javascript:hide('casella_efectiu');">&nbsp;&nbsp;&nbsp;Efectivo y otros activos<br/>&nbsp;&nbsp;&nbsp;líquidos equivalentes</span>
						  <input type="text"  class="width-8 unitat" style="margin-left:0px;margin-right:5px; border-color: #ffa101; background-color: #eee" value="<?php echo $text_unitats; ?>" readonly/>
						  <input type="text" name="efectiu_esc0" id="efectiu_esc0" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:10px; border-color: #ffa101;" value="<?php echo $efectiu_esc0; ?>" tabindex="8"/>

						  <input type="text" name="efectiu_esc1" id="efectiu_esc1" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:4px;margin-right:5px; border-color: #444;" value="<?php echo $efectiu_esc1; ?>" tabindex="24"/>
						  <input type="text" name="var_efectiu_esc1" id="var_efectiu_esc1" class="width-8" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:10px; border-color: #999; background-color: #eee" value="<?php echo $var_efectiu_esc1; ?>" readonly/>

						  <input type="text" name="efectiu_esc2" id="efectiu_esc2" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:4px;margin-right:5px; border-color: #444;" value="<?php echo $efectiu_esc2; ?>" tabindex="40"/>
						  <input type="text" name="var_efectiu_esc2" id="var_efectiu_esc2" class="width-8" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:10px; border-color: #999; background-color: #eee" value="<?php echo $var_efectiu_esc2; ?>" readonly/>

						  <input type="text" name="efectiu_esc3" id="efectiu_esc3" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:4px;margin-right:5px; border-color: #444;" value="<?php echo $efectiu_esc3; ?>" tabindex="56"/>
						  <input type="text" name="var_efectiu_esc3" id="var_efectiu_esc3" class="width-8" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:0px; border-color: #999; background-color: #eee" value="<?php echo $var_efectiu_esc3; ?>" readonly/>
						</label>
						  
						  
						<label id="camp_existencies">
						  <span class="width-20" style="background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 52% 0%; cursor: help; " onMouseOver="javascript:show('casella_existencies');" onMouseOut="javascript:hide('casella_existencies');">&nbsp;&nbsp;&nbsp;Existencias</span>
						  <input type="text"  class="width-8 unitat" style="margin-left:0px;margin-right:5px; border-color: #ffa101; background-color: #eee" value="<?php echo $text_unitats; ?>" readonly/>
						  <input type="text" name="existencies_esc0" id="existencies_esc0" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:10px; border-color: #ffa101;" value="<?php echo $existencies_esc0; ?>" tabindex="9"/>

						  <input type="text" name="existencies_esc1" id="existencies_esc1" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:4px;margin-right:5px; border-color: #444;" value="<?php echo $existencies_esc1; ?>" tabindex="25"/>
						  <input type="text" name="var_existencies_esc1" id="var_existencies_esc1" class="width-8" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:10px; border-color: #999; background-color: #eee" value="<?php echo $var_existencies_esc1; ?>" readonly/>

						  <input type="text" name="existencies_esc2" id="existencies_esc2" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:4px;margin-right:5px; border-color: #444;" value="<?php echo $existencies_esc2; ?>" tabindex="41"/>
						  <input type="text" name="var_existencies_esc2" id="var_existencies_esc2" class="width-8" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:10px; border-color: #999; background-color: #eee" value="<?php echo $var_existencies_esc2; ?>" readonly/>

						  <input type="text" name="existencies_esc3" id="existencies_esc3" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:4px;margin-right:5px; border-color: #444;" value="<?php echo $existencies_esc3; ?>" tabindex="57"/>
						  <input type="text" name="var_existencies_esc3" id="var_existencies_esc3" class="width-8" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:0px; border-color: #999; background-color: #eee" value="<?php echo $var_existencies_esc3; ?>" readonly/>
						</label>
						  
						  
						<label id="camp_deutors_com">
						  <span class="width-20" style="background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 96% 0%; cursor: help; " onMouseOver="javascript:show('casella_deutors_com');" onMouseOut="javascript:hide('casella_deutors_com');">&nbsp;&nbsp;&nbsp;Deudores comerciales y<br/>&nbsp;&nbsp;&nbsp;otras cuentas a cobrar</span>
						  <input type="text"  class="width-8 unitat" style="margin-left:0px;margin-right:5px; border-color: #ffa101; background-color: #eee" value="<?php echo $text_unitats; ?>" readonly/>
						  <input type="text" name="deutors_com_esc0" id="deutors_com_esc0" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:10px; border-color: #ffa101;" value="<?php echo $deutors_com_esc0; ?>" tabindex="10"/>

						  <input type="text" name="deutors_com_esc1" id="deutors_com_esc1" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:4px;margin-right:5px; border-color: #444;" value="<?php echo $deutors_com_esc1; ?>" tabindex="26"/>
						  <input type="text" name="var_deutors_com_esc1" id="var_deutors_com_esc1" class="width-8" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:10px; border-color: #999; background-color: #eee" value="<?php echo $var_deutors_com_esc1; ?>" readonly/>

						  <input type="text" name="deutors_com_esc2" id="deutors_com_esc2" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:4px;margin-right:5px; border-color: #444;" value="<?php echo $deutors_com_esc2; ?>" tabindex="42"/>
						  <input type="text" name="var_deutors_com_esc2" id="var_deutors_com_esc2" class="width-8" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:10px; border-color: #999; background-color: #eee" value="<?php echo $var_deutors_com_esc2; ?>" readonly/>

						  <input type="text" name="deutors_com_esc3" id="deutors_com_esc3" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:4px;margin-right:5px; border-color: #444;" value="<?php echo $deutors_com_esc3; ?>" tabindex="58"/>
						  <input type="text" name="var_deutors_com_esc3" id="var_deutors_com_esc3" class="width-8" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:0px; border-color: #999; background-color: #eee" value="<?php echo $var_deutors_com_esc3; ?>" readonly/>
						</label>
						  
						  
						<label id="camp_deuta_ord">
						  <span class="width-20" style="background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 87% 0%; cursor: help; " onMouseOver="javascript:show('casella_deuta_ord');" onMouseOut="javascript:hide('casella_deuta_ord');">&nbsp;&nbsp;&nbsp;Deuda ordinaria total</span>
						  <input type="text"  class="width-8 unitat" style="margin-left:0px;margin-right:5px; border-color: #ffa101; background-color: #eee" value="<?php echo $text_unitats; ?>" readonly/>
						  <input type="text" name="deuta_ord_esc0" id="deuta_ord_esc0" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:10px; border-color: #ffa101;" value="<?php echo $deuta_ord_esc0; ?>" tabindex="11"/>

						  <input type="text" name="deuta_ord_esc1" id="deuta_ord_esc1" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:4px;margin-right:5px; border-color: #444;" value="<?php echo $deuta_ord_esc1; ?>" tabindex="27"/>
						  <input type="text" name="var_deuta_ord_esc1" id="var_deuta_ord_esc1" class="width-8" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:10px; border-color: #999; background-color: #eee" value="<?php echo $var_deuta_ord_esc1; ?>" readonly/>

						  <input type="text" name="deuta_ord_esc2" id="deuta_ord_esc2" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:4px;margin-right:5px; border-color: #444;" value="<?php echo $deuta_ord_esc2; ?>" tabindex="43"/>
						  <input type="text" name="var_deuta_ord_esc2" id="var_deuta_ord_esc2" class="width-8" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:10px; border-color: #999; background-color: #eee" value="<?php echo $var_deuta_ord_esc2; ?>" readonly/>

						  <input type="text" name="deuta_ord_esc3" id="deuta_ord_esc3" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:4px;margin-right:5px; border-color: #444;" value="<?php echo $deuta_ord_esc3; ?>" tabindex="59"/>
						  <input type="text" name="var_deuta_ord_esc3" id="var_deuta_ord_esc3" class="width-8" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:0px; border-color: #999; background-color: #eee" value="<?php echo $var_deuta_ord_esc3; ?>" readonly/>
						</label>
					</div> 
              </fieldset>
			  <fieldset>
				  <div style=" border:0px dotted #ccc; padding:5px; padding-bottom: 25px; border-top: none;"> 
					  <!-- titols columnes-->
					  <label style="padding-top: 10px; padding-bottom: 0px;"><h1 style="font-size:17px; color:#ffa101;">Cuenta de resultados</h1>
						  
						  
						<label id="camp_res_abans_imp">
						  <span class="width-20" style="background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 84% 0%; cursor: help; " onMouseOver="javascript:show('casella_res_abans_imp');" onMouseOut="javascript:hide('casella_res_abans_imp');">&nbsp;&nbsp;&nbsp;Resultados antes de <br/>&nbsp;&nbsp;&nbsp;impuestos</span>
						  <input type="text"  class="width-8 unitat" style="margin-left:0px;margin-right:5px; border-color: #ffa101; background-color: #eee" value="<?php echo $text_unitats; ?>" readonly/>
						  <input type="text" name="res_abans_imp_esc0" id="res_abans_imp_esc0" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:10px; border-color: #ffa101;" value="<?php echo $res_abans_imp_esc0; ?>" tabindex="12"/>

						  <input type="text" name="res_abans_imp_esc1" id="res_abans_imp_esc1" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:4px;margin-right:5px; border-color: #444;" value="<?php echo $res_abans_imp_esc1; ?>" tabindex="28"/>
						  <input type="text" name="var_res_abans_imp_esc1" id="var_res_abans_imp_esc1" class="width-8" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:10px; border-color: #999; background-color: #eee" value="<?php echo $var_res_abans_imp_esc1; ?>" readonly/>

						  <input type="text" name="res_abans_imp_esc2" id="res_abans_imp_esc2" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:4px;margin-right:5px; border-color: #444;" value="<?php echo $res_abans_imp_esc2; ?>" tabindex="44"/>
						  <input type="text" name="var_res_abans_imp_esc2" id="var_res_abans_imp_esc2" class="width-8" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:10px; border-color: #999; background-color: #eee" value="<?php echo $var_res_abans_imp_esc2; ?>" readonly/>

						  <input type="text" name="res_abans_imp_esc3" id="res_abans_imp_esc3" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:4px;margin-right:5px; border-color: #444;" value="<?php echo $res_abans_imp_esc3; ?>" tabindex="60"/>
						  <input type="text" name="var_res_abans_imp_esc3" id="var_res_abans_imp_esc3" class="width-8" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:0px; border-color: #999; background-color: #eee" value="<?php echo $var_res_abans_imp_esc3; ?>" readonly/>
						</label>
						  
						  
						<label id="camp_desp_finan">
						  <span class="width-20" style="background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 78% 0%; cursor: help; " onMouseOver="javascript:show('casella_desp_finan');" onMouseOut="javascript:hide('casella_desp_finan');">&nbsp;&nbsp;&nbsp;Gastos financieros</span>
						  <input type="text"  class="width-8 unitat" style="margin-left:0px;margin-right:5px; border-color: #ffa101; background-color: #eee" value="<?php echo $text_unitats; ?>" readonly/>
						  <input type="text" name="desp_finan_esc0" id="desp_finan_esc0" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:10px; border-color: #ffa101;" value="<?php echo $desp_finan_esc0; ?>" tabindex="13"/>

						  <input type="text" name="desp_finan_esc1" id="desp_finan_esc1" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:4px;margin-right:5px; border-color: #444;" value="<?php echo $desp_finan_esc1; ?>" tabindex="29"/>
						  <input type="text" name="var_desp_finan_esc1" id="var_desp_finan_esc1" class="width-8" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:10px; border-color: #999; background-color: #eee" value="<?php echo $var_desp_finan_esc1; ?>" readonly/>

						  <input type="text" name="desp_finan_esc2" id="desp_finan_esc2" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:4px;margin-right:5px; border-color: #444;" value="<?php echo $desp_finan_esc2; ?>" tabindex="45"/>
						  <input type="text" name="var_desp_finan_esc2" id="var_desp_finan_esc2" class="width-8" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:10px; border-color: #999; background-color: #eee" value="<?php echo $var_desp_finan_esc2; ?>" readonly/>

						  <input type="text" name="desp_finan_esc3" id="desp_finan_esc3" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:4px;margin-right:5px; border-color: #444;" value="<?php echo $desp_finan_esc3; ?>" tabindex="61"/>
						  <input type="text" name="var_desp_finan_esc3" id="var_desp_finan_esc3" class="width-8" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:0px; border-color: #999; background-color: #eee" value="<?php echo $var_desp_finan_esc3; ?>" readonly/>
						</label>
						  
						  
						<label id="camp_ebit">
						  <span class="width-20" style="background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 75% 0%; cursor: help; " onMouseOver="javascript:show('casella_ebit');" onMouseOut="javascript:hide('casella_ebit');">&nbsp;&nbsp;&nbsp;%var. anual · EBIT</span>
						  <input type="text"  class="width-8" style="margin-left:0px;margin-right:5px; border-color: #ffa101; background-color: #eee" value="%" readonly/>
						  <input type="text" name="ebit_esc0" id="ebit_esc0" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:10px; border-color: #ffa101;" value="<?php echo $ebit_esc0; ?>" tabindex="14"/>

						  <input type="text" name="ebit_esc1" id="ebit_esc1" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:4px;margin-right:5px; border-color: #444;" value="<?php echo $ebit_esc1; ?>" tabindex="30"/>
						  <input type="text" name="var_ebit_esc1" id="var_ebit_esc1" class="width-8" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:10px; border-color: #999; background-color: #eee" value="<?php echo $var_ebit_esc1; ?>" readonly/>

						  <input type="text" name="ebit_esc2" id="ebit_esc2" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:4px;margin-right:5px; border-color: #444;" value="<?php echo $ebit_esc2; ?>" tabindex="46"/>
						  <input type="text" name="var_ebit_esc2" id="var_ebit_esc2" class="width-8" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:10px; border-color: #999; background-color: #eee" value="<?php echo $var_ebit_esc2; ?>" readonly/>

						  <input type="text" name="ebit_esc3" id="ebit_esc3" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:4px;margin-right:5px; border-color: #444;" value="<?php echo $ebit_esc3; ?>" tabindex="62"/>
						  <input type="text" name="var_ebit_esc3" id="var_ebit_esc3" class="width-8" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:0px; border-color: #999; background-color: #eee" value="<?php echo $var_ebit_esc3; ?>" readonly/>
						</label>
						  
						  
						<label id="camp_xifra_neg">
						  <span class="width-20" style="background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 75% 0%; cursor: help; " onMouseOver="javascript:show('casella_xifra_neg');" onMouseOut="javascript:hide('casella_xifra_neg');">&nbsp;&nbsp;&nbsp;Cifra de negocios</span>
						  <input type="text"  class="width-8 unitat" style="margin-left:0px;margin-right:5px; border-color: #ffa101; background-color: #eee" value="<?php echo $text_unitats; ?>" readonly/>
						  <input type="text" name="xifra_neg_esc0" id="xifra_neg_esc0" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:10px; border-color: #ffa101;" value="<?php echo $xifra_neg_esc0; ?>" tabindex="15"/>

						  <input type="text" name="xifra_neg_esc1" id="xifra_neg_esc1" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:4px;margin-right:5px; border-color: #444;" value="<?php echo $xifra_neg_esc1; ?>" tabindex="31"/>
						  <input type="text" name="var_xifra_neg_esc1" id="var_xifra_neg_esc1" class="width-8" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:10px; border-color: #999; background-color: #eee" value="<?php echo $var_xifra_neg_esc1; ?>" readonly/>

						  <input type="text" name="xifra_neg_esc2" id="xifra_neg_esc2" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:4px;margin-right:5px; border-color: #444;" value="<?php echo $xifra_neg_esc2; ?>" tabindex="47"/>
						  <input type="text" name="var_xifra_neg_esc2" id="var_xifra_neg_esc2" class="width-8" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:10px; border-color: #999; background-color: #eee" value="<?php echo $var_xifra_neg_esc2; ?>" readonly/>

						  <input type="text" name="xifra_neg_esc3" id="xifra_neg_esc3" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:4px;margin-right:5px; border-color: #444;" value="<?php echo $xifra_neg_esc3; ?>" tabindex="63"/>
						  <input type="text" name="var_xifra_neg_esc3" id="var_xifra_neg_esc3" class="width-8" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:0px; border-color: #999; background-color: #eee" value="<?php echo $var_xifra_neg_esc3; ?>" readonly/>
						</label>
						  
						  
						<label id="camp_xifra_neg_var">
						  <span class="width-20" style="background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 87% 0%; cursor: help; " onMouseOver="javascript:show('casella_xifra_neg_var');" onMouseOut="javascript:hide('casella_xifra_neg_var');">&nbsp;&nbsp;&nbsp;%var. anual · Cifra de <br/>&nbsp;&nbsp;&nbsp;negocios</span>
						  <input type="text"  class="width-8" style="margin-left:0px;margin-right:5px; border-color: #ffa101; background-color: #eee" value="%" readonly/>
						  <input type="text" name="xifra_neg_var_esc0" id="xifra_neg_var_esc0" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:10px; border-color: #ffa101;" value="<?php echo $xifra_neg_var_esc0; ?>" tabindex="16"/>

						  <input type="text" name="xifra_neg_var_esc1" id="xifra_neg_var_esc1" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:4px;margin-right:5px; border-color: #444;" value="<?php echo $xifra_neg_var_esc1; ?>" tabindex="32"/>
						  <input type="text" name="var_xifra_neg_var_esc1" id="var_xifra_neg_var_esc1" class="width-8" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:10px; border-color: #999; background-color: #eee" value="<?php echo $var_xifra_neg_var_esc1; ?>" readonly/>

						  <input type="text" name="xifra_neg_var_esc2" id="xifra_neg_var_esc2" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:4px;margin-right:5px; border-color: #444;" value="<?php echo $xifra_neg_var_esc2; ?>" tabindex="48"/>
						  <input type="text" name="var_xifra_neg_var_esc2" id="var_xifra_neg_var_esc2" class="width-8" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:10px; border-color: #999; background-color: #eee" value="<?php echo $var_xifra_neg_var_esc2; ?>" readonly/>

						  <input type="text" name="xifra_neg_var_esc3" id="xifra_neg_var_esc3" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:4px;margin-right:5px; border-color: #444;" value="<?php echo $xifra_neg_var_esc3; ?>" tabindex="64"/>
						  <input type="text" name="var_xifra_neg_var_esc3" id="var_xifra_neg_var_esc3" class="width-8" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:0px; border-color: #999; background-color: #eee" value="<?php echo $var_xifra_neg_var_esc3; ?>" readonly/>
						</label>
						  
						  
						<label id="camp_cashflow">
						  <span class="width-20" style="background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 48% 0%; cursor: help; " onMouseOver="javascript:show('casella_cashflow');" onMouseOut="javascript:hide('casella_cashflow');">&nbsp;&nbsp;&nbsp;Cash-flow</span>
						  <input type="text"  class="width-8 unitat" style="margin-left:0px;margin-right:5px; border-color: #ffa101; background-color: #eee" value="<?php echo $text_unitats; ?>" readonly/>
						  <input type="text" name="cashflow_esc0" id="cashflow_esc0" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:10px; border-color: #ffa101;" value="<?php echo $cashflow_esc0; ?>" tabindex="17"/>

						  <input type="text" name="cashflow_esc1" id="cashflow_esc1" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:4px;margin-right:5px; border-color: #444;" value="<?php echo $cashflow_esc1; ?>" tabindex="33"/>
						  <input type="text" name="var_cashflow_esc1" id="var_cashflow_esc1" class="width-8" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:10px; border-color: #999; background-color: #eee" value="<?php echo $var_cashflow_esc1; ?>" readonly/>

						  <input type="text" name="cashflow_esc2" id="cashflow_esc2" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:4px;margin-right:5px; border-color: #444;" value="<?php echo $cashflow_esc2; ?>" tabindex="49"/>
						  <input type="text" name="var_cashflow_esc2" id="var_cashflow_esc2" class="width-8" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:10px; border-color: #999; background-color: #eee" value="<?php echo $var_cashflow_esc2; ?>" readonly/>

						  <input type="text" name="cashflow_esc3" id="cashflow_esc3" class="width-10" onkeypress="return permite(event, 'num')" style="margin-left:4px;margin-right:5px; border-color: #444;" value="<?php echo $cashflow_esc3; ?>" tabindex="65"/>
						  <input type="text" name="var_cashflow_esc3" id="var_cashflow_esc3" class="width-8" onkeypress="return permite(event, 'num')" style="margin-left:0px;margin-right:0px; border-color: #999; background-color: #eee" value="<?php echo $var_cashflow_esc3; ?>" readonly/>
						</label>
			      </div>
			  </fieldset>
          	  <fieldset>
				  <span class="width-20">&nbsp;</span>
				  <span class="width-60" id="span_errors" style="text-align: left; color: red; display: none;"></span>
				  <input type="button" class="btn width-20" style="float:right; margin-right: 35px;" value="Finalizar i|finanzas" onclick="validacio_formulari('es');"/>
			  </fieldset>
          </form>



        </section>
	

    </div>
	  <div class="caselles"  id="casella_actiu_total" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden;">
		  Casilla 10000
	  </div>
	  <div class="caselles"  id="casella_actiu_no_corrent" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden;">
		  Casilla 11000
	  </div>
	  <div class="caselles"  id="casella_actiu_corrent" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden;">
		  Casilla 12000
	  </div>
	  <div class="caselles"  id="casella_patrimoni_net" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden;">
		  Casilla 20000
	  </div>
	  <div class="caselles"  id="casella_passiu_no_corr" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden;">
		  Casilla 31000
	  </div>
	  <div class="caselles"  id="casella_passiu_corr" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden;">
		  Casilla 32000
	  </div>
	  <div class="caselles"  id="casella_efectiu" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden;">
		  Casilla 12700
	  </div>
	  <div class="caselles"  id="casella_existencies" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden;">
		  Casilla 12200
	  </div>
	  <div class="caselles"  id="casella_deutors_com" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden;">
		  Casilla 12300
	  </div>
	  <div class="caselles"  id="casella_deuta_ord" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden;">
		  Casillas 31200 + 31300 <br/>+ 32300 + 32400
	  </div>
	  <div class="caselles"  id="casella_res_abans_imp" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden;">
		  Casilla 49300
	  </div>
	  <div class="caselles"  id="casella_desp_finan" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden;">
		  Casilla 41500
	  </div>
	  <div class="caselles"  id="casella_ebit" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden;">
		  Casillas 49300 + 41500
	  </div>
	  <div class="caselles"  id="casella_xifra_neg" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden;">
		  Casillas 40100 + 40500
	  </div>
	  <div class="caselles"  id="casella_xifra_neg_var" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden;">
		  Casillas 40100 + 40500
	  </div>
	  <div class="caselles"  id="casella_cashflow" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden;">
		  Casillas 49500 + 40800
	  </div>
	  <div class="caselles"  id="tooltip_variacio" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; border-color: #444;">
		  Variación respecto de <br/>la situación de partida.
	  </div>
	  <div class="caselles"  id="tooltip_unitat" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden;">
		  La opción seleccionada se debe aplicar<br/>a todos los campos de este formulario. 
	  </div>
</body>
<script src="js/controls_inputs.js?1"></script>
</html>