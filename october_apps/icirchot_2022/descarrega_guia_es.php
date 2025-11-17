<?php 
include_once('../../config_impulsa/config_recursos_test.php');
$id_joomla = $_GET['id_joomla'];

$query_downloads = mysqli_query($mysqli, "SELECT * FROM icirchot_download_guide WHERE id_joomla = " . $id_joomla);
$enllaç_pdf = 0;
if (mysqli_num_rows($query_downloads)>0)
    $enllaç_pdf = 1;
?>

<!DOCTYPE html>
<html>
   <head>
        <title>i|circhot</title>

        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <link rel="stylesheet" href="css/kube.css<?php echo '?'.mt_rand(); ?>" />
        <link rel="stylesheet" href="css/style.css<?php echo '?'.mt_rand(); ?>" />
        <link rel="stylesheet" type="text/css" href="//fonts.googleapis.com/css?family=Raleway" />
        
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/5.0.0/normalize.min.css">
        <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Raleway" />
        
        <link rel='stylesheet prefetch' href='//cdnjs.cloudflare.com/ajax/libs/font-awesome/4.6.3/css/font-awesome.min.css'>
        <script src="//ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
        <script src="//code.jquery.com/ui/1.11.0/jquery-ui.js"></script>
        <script type="text/javascript" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
        <script type="text/javascript" src="https://cdn.datatables.net/1.10.19/js/dataTables.bootstrap.min.js"></script>
        <link rel="stylesheet" href="//ajax.googleapis.com/ajax/libs/jqueryui/1.8.16/themes/base/jquery-ui.css">
        <link rel="stylesheet" href="css/custom.css?<?php echo '?'.mt_rand(); ?>" />
        <link rel="stylesheet" href="css/buttons.css?<?php echo '?'.mt_rand(); ?>" />
        <script type="text/javascript">
            function descarrega () {
                
                if (<?php echo $enllaç_pdf ?> == 0) {
                    //obrim popup
                    alert("holaaa");
                    $('#modal_form')[0].click();
                }else{
                    //obrim enllaç al pdf
                    parent.document.location.href='https://www.impulsabalears.org/pdf/general/transit_circular_es.pdf';
                }
            }

            function send_form() {
                var name = document.getElementById("name").value;
                var surnames = document.getElementById("surnames").value;
                var company = document.getElementById("company").value;
                var position = document.getElementById("position").value;
                var email = document.getElementById("email").value;
                var privacy = document.getElementById("privacy");
                var use = document.getElementById("use");

                var errors = 0;

                var emailRegex = /^[-\w.%+]{1,64}@(?:[A-Z0-9-]{1,63}\.){1,125}[A-Z]{2,63}$/i;

                if( name == null || name.length == 0 ) {
                    document.getElementById("name").focus();
                    document.getElementById("name").style.border = "1px solid #ff0000";
                    document.getElementById("span_errors").textContent  = "* El campo nombre es obligatorio";
                    errors++;
                    return false;
                }else {
                    document.getElementById("name").style.border = "1px solid #444";
                    document.getElementById("span_errors").textContent  = "";
                }
                if( surnames == null || surnames.length == 0 ) {
                    document.getElementById("surnames").focus();
                    document.getElementById("surnames").style.border = "1px solid #ff0000";
                    document.getElementById("span_errors").textContent  = "* El campo apellidos es obligatorio";
                    errors++;
                    return false;
                }else {
                    document.getElementById("surnames").style.border = "1px solid #444";
                    document.getElementById("span_errors").textContent  = "";
                }
                if( company == null || company.length == 0 ) {
                    document.getElementById("company").focus();
                    document.getElementById("company").style.border = "1px solid #ff0000";
                    document.getElementById("span_errors").textContent  = "* El campo empresa es obligatorio";
                    errors++;
                    return false;
                }else {
                    document.getElementById("company").style.border = "1px solid #444";
                    document.getElementById("span_errors").textContent  = "";
                }
                if( position == null || position.length == 0 ) {
                    document.getElementById("position").focus();
                    document.getElementById("position").style.border = "1px solid #ff0000";
                    document.getElementById("span_errors").textContent  = "* El campo cargo es obligatorio";
                    errors++;
                    return false;
                }else {
                    document.getElementById("position").style.border = "1px solid #444";
                    document.getElementById("span_errors").textContent  = "";
                }
                if( email == null || email.length == 0 ) {
                    document.getElementById("email").focus();
                    document.getElementById("email").style.border = "1px solid #ff0000";
                    document.getElementById("span_errors").textContent  = "* El campo email es obligatorio";
                    errors++;
                    return false;
                }else {
                    document.getElementById("email").style.border = "1px solid #444";
                    document.getElementById("span_errors").textContent  = "";
                }
                if (!privacy.checked) {
                    privacy.focus();
                    document.getElementById("span_errors").textContent  = "* Debe acceptar la política de privacidad";
                    errors++;
                    return false;
                }else if (!use.checked) {
                    use.focus();
                    document.getElementById("span_errors").textContent  = "* Debe acceptar las condiciones de uso";
                    errors++;
                    return false;
                }
                if (!(emailRegex.test(email))) {
                    document.getElementById("email").focus();
                    document.getElementById("email").style.border = "1px solid #ff0000";
                    document.getElementById("span_errors").textContent  = "* Indique un correo electrónico válido";
                    errors++;
                    return false;
                }else{
                    document.getElementById("email").style.border = "1px solid #444";
                }

                if (errors==0) {
                    $.ajax({
                        type: "POST",
                        url: "ajax_download_guide.php",
                        data: "name="+name+"&surnames="+surnames+"&company="+company+"&position="+position+"&email="+email+"&id_joomla=<?php echo $id_joomla; ?>",
                        success: function(result) {
                            alert(result);
                            //document.location="resultats3_2021.php?id_form="+result;
                            if (result=="ok"){
                                parent.document.location.href='https://www.impulsabalears.org/pdf/general/transit_circular_es.pdf';
                            }else{
                                alert("ha ocurrido un error, vuelve a intentarlo más tarde.")
                            }
                        }
                    });
                }
            }
        </script>
        <style type="text/css">
            input[type="text"] {
                border:1px solid #444;
                border-radius: 5px;
            }
            p{
                text-align:left;
            }
        </style>
    </head>
    <body style="padding:0 !important; width: 1100px;">
        <p>En IMPULSA BALEARS estamos convencidos de que el tránsito hacia un sistema turístico circular constituye una magnífica apuesta de desarrollo para nuestro archipiélago.</p>
        <p>Así las cosas, buena parte de nuestros esfuerzos se encaminan, actualmente, a acompañar a los actores de las islas en la sreformulaciones estratégicas que decidan emprender para abrirse al nuevo paradigma de producción y consumo que, hoy, denominamos ‘economía circular’.</p>
        <p>En este quehacer, consideramos que la planta hotelera, tanto por la transversalidad de las relaciones que establece con el resto del tejido regional, como por el <i>know-how</i> acumulado, puede ejercer de avanzadilla en este tránsito y erigirse en un ‘laboratorio de circularidad’ que inspire y traccione al resto de actores del sistema regional.</p>
        <p>De hecho, a lo largo de los dos últimos años hemos desarrollado un amplio bagaje de soluciones de inteligencia económica en materia de circularidad hotelera, las cuales se apoyan en la noción establecida y compartida por las 14 compañías que integran nuestro patronato.</p> 
        <p>Con Súmate al tránsito circular. Guía paracompañías hoteleras invitamos a todos los actores del sector a codiseñar una nueva visión-región que, desde la circularidad, abra nuevas e interesantes ventanas de progreso y bienestar, tanto individual como colectivamente.</p>
        <a onclick="descarrega()">Descargar PDF</a>

        <a href="#openModal_form" id="modal_form" style="display:none;">sense</a> 
        <div id="openModal_form" class="modalDialog2">
            <div style="width:405px">
                <center>
                    <p style="color:#ffffff; background:#444; padding:5px; margin-bottom:10px; text-align: center;">
                        Formulario de descarga
                    </p>
                </center>
                <div style="padding:10px; "><b>¡Gracias por tu interés en Súmate al tránsito circular. Guía para compañías hoteleras!</b> Por favor, completa los campos siguientes para proceder a su descarga. 
                    <table style="width:100%; border:none; margin-bottom:10px;">
                    <tr>
                        <td><input type="text" id="name" name="name" placeholder="Nombre*"/></td>
                        <td><input type="text" id="surnames" name="surnames" placeholder="Apellidos*"/></td>
                    </tr>
                    <tr>
                        <td><input type="text" id="company" name="company" placeholder="Empresa/Entidad*"/></td>
                        <td><input type="text" id="position" name="position" placeholder="Cargo*"/></td>
                    </tr>
                    <tr>
                        <td colspan="2"><input type="text" id="email" name="email" placeholder="Email*"/></td>
                    </tr>
                    <tr>
                        <td colspan="2"><span style="font-size:12px;">Los campos marcados con * son obligatorios</span></td>
                    </tr>
                </table>
                <input type="checkbox" id="privacy"> <span style="font-size:12px;">Acepto la <a style="font-size:12px;" href="http://impulsabalears.org/pdf/politica_seguretat/Pol%C3%ADtica%20de%20privacidad_es.pdf">política de privacidad</span></a><br/>
                <input type="checkbox" id="use"> <span style="font-size:12px;">Acepto las <a style="font-size:12px;" href="http://impulsabalears.org/pdf/politica_seguretat/Pol%C3%ADtica%20de%20privacidad_es.pdf">condiciones de uso</span> </a>
                <br/><br/><span style="color:#f00" id="span_errors"></span><br/><br/>
                </div>
                <p style="text-align: center;margin-bottom: 0.5em;"><input type="button" id="save_form" class="btn" style="width: 300px; float: none;" value="Enviar" onclick="send_form();"/></p>
            </div>
        </div> 
    </body>
</html>