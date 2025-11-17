<?php

include_once('../../../../config_impulsa/config_recursos.php');
$mysqli->query("SET NAMES utf8"); 


session_start();

if(!$_SESSION['email'])
{

    header("Location: ../login/login.php");//redirect to login page to secure the welcome page without login access.
}

$missatge="";

/*FUNCIÓ PER A LA GENERACIÓ DE LA TAULA */
function generate_table ($table_name, $csv_cell, $csv_title_cell){
    //$csv_cell = str_replace("'","\'", $csv_cell);
    $table_col = explode("\n",$csv_cell);
       //dividim array per files
       $table_temp = '<table align="center" border="0" cellpadding="0" cellspacing="0" style="font-size:12px;">
                    <tr> <td colspan="'.(count(explode(";",$table_col[0]))-2).'" style="text-align:center; background-color:#ffa101; color:#ffffff; font-size: 14px;">'. str_replace("'","\'",$csv_title_cell).'</td></tr>';
       $num_row=0;
       foreach ($table_col as $row){
           $table_temp.="<tr>";
           $table_row= explode(";",$row);
           $num_col = 0;
           foreach ($table_row as $cell){
                $column_color="";
                $row_color = "2";
               if ($num_row==0)  #és la capçalera
                    $estil = 'style="background-color:#444; color:#ffffff; '.($num_col==2 ? " text-align: left" : " text-align: center").'"';
                
                if ($num_col>1){
                    $table_temp.="<td ".$estil.">".utf8_decode(str_replace('"','',str_replace("'","\'",str_replace("$$$",";",$cell))))."</td>";
                    $estil = 'style="color:'.($table_row[1]=='#ffa101' ? '#ffa101' : '#444'). ($num_col==2 ? " ;text-align: left" : " ;text-align: center") .'; padding-right:10px;"';
                }elseif ($num_col==0 && $num_row>0)
                    $estil = 'style="background-color:'. $cell .';';
                elseif ($num_col==1 && $num_row>0)
                    $estil.= 'color:'.$cell.'; text-align: center;"';
               
                $num_col++;
           }
           $table_temp.="</tr>";
           $num_row++;
       }
       $table_temp.='</table>';
       return $table_temp;
}

if (isset($_POST['submit'])) {
    $filename = $_FILES['sel_file']['tmp_name'];
    $file = fopen($filename, "r");
    $rownumber = 0;
    while (($datos = fgetcsv($file, 100000000, ";", '"')) !== FALSE) {
        //$datos = array_map("utf8_encode", $datos);
        if ($rownumber>0) {
        $id = $datos[0];
        $modificat_per = $datos[1];
        $article_title = str_replace("'", "‘", $datos[2]);
        $idioma = $datos[3];
        $equivalencia_idioma = $datos[4];
        $category_id = $datos[5];
        $grup = $datos[6];
        $ordre_element = $datos[7];
        $situacio = $datos[8];
        $evolucio = $datos[9];
        $posicio = $datos[10];
        $periode_referencia = $datos[11];
        $article_date = $datos[12];
        $proxima_actualitzacio = $datos[13];
        $descripcio_actualitzacio = str_replace("'", "‘", $datos[14]);
        $afegir_alerta = $datos[15];
        $article_summary = str_replace("'", "‘", $datos[16]);
        $peu = $datos[17];
        $activat = $datos[18];
        $data_modificacio_dades = $datos[19];
        $cercle_valor = $datos[20];
        $cercle_color = $datos[21];
        $cercle_titol = str_replace("'", "‘", $datos[22]);
        $cercle_periode = $datos[23];
        $cercle_ajuda = str_replace("'", "‘", $datos[24]);
        
        $cercle_files = $datos[25];
        $cercle_columnes =$datos[26];
        $cercle_x = $datos[27];
        $cercle_y = $datos[28];

        $cercle_valor_1 = $datos[29];
        $cercle_color_1 = $datos[30];
        $cercle_titol_1 = str_replace("'", "‘", $datos[31]);
        $cercle_periode_1 = $datos[32];
        $cercle_ajuda_1 = str_replace("'", "‘", $datos[33]);
        
        $cercle_files_1 = $datos[34];
        $cercle_columnes_1 =$datos[35];
        $cercle_x_1 = $datos[36];
        $cercle_y_1 = $datos[37];

        $cercle_valor_2 = $datos[38];
        $cercle_color_2 = $datos[39];
        $cercle_titol_2 = str_replace("'", "‘", $datos[40]);
        $cercle_periode_2 = $datos[41];
        $cercle_ajuda_2 = str_replace("'", "‘", $datos[42]);
        
        $cercle_files_2 = $datos[43];
        $cercle_columnes_2 =$datos[44];
        $cercle_x_2 = $datos[45];
        $cercle_y_2 = $datos[46];

        $tecla_titol = str_replace("'", "‘", $datos[47]);
        $tecla_component_esquerre = $datos[48];
        $tecla_valor_esquerre = str_replace("$$$", ";", $datos[49]);
        $tecla_unitat_esquerre = $datos[50];
        $tecla_color_esquerre = $datos[51];
        $tecla_component_dret = $datos[52];
        $tecla_valor_dret = str_replace("$$$", ";" , $datos[53]);
        $tecla_unitat_dret = $datos[54];
        $tecla_color_dret = $datos[55];
        $tecla_periode = $datos[56];
        $tecla_files = $datos[57];
        $tecla_columnes = $datos[58];
        $tecla_x = $datos[59];
        $tecla_y = $datos[60];

        $tecla_1_titol = str_replace("'", "‘", $datos[61]);
        $tecla_1_component_esquerre = $datos[62];
        $tecla_1_valor_esquerre = str_replace("$$$", ";", $datos[63]);
        $tecla_1_unitat_esquerre = $datos[64];
        $tecla_1_color_esquerre = $datos[65];
        $tecla_1_component_dret = $datos[66];
        $tecla_1_valor_dret = str_replace("$$$", ";", $datos[67]);
        $tecla_1_unitat_dret = $datos[68];
        $tecla_1_color_dret = $datos[69];
        $tecla_1_periode = $datos[70];
        $tecla_1_files = $datos[71];
        $tecla_1_columnes = $datos[72];
        $tecla_1_x = $datos[73];
        $tecla_1_y = $datos[74];

        $tecla_2_titol = str_replace("'", "‘", $datos[75]);
        $tecla_2_component_esquerre = $datos[76];
        $tecla_2_valor_esquerre = str_replace("$$$", ";", $datos[77]);
        $tecla_2_unitat_esquerre = $datos[78];
        $tecla_2_color_esquerre = $datos[79];
        $tecla_2_component_dret = $datos[80];
        $tecla_2_valor_dret = str_replace("$$$", ";", $datos[81]);
        $tecla_2_unitat_dret = $datos[82];
        $tecla_2_color_dret = $datos[83];
        $tecla_2_periode = $datos[84];
        $tecla_2_files = $datos[85];
        $tecla_2_columnes = $datos[86];
        $tecla_2_x = $datos[87];
        $tecla_2_y = $datos[88];
    
        $text_horitzontal_tipus = $datos[89];
        #Per determinar si es tracta d'una taula o d'un text de cara a procedir el tractament dels camps següents
        //$text_horitzontal_titol = $datos[90];
        #només en cas que siguin taules
        if ($text_horitzontal_tipus === "text") {
            $text_horitzontal = '<p><img alt="" src="http://www.impulsabalears.org/images/imatges/dobles_comes.png" style="height:40px; width:52px" />' . str_replace("'", "‘", $datos[91]) .'</p>';
        }else{
            $text_horitzontal = ($datos[90]!="" ? generate_table("text_horitzontal", $datos[91], str_replace("'", "‘", $datos[90])) : "");
        
        }
        //$text_horitzontal = $datos[90];
        #camp a tractar --> Si és text afegir cometes, si és taula donar estil
        $text_horitzontal_taula_1 = ($datos[92] != "" ? generate_table("text_horitzontal_taula_1", $datos[93], str_replace("'", "‘", $datos[92])) : "");
        $text_horitzontal_taula_2 = ($datos[94] != "" ? generate_table("text_horitzontal_taula_2", $datos[95], str_replace("'", "‘", $datos[94])) : "");
        
        $text_horitzontal_taula_3 = ($datos[96] != "" ? generate_table("text_horitzontal_taula_3", $datos[97], str_replace("'", "‘", $datos[96])) : "");
        
        $text_horitzontal_ajuda = str_replace("'", "‘", $datos[98]);
        $text_horitzontal_files = $datos[99];
        $text_horitzontal_columnes = $datos[100];
        $text_horitzontal_x = $datos[101];
        $text_horitzontal_y = $datos[102];

        $taula_1 = ($datos[103] != "" ? generate_table("taula_1", $datos[104], $datos[103]) : "");

        $taula_1_taula_1 = ($datos[105] != "" ? generate_table("taula_1_taula_1", $datos[106], $datos[105]) : "");
        $taula_1_taula_2 = ($datos[107] != "" ? generate_table("taula_1_taula_2", $datos[108], $datos[107]) : "");
        $taula_1_taula_3 = ($datos[109] != "" ? generate_table("taula_1_taula_3", $datos[110], $datos[109]) : "");
        $taula_1_ajuda = str_replace("'", "‘", $datos[111]);
        $taula_1_files = $datos[112];
        $taula_1_columnes = $datos[113];
        $taula_1_x = $datos[114];
        $taula_1_y = $datos[115];

        $taula_2 = ($datos[116] != "" ? generate_table("taula_2",$datos[117], $datos[116]) : "");
        
        $taula_2_taula_1 = ($datos[118] != "" ? generate_table("taula_2_taula_1", $datos[119], $datos[118]) : "");
        $taula_2_taula_2 = ($datos[120] != "" ? generate_table("taula_2_taula_2", $datos[121], $datos[120]) : "");
        $taula_2_taula_3 = ($datos[122] != "" ? generate_table("taula_2_taula_3", $datos[123], $datos[122]) : "");
        $taula_2_ajuda = str_replace("'", "‘", $datos[124]);
        $taula_2_files = $datos[125];
        $taula_2_columnes = $datos[126];
        $taula_2_x = $datos[127];
        $taula_2_y = $datos[128];


        $accelerador_titol = str_replace("'", "‘", $datos[129]);
        $accelerador_valors = $datos[130];
        $accelerador_periodes = $datos[131];
        $accelerador_ajuda = str_replace("'", "‘", $datos[132]);
        $accelerador_files = $datos[133];
        $accelerador_columnes = $datos[134];
        $accelerador_x = $datos[135];
        $accelerador_y = $datos[136];
        $accelerador_selector_titol = str_replace("'", "‘", $datos[137]);
        
        $accelerador_selector_noms = str_replace("'", "‘", str_replace("$$$",";",$datos[138]));
        $accelerador_selector_valors = $datos[139];
        $accelerador_titol_2 = str_replace("'", "‘", $datos[140]);
        $accelerador_valors_2 = $datos[141];
        $accelerador_periodes_2 = $datos[142];
        $accelerador_ajuda_2 = str_replace("'", "‘", $datos[143]);
        $accelerador_files_2 = $datos[144];
        $accelerador_columnes_2 = $datos[145];
        $accelerador_x_2 = $datos[146];
        $accelerador_y_2 = $datos[147];
        $accelerador_selector_titol_2 = str_replace("'", "‘", $datos[148]);
        
        $accelerador_selector_noms_2 = str_replace("'", "‘", str_replace("$$$",";",$datos[149]));
        $accelerador_selector_valors_2 = $datos[150];
        $accelerador_titol_3 = str_replace("'", "‘", $datos[151]);
        $accelerador_valors_3 = $datos[152];
        $accelerador_periodes_3 = $datos[153];
        $accelerador_ajuda_3 = str_replace("'", "‘", $datos[154]);
        $accelerador_files_3 = $datos[155];
        $accelerador_columnes_3 = $datos[156];
        $accelerador_x_3 = $datos[157];
        $accelerador_y_3 = $datos[158];
        $accelerador_selector_titol_3 = str_replace("'", "‘", $datos[159]);
        
        $accelerador_selector_noms_3 = str_replace("'", "‘", str_replace("$$$",";",$datos[160]));
        $accelerador_selector_valors_3 = $datos[161];

        $grafic_linia_titol = str_replace("'", "‘", $datos[162]);
        $grafic_linia_any_inici = $datos[163];
        $tipus_de_valor = $datos[164];
        $grafic_linia_valor_max = $datos[165];
        $grafic_linia_valor_min = $datos[166];
        $grafic_linia_escala = $datos[167];
        $grafic_linia_visualitzacio_mesos = $datos[168];
        $grafic_linia_visualitzacio_trimestres = $datos[169];
        $grafic_linia_visualitzacio_anys = $datos[170];
        $grafic_linia_llegenda = str_replace("'", "‘", $datos[171]);
        $grafic_linia_ajuda = str_replace("'", "‘", $datos[172]);
        $grafic_linia_nom_linia_1 = $datos[173];
        $grafic_linia_mesos_linia_1 = $datos[174];
        $grafic_linia_valors_mesos_linia_1 = $datos[175];
        $grafic_linia_trimestres_linia_1 = $datos[176];
        $grafic_linia_valors_trimestres_linia_1 = $datos[177];
        $grafic_linia_anys_linia_1 = $datos[178];
        $grafic_linia_valors_anys_linia_1 = $datos[179];
        $selector_1_titol = str_replace("'", "‘", $datos[180]);
        $selector_1_linia_noms = str_replace("$$$",";",$datos[181]);
        $selector_1_linia_valors_mesos = $datos[182];
        $selector_1_linia_valors_trimestres = $datos[183];
        $selector_1_linia_valors_anys = $datos[184];
        $selector_2_titol = str_replace("'", "‘", $datos[185]);
        $selector_2_linia_noms = str_replace("$$$",";",$datos[186]);
        $selector_2_linia_valors_mesos = $datos[187];
        $selector_2_linia_valors_trimestres = $datos[188];
        $selector_2_linia_valors_anys = $datos[189];
        $selector_3_titol = str_replace("'", "‘", $datos[190]);
        $selector_3_linia_noms = str_replace("$$$",";",$datos[191]);
        $selector_3_linia_valors_mesos = $datos[192];
        $selector_3_linia_valors_trimestres = $datos[193];
        $selector_3_linia_valors_anys = $datos[194];
        $grafic_linia_files = $datos[195];
        $grafic_linia_columnes = $datos[196];
        $grafic_linia_posicio_x = $datos[197];
        $grafic_linia_posicio_y = $datos[198];

        $grafic_linia_2_titol = str_replace("'", "‘", $datos[199]);
        $grafic_linia_2_any_inici = $datos[200];
        $grafic_linia_2_tipus_de_valor = $datos[201];
        $grafic_linia_2_valor_max = $datos[202];
        $grafic_linia_2_valor_min = $datos[203];
        $grafic_linia_2_escala = $datos[204];
        $grafic_linia_2_visualitzacio_mesos = $datos[205];
        $grafic_linia_2_visualitzacio_trimestres = $datos[206];
        $grafic_linia_2_visualitzacio_anys = $datos[207];
        $grafic_linia_2_llegenda = str_replace("'","‘",$datos[208]);
        $grafic_linia_2_ajuda = str_replace("'", "‘", $datos[209]);
        $grafic_linia_2_nom_linia_1 = $datos[210];
        $grafic_linia_2_mesos_linia_1 = $datos[211];
        $grafic_linia_2_valors_mesos_linia_1 = $datos[212];
        $grafic_linia_2_trimestres_linia_1 = $datos[213];
        $grafic_linia_2_valors_trimestres_linia_1 = $datos[214];
        $grafic_linia_2_anys_linia_1 = $datos[215];
        $grafic_linia_2_valors_anys_linia_1 = $datos[216];
        $grafic_linia_2_selector_1_titol = str_replace("'", "‘", $datos[217]);
        $grafic_linia_2_selector_1_linia_noms = str_replace("$$$",";",$datos[218]);
        $grafic_linia_2_selector_1_linia_valors_mesos = $datos[219];
        
        $grafic_linia_2_selector_1_linia_valors_trimestres = $datos[220];
        $grafic_linia_2_selector_1_linia_valors_anys = $datos[221];
        $grafic_linia_2_selector_2_titol = str_replace("'", "‘", $datos[222]);
        $grafic_linia_2_selector_2_linia_noms = str_replace("$$$",";",$datos[223]);
        $grafic_linia_2_selector_2_linia_valors_mesos = $datos[224];
        
        $grafic_linia_2_selector_2_linia_valors_trimestres = $datos[225];
        $grafic_linia_2_selector_2_linia_valors_anys = $datos[226];
        $grafic_linia_2_selector_3_titol = str_replace("'", "‘", $datos[227]);
        $grafic_linia_2_selector_3_linia_noms = str_replace("$$$",";",$datos[228]);
        $grafic_linia_2_selector_3_linia_valors_mesos = $datos[229];
        
        $grafic_linia_2_selector_3_linia_valors_trimestres = $datos[230];
        $grafic_linia_2_selector_3_linia_valors_anys = $datos[231];
        $grafic_linia_2_files = $datos[232];
        $grafic_linia_2_columnes = $datos[233];
        $grafic_linia_2_posicio_x = $datos[234];
        $grafic_linia_2_posicio_y = $datos[235];

        $grafic_formatge_titol = str_replace("'", "‘", $datos[236]);
        $grafic_formatge_periode_inici = $datos[237];
        $grafic_formatge_periodes = $datos[238];
        $grafic_formatge_nom_valors = $datos[239];
        $grafic_formatge_valors_serie_1 = $datos[240];
        $grafic_formatge_valors_serie_2 = $datos[241];
        $grafic_formatge_valors_serie_3 = $datos[242];
        $grafic_formatge_valors_serie_4 = $datos[243];
        $grafic_formatge_valors_serie_5 = $datos[244];
        $grafic_formatge_valors_serie_6 = $datos[245];
        $grafic_formatge_valors_serie_7 = $datos[246];
        $grafic_formatge_valors_serie_8 = $datos[247];
        $grafic_formatge_valors_serie_9 = $datos[248];
        $grafic_formatge_valors_serie_10 = $datos[249];
        $grafic_formatge_nom_subvalors = $datos[250];
        $grafic_formatge_relacio_subvalors = $datos[251];
        $grafic_formatge_subvalors_serie_1 = $datos[252];
        $grafic_formatge_subvalors_serie_2 = $datos[253];
        $grafic_formatge_subvalors_serie_3 = $datos[254];
        $grafic_formatge_subvalors_serie_4 = $datos[255];
        $grafic_formatge_subvalors_serie_5 = $datos[256];
        $grafic_formatge_subvalors_serie_6 = $datos[257];
        $grafic_formatge_subvalors_serie_7 = $datos[258];
        $grafic_formatge_subvalors_serie_8 = $datos[259];
        $grafic_formatge_subvalors_serie_9 = $datos[260];
        $grafic_formatge_subvalors_serie_10 = $datos[261];
        $grafic_formatge_ajuda = str_replace("'", "‘", $datos[262]);
        $grafic_formatge_files = $datos[263];
        $grafic_formatge_columnes = $datos[264];
        $grafic_formatge_posicio_x = $datos[265];
        $grafic_formatge_posicio_y = $datos[266];

        $grafic_formatge_2_titol = str_replace("'", "‘", $datos[267]);
        $grafic_formatge_2_periode_inici = $datos[268];
        $grafic_formatge_2_periodes = $datos[269];
        $grafic_formatge_2_nom_valors = $datos[270];
        $grafic_formatge_2_valors_serie_1 = $datos[271];
        $grafic_formatge_2_valors_serie_2 = $datos[272];
        $grafic_formatge_2_valors_serie_3 = $datos[273];
        $grafic_formatge_2_valors_serie_4 = $datos[274];
        $grafic_formatge_2_valors_serie_5 = $datos[275];
        $grafic_formatge_2_valors_serie_6 = $datos[276];
        $grafic_formatge_2_valors_serie_7 = $datos[277];
        $grafic_formatge_2_valors_serie_8 = $datos[278];
        $grafic_formatge_2_valors_serie_9 = $datos[279];
        $grafic_formatge_2_valors_serie_10 = $datos[280]; 
        $grafic_formatge_2_nom_subvalors = $datos[281];
        $grafic_formatge_2_relacio_subvalors = $datos[282];
        $grafic_formatge_2_subvalors_serie_1 = $datos[283];
        $grafic_formatge_2_subvalors_serie_2 = $datos[284];
        $grafic_formatge_2_subvalors_serie_3 = $datos[285];
        $grafic_formatge_2_subvalors_serie_4 = $datos[286];
        $grafic_formatge_2_subvalors_serie_5 = $datos[287];
        $grafic_formatge_2_subvalors_serie_6 = $datos[288];
        $grafic_formatge_2_subvalors_serie_7 = $datos[289];
        $grafic_formatge_2_subvalors_serie_8 = $datos[290];
        $grafic_formatge_2_subvalors_serie_9 = $datos[291];
        $grafic_formatge_2_subvalors_serie_10 = $datos[292];
        $grafic_formatge_2_ajuda = str_replace("'", "‘", $datos[293]);
        $grafic_formatge_2_files = $datos[294];
        $grafic_formatge_2_columnes = $datos[295];
        $grafic_formatge_2_posicio_x = $datos[296];
        $grafic_formatge_2_posicio_y = $datos[297];

        $grafic_donut_titol = str_replace("'", "‘", $datos[298]);
        $grafic_donut_tipus = $datos[299];
        $grafic_donut_tipus_valor = $datos[300];
        $grafic_donut_nombre_decimals = $datos[301];
        $grafic_donut_colors = $datos[302];
        $grafic_donut_doble = $datos[303];
        $grafic_donut_titol_primari = str_replace("'", "‘", $datos[304]);
        $grafic_donut_noms = $datos[305];
        $grafic_donut_valors = $datos[306];
        $grafic_donut_titol_secundari = str_replace("'", "‘", $datos[307]);
        $grafic_donut_noms_secundari = $datos[308];
        $grafic_donut_valors_secundari = $datos[309];
        $grafic_donut_periode_inici = $datos[310];
        $grafic_donut_periodes = $datos[311];
        $grafic_donut_valors_serie_1 = $datos[312];
        $grafic_donut_valors_serie_2 = $datos[313];
        $grafic_donut_valors_serie_3 = $datos[314];
        $grafic_donut_valors_serie_4 = $datos[315];
        $grafic_donut_valors_serie_5 = $datos[316];
        $grafic_donut_valors_serie_6 = $datos[317];
        $grafic_donut_valors_serie_7 = $datos[318];
        $grafic_donut_valors_serie_8 = $datos[319];
        $grafic_donut_valors_serie_9 = $datos[320];
        $grafic_donut_valors_serie_10 = $datos[321];
        $grafic_donut_etiqueta_totals = $datos[322];
        $grafic_donut_totals = $datos[323];
        $grafic_donut_selector_1_titol = str_replace("'", "‘", $datos[324]);
        $grafic_donut_selector_1_anidat = $datos[325];
        $grafic_donut_selector_1_comparador = $datos[326];
        $grafic_donut_selector_1_noms_opcio = str_replace("'", "‘", utf8_decode(str_replace("$$$",";",$datos[327])));
        $grafic_donut_selector_1_categories_noves = str_replace("'", "‘",$datos[328]);
        $grafic_donut_selector_1_valors = $datos[329];
        $grafic_donut_selector_1_totals = $datos[330];
        $grafic_donut_selector_2_titol = str_replace("'", "‘", $datos[331]);
        $grafic_donut_selector_2_noms_opcio = str_replace("'", "‘",utf8_decode(str_replace("$$$",";",$datos[332])));
        $grafic_donut_selector_2_categories_noves = $datos[333];
        $grafic_donut_selector_2_valors = $datos[334];
        $grafic_donut_selector_2_totals = $datos[335];
        $grafic_donut_ajuda = str_replace("'", "‘", $datos[336]);
        $grafic_donut_files = $datos[337];
        $grafic_donut_columnes = $datos[338];
        $grafic_donut_posicio_x = $datos[339];
        $grafic_donut_posicio_y = $datos[340];
        $grafic_combinat_titol = str_replace("'", "‘", $datos[341]);
        $grafic_combinat_camp_temporal = $datos[342];
        $grafic_combinat_any_inici = $datos[343];
        $grafic_combinat_tipus_de_valor = $datos[344];
        $grafic_combinat_valor_max = $datos[345];
        $grafic_combinat_valor_min = $datos[346];
        $grafic_combinat_escala = $datos[347];
        $grafic_combinat_eix_x = $datos[348];
        $grafic_combinat_etiqueta_integrada = $datos[349];
        $grafic_combinat_tipus = $datos[350];
        $grafic_combinat_nom_valors_linia = $datos[351];
        $grafic_combinat_tipus_trimestres = $datos[352];
        $grafic_combinat_nom_valors_linia_trimestres = $datos[353];
        $grafic_combinat_tipus_anys = $datos[354];
        $grafic_combinat_nom_valors_linia_anys = $datos[355];
        $grafic_combinat_llegenda = str_replace("'", "‘", $datos[356]);
        $grafic_combinat_colors = $datos[357];
        $grafic_combinat_titol_eix_x = str_replace("'", "‘", $datos[358]);
        $grafic_combinat_titol_eix_y = str_replace("'", "‘", $datos[359]);
        $grafic_combinat_nom_categories = $datos[360];
        $grafic_combinat_nom_categories_trimestres = $datos[361];
        $grafic_combinat_nom_categories_anys = $datos[362];
        $grafic_combinat_nom_series = $datos[363];
        $grafic_combinat_serie_1 = $datos[364];
        $grafic_combinat_serie_1_trimestres = $datos[365];
        $grafic_combinat_serie_1_anys = $datos[366];
        $grafic_combinat_serie_1_anys_addicional = $datos[367];
        $grafic_combinat_serie_1_tipus_de_valor = $datos[368];
        $grafic_combinat_serie_2 = $datos[369];
        $grafic_combinat_serie_2_trimestres = $datos[370];
        $grafic_combinat_serie_2_anys = $datos[371];
        $grafic_combinat_serie_2_anys_addicional = $datos[372];
        $grafic_combinat_serie_2_tipus_de_valor = $datos[373];
        $grafic_combinat_serie_3 = $datos[374];
        $grafic_combinat_serie_3_trimestres = $datos[375];
        $grafic_combinat_serie_3_anys = $datos[376];
        $grafic_combinat_serie_3_anys_addicional = $datos[377];
        $grafic_combinat_serie_3_tipus_de_valor = $datos[378];
        $grafic_combinat_serie_4 = $datos[379];
        $grafic_combinat_serie_4_trimestres = $datos[380];
        $grafic_combinat_serie_4_anys = $datos[381];
        $grafic_combinat_serie_4_anys_addicional = $datos[382];
        $grafic_combinat_serie_4_tipus_de_valor = $datos[383];
        $grafic_combinat_serie_5 = $datos[384];
        $grafic_combinat_serie_5_trimestres = $datos[385];
        $grafic_combinat_serie_5_anys = $datos[386];
        $grafic_combinat_serie_5_anys_addicional = $datos[387];
        $grafic_combinat_serie_5_tipus_de_valor = $datos[388];
        $grafic_combinat_ajuda = str_replace("'", "‘", $datos[389]);
        $grafic_combinat_selector_1_titol = str_replace("'", "‘", $datos[390]);
        $grafic_combinat_selector_1_anidat = $datos[391];
        $grafic_combinat_selector_1_noms_series = str_replace("'","\'",str_replace("$$$",";",$datos[392]));
        $grafic_combinat_selector_1_noms_series_1 = str_replace("'","\'",str_replace("$$$",";",$datos[393]));
        $grafic_combinat_selector_1_valors_mesos = $datos[394];
        $grafic_combinat_selector_1_valors_trimestres = $datos[395];
        $grafic_combinat_selector_1_valors_anys = $datos[396];
        $grafic_combinat_selector_1_valors_anys_addicional = $datos[397];
        $grafic_combinat_selector_2_titol = str_replace("'", "‘", $datos[398]);
        $grafic_combinat_selector_2_noms_series = $datos[399];
        $grafic_combinat_selector_2_series_noves = $datos[400];
        $grafic_combinat_selector_2_noms_series_2 = $datos[401];
        $grafic_combinat_selector_2_valors_mesos = $datos[402];
        $grafic_combinat_selector_2_valors_trimestres = $datos[403];
        $grafic_combinat_selector_2_valors_anys = $datos[404];
        $grafic_combinat_selector_2_valors_anys_addicional = $datos[405];
        $grafic_combinat_selector_3_titol = str_replace("'", "‘", $datos[408]);
        $grafic_combinat_selector_3_noms_series = $datos[407];
        $grafic_combinat_selector_3_series_noves = $datos[408];
        $grafic_combinat_selector_3_noms_series_3 = $datos[409];
        $grafic_combinat_selector_3_valors_mesos = $datos[410];
        $grafic_combinat_selector_3_valors_trimestres = $datos[411];
        $grafic_combinat_selector_3_valors_anys = $datos[412];
        $grafic_combinat_selector_3_valors_anys_addicional = $datos[413];
        $grafic_combinat_files = $datos[414];
        $grafic_combinat_columnes = $datos[415];
        $grafic_combinat_posicio_x = $datos[416];
        $grafic_combinat_posicio_y = $datos[417];
        
        $grafic_combinat_2_titol = str_replace("'", "‘", $datos[418]);
        $grafic_combinat_2_camp_temporal = $datos[419];
        $grafic_combinat_2_any_inici = $datos[420];
        $grafic_combinat_2_tipus_de_valor = $datos[421];
        $grafic_combinat_2_valor_max = $datos[422];
        $grafic_combinat_2_valor_min = $datos[423];
        $grafic_combinat_2_valor_escala = $datos[424];
        $grafic_combinat_2_eix_x = $datos[425];
        $grafic_combinat_2_etiqueta_integrada = $datos[426];
        $grafic_combinat_2_tipus = $datos[427];
        $grafic_combinat_2_nom_valors_linia = $datos[428];
        $grafic_combinat_2_tipus_trimestres = $datos[429];
        $grafic_combinat_2_nom_valors_linia_trimestres = $datos[430];
        $grafic_combinat_2_tipus_anys = $datos[431];
        $grafic_combinat_2_nom_valors_linia_anys = $datos[432];
        $grafic_combinat_2_llegenda = str_replace("'", "‘", $datos[433]);
        $grafic_combinat_2_colors = $datos[434];
        $grafic_combinat_2_titol_eix_x = str_replace("'", "‘", $datos[435]);
        $grafic_combinat_2_titol_eix_y = str_replace("'", "‘", $datos[436]);
        $grafic_combinat_2_nom_categories = $datos[437];
        $grafic_combinat_2_nom_categories_trimestres = $datos[438];
        $grafic_combinat_2_nom_categories_anys = $datos[439];
        $grafic_combinat_2_nom_series = $datos[440];
        $grafic_combinat_2_serie_1 = $datos[441];
        $grafic_combinat_2_serie_1_trimestres = $datos[442];
        $grafic_combinat_2_serie_1_anys = $datos[443];
        $grafic_combinat_2_serie_1_anys_addicional = $datos[444];
        $grafic_combinat_2_serie_1_tipus_de_valor = $datos[445];
        $grafic_combinat_2_serie_2 = $datos[446];
        $grafic_combinat_2_serie_2_trimestres = $datos[447];
        $grafic_combinat_2_serie_2_anys = $datos[448];
        $grafic_combinat_2_serie_2_anys_addicional = $datos[449];
        $grafic_combinat_2_serie_2_tipus_de_valor = $datos[450];
        $grafic_combinat_2_serie_3 = $datos[451];
        $grafic_combinat_2_serie_3_trimestres = $datos[452];
        $grafic_combinat_2_serie_3_anys = $datos[453];
        $grafic_combinat_2_serie_3_anys_addicional = $datos[454];
        $grafic_combinat_2_serie_3_tipus_de_valor = $datos[455];
        $grafic_combinat_2_serie_4 = $datos[456];
        $grafic_combinat_2_serie_4_trimestres = $datos[457];
        $grafic_combinat_2_serie_4_anys = $datos[458];
        $grafic_combinat_2_serie_4_anys_addicional = $datos[459];
        $grafic_combinat_2_serie_4_tipus_de_valor = $datos[460];
        $grafic_combinat_2_serie_5 = $datos[461];
        $grafic_combinat_2_serie_5_trimestres = $datos[462];
        $grafic_combinat_2_serie_5_anys = $datos[463];
        $grafic_combinat_2_serie_5_anys_addicional = $datos[464];
        $grafic_combinat_2_serie_5_tipus_de_valor = $datos[465];
        $grafic_combinat_2_ajuda = str_replace("'", "‘", $datos[466]);
        $grafic_combinat_2_selector_1_titol = $datos[467];
        $grafic_combinat_2_selector_1_anidat = $datos[468];
        $grafic_combinat_2_selector_1_noms_series = str_replace("'","\'",str_replace("$$$",";",$datos[469]));
        $grafic_combinat_2_selector_1_noms_series_1 = str_replace("'","\'",str_replace("$$$",";",$datos[470]));
        $grafic_combinat_2_selector_1_valors_mesos = $datos[471];
        $grafic_combinat_2_selector_1_valors_trimestres = $datos[472];
        $grafic_combinat_2_selector_1_valors_anys = $datos[473];
        $grafic_combinat_2_selector_1_valors_anys_addicional = $datos[474];
        $grafic_combinat_2_selector_2_titol = str_replace("'", "‘", $datos[475]);
        $grafic_combinat_2_selector_2_noms_series = $datos[476];
        $grafic_combinat_2_selector_2_series_noves = $datos[477];
        $grafic_combinat_2_selector_2_noms_series_2 = $datos[478];
        $grafic_combinat_2_selector_2_valors_mesos = $datos[479];
        $grafic_combinat_2_selector_2_valors_trimestres = $datos[480];
        $grafic_combinat_2_selector_2_valors_anys = $datos[481];
        $grafic_combinat_2_selector_2_valors_anys_addicional = $datos[482];
        $grafic_combinat_2_selector_3_titol = str_replace("'", "‘", $datos[483]);
        $grafic_combinat_2_selector_3_noms_series = str_replace("'","\'",str_replace("$$$",";",$datos[484]));
        $grafic_combinat_2_selector_3_series_noves = str_replace("'","\'",str_replace("$$$",";",$datos[485]));
        $grafic_combinat_2_selector_3_noms_series_3 = str_replace("'","\'",str_replace("$$$",";",$datos[486]));
        $grafic_combinat_2_selector_3_valors_mesos = $datos[487];
        $grafic_combinat_2_selector_3_valors_trimestres = $datos[488];
        $grafic_combinat_2_selector_3_valors_anys = $datos[489];
        $grafic_combinat_2_selector_3_valors_anys_addicional = $datos[490];
        $grafic_combinat_2_files = $datos[491];
        $grafic_combinat_2_columnes = $datos[492];
        $grafic_combinat_2_posicio_x = $datos[493];
        $grafic_combinat_2_posicio_y = $datos[494];
        
        $grafic_combinat_3_titol = $datos[495];
        $grafic_combinat_3_camp_temporal = $datos[496];
        $grafic_combinat_3_any_inici = $datos[597];
        $grafic_combinat_3_tipus_de_valor = $datos[598];
        $grafic_combinat_3_valor_max = $datos[599];
        $grafic_combinat_3_valor_min = $datos[500];
        $grafic_combinat_3_valor_escala = $datos[501];
        $grafic_combinat_3_eix_x = $datos[502];
        $grafic_combinat_3_etiqueta_integrada = $datos[503];
        $grafic_combinat_3_tipus = $datos[504];
        $grafic_combinat_3_nom_valors_linia = $datos[505];
        $grafic_combinat_3_tipus_trimestres = $datos[506];
        $grafic_combinat_3_nom_valors_linia_trimestres = $datos[507];
        $grafic_combinat_3_tipus_anys = $datos[508];
        $grafic_combinat_3_nom_valors_linia_anys = $datos[509];
        $grafic_combinat_3_llegenda = str_replace("'", "‘", $datos[510]);
        $grafic_combinat_3_colors = $datos[511];
        $grafic_combinat_3_titol_eix_x = str_replace("'", "‘", $datos[512]);
        $grafic_combinat_3_titol_eix_y = str_replace("'", "‘", $datos[513]);
        $grafic_combinat_3_nom_categories = str_replace("'", "‘", $datos[514]);
        $grafic_combinat_3_nom_categories_trimestres = str_replace("'", "‘", $datos[515]);
        $grafic_combinat_3_nom_categories_anys = str_replace("'", "‘", $datos[516]);
        $grafic_combinat_3_nom_series = str_replace("'", "‘", $datos[517]);
        $grafic_combinat_3_serie_1 = $datos[518];
        $grafic_combinat_3_serie_1_trimestres = $datos[519];
        $grafic_combinat_3_serie_1_anys = $datos[520];
        $grafic_combinat_3_serie_1_anys_addicional = $datos[521];
        $grafic_combinat_3_serie_1_tipus_de_valor = $datos[522];
        $grafic_combinat_3_serie_2 = $datos[523];
        $grafic_combinat_3_serie_2_trimestres = $datos[524];
        $grafic_combinat_3_serie_2_anys = $datos[525];
        $grafic_combinat_3_serie_2_anys_addicional = $datos[526];
        $grafic_combinat_3_serie_2_tipus_de_valor = $datos[527];
        $grafic_combinat_3_serie_3 = $datos[528];
        $grafic_combinat_3_serie_3_trimestres = $datos[529];
        $grafic_combinat_3_serie_3_anys = $datos[530];
        $grafic_combinat_3_serie_3_anys_addicional = $datos[531];
        $grafic_combinat_3_serie_3_tipus_de_valor = $datos[532];
        $grafic_combinat_3_serie_4 = $datos[533];
        $grafic_combinat_3_serie_4_trimestres = $datos[534];
        $grafic_combinat_3_serie_4_anys = $datos[535];
        $grafic_combinat_3_serie_4_anys_addicional = $datos[536];
        $grafic_combinat_3_serie_4_tipus_de_valor = $datos[537];
        $grafic_combinat_3_serie_5 = $datos[538];
        $grafic_combinat_3_serie_5_trimestres = $datos[539];
        $grafic_combinat_3_serie_5_anys = $datos[540];
        $grafic_combinat_3_serie_5_anys_addicional = $datos[541];
        $grafic_combinat_3_serie_5_tipus_de_valor = $datos[542];
        $grafic_combinat_3_ajuda = str_replace("'", "‘", $datos[543]);
        $grafic_combinat_3_selector_1_titol = str_replace("'", "‘", $datos[544]);
        $grafic_combinat_3_selector_1_anidat = $datos[545];
        $grafic_combinat_3_selector_1_noms_series = str_replace("'", "‘", str_replace("$$$",";",$datos[546]));
        $grafic_combinat_3_selector_1_noms_series_1 = str_replace("'", "‘", str_replace("$$$",";",$datos[547]));
        $grafic_combinat_3_selector_1_valors_mesos = $datos[548];
        $grafic_combinat_3_selector_1_valors_trimestres = $datos[549];
        $grafic_combinat_3_selector_1_valors_anys = $datos[550];
        $grafic_combinat_3_selector_1_valors_anys_addicional = $datos[551];
        $grafic_combinat_3_selector_2_titol = str_replace("'", "‘", $datos[552]);
        $grafic_combinat_3_selector_2_noms_series = str_replace("'", "‘", str_replace("$$$",";",$datos[553]));
        $grafic_combinat_3_selector_2_series_noves = str_replace("'", "‘", str_replace("$$$",";",$datos[554]));
        $grafic_combinat_3_selector_2_noms_series_2 = str_replace("'", "‘", str_replace("$$$",";",$datos[555]));
        $grafic_combinat_3_selector_2_valors_mesos = $datos[556];
        $grafic_combinat_3_selector_2_valors_trimestres = $datos[557];
        $grafic_combinat_3_selector_2_valors_anys = $datos[558];
        $grafic_combinat_3_selector_2_valors_anys_addicional = $datos[559];
        $grafic_combinat_3_selector_3_titol = str_replace("'", "‘", $datos[560]);
        $grafic_combinat_3_selector_3_noms_series = str_replace("'", "‘", str_replace("$$$",";",$datos[561]));
        $grafic_combinat_3_selector_3_series_noves = str_replace("'", "‘", str_replace("$$$",";",$datos[562]));
        $grafic_combinat_3_selector_3_noms_series_3 = str_replace("'", "‘", str_replace("$$$",";",$datos[563]));
        $grafic_combinat_3_selector_3_valors_mesos = $datos[564];
        $grafic_combinat_3_selector_3_valors_trimestres = $datos[565];
        $grafic_combinat_3_selector_3_valors_anys = $datos[566];
        $grafic_combinat_3_selector_3_valors_anys_addicional = $datos[567];
        $grafic_combinat_3_files = $datos[568];
        $grafic_combinat_3_columnes = $datos[569];
        $grafic_combinat_3_posicio_x = $datos[570];
        $grafic_combinat_3_posicio_y = $datos[571];

        $grafic_rosa_titol = str_replace("'", "‘", $datos[572]);
        $grafic_rosa_ajuda = str_replace("'", "‘", $datos[573]);
        $grafic_rosa_files = $datos[574];
        $grafic_rosa_columnes = $datos[575];
        $grafic_rosa_posicio_x = $datos[576];
        $grafic_rosa_posicio_y = $datos[577];
        

        $mapa_titol = str_replace("'", "‘", $datos[578]);
        $mapa_europa_illes = $datos[579];
        $mapa_zoom = $datos[580];
        $mapa_tipus = $datos[581];
        $mapa_mapes = $datos[582];
        $mapa_ajuda = str_replace("'", "‘", $datos[583]);
        $mapa_selector_1_titol = str_replace("'", "‘", $datos[584]);
        $mapa_selector_1_columna_bd = $datos[585];
        $mapa_selector_1_noms_opcions = utf8_encode(str_replace("'", "‘", utf8_decode($datos[586])));
        $mapa_selector_1_valors_opcions = $datos[587];
        $mapa_selector_2_titol = str_replace("'", "‘", $datos[588]);
        $mapa_selector_2_columna_bd = $datos[589];
        $mapa_selector_2_noms_opcions = utf8_encode(str_replace("'", "‘", utf8_decode($datos[590])));
        $mapa_selector_2_valors_opcions = $datos[591];
        $mapa_selector_3_titol = str_replace("'", "‘", $datos[592]);
        $mapa_selector_3_columna_bd = $datos[593];
        $mapa_selector_3_noms_opcions = utf8_encode(str_replace("'", "‘", utf8_decode($datos[594])));
        $mapa_selector_3_valors_opcions = $datos[595];
        $mapa_files = $datos[596];
        $mapa_columnes = $datos[597];
        $mapa_x = $datos[598];
        $mapa_y = $datos[599];
        

        $query = "UPDATE articles SET modificat_per = '" . $modificat_per .  
                "',article_title = '" . $article_title . 
                //"',idioma = '" . $idioma .  
                "',equivalencia_idioma = '" . $equivalencia_idioma .  
                "',category_id = '" . $category_id .  
                "',grup = '" . $grup .  
                "',ordre_element = '" . $ordre_element .  
                "',situacio = '" . $situacio .  
                "',evolucio = '" . $evolucio .  
                "',posicio = '" . $posicio .  
                "',periode_referencia = '" . $periode_referencia .  
                "',article_date = '" . $article_date .  
                "',proxima_actualitzacio = '" . $proxima_actualitzacio .  
                "',descripcio_actualitzacio = '" . $descripcio_actualitzacio .  
                "',afegir_alerta = '" . $afegir_alerta .  
                "',article_summary = '" . $article_summary .  
                //"',peu = '" . $peu .  
                "',activat = '" . $activat .  
                "',data_modificacio_dades = '" . $data_modificacio_dades .  
                "',cercle_valor = '" . $cercle_valor .  
                "',cercle_color = '" . $cercle_color .  
                "',cercle_titol = '" . $cercle_titol .  
                "',cercle_periode = '" . $cercle_periode .  
                "',cercle_ajuda = '" . $cercle_ajuda .  
                "',cercle_files = '" . $cercle_files .  
                "',cercle_columnes = '" . $cercle_columnes .  
                "',cercle_x = '" . $cercle_x .  
                "',cercle_y = '" . $cercle_y .  
                "',cercle_valor_1 = '" . $cercle_valor_1 .  
                "',cercle_color_1 = '" . $cercle_color_1 .  
                "',cercle_titol_1 = '" . $cercle_titol_1 .  
                "',cercle_periode_1 = '" . $cercle_periode_1 .  
                "',cercle_ajuda_1 = '" . $cercle_ajuda_1 .  
                "',cercle_files_1 = '" . $cercle_files_1 .  
                "',cercle_columnes_1 = '" . $cercle_columnes_1 .  
                "',cercle_x_1 = '" . $cercle_x_1 .  
                "',cercle_y_1 = '" . $cercle_y_1 .  
                "',cercle_valor_2 = '" . $cercle_valor_2 .  
                "',cercle_color_2 = '" . $cercle_color_2 .  
                "',cercle_titol_2 = '" . $cercle_titol_2 .  
                "',cercle_periode_2 = '" . $cercle_periode_2 .  
                "',cercle_ajuda_2 = '" . $cercle_ajuda_2 .  
                "',cercle_files_2 = '" . $cercle_files_2 .  
                "',cercle_columnes_2 = '" . $cercle_columnes_2 .  
                "',cercle_x_2 = '" . $cercle_x_2 .  
                "',cercle_y_2 = '" . $cercle_y_2 .  
                "',tecla_titol = '" . $tecla_titol .  
                "',tecla_component_esquerre = '" . $tecla_component_esquerre .  
                "',tecla_valor_esquerre = '" . $tecla_valor_esquerre .  
                "',tecla_unitat_esquerre = '" . $tecla_unitat_esquerre .  
                "',tecla_color_esquerre = '" . $tecla_color_esquerre .  
                "',tecla_component_dret = '" . $tecla_component_dret .  
                "',tecla_valor_dret = '" . $tecla_valor_dret .  
                "',tecla_unitat_dret = '" . $tecla_unitat_dret .  
                "',tecla_color_dret = '" . $tecla_color_dret .  
                "',tecla_periode = '" . $tecla_periode .  
                "',tecla_files = '" . $tecla_files .  
                "',tecla_columnes = '" . $tecla_columnes .  
                "',tecla_x = '" . $tecla_x .  
                "',tecla_y = '" . $tecla_y .  
                "',tecla_1_titol = '" . $tecla_1_titol .  
                "',tecla_1_component_esquerre = '" . $tecla_1_component_esquerre .  
                "',tecla_1_valor_esquerre = '" . $tecla_1_valor_esquerre .  
                "',tecla_1_unitat_esquerre = '" . $tecla_1_unitat_esquerre .  
                "',tecla_1_color_esquerre = '" . $tecla_1_color_esquerre .  
                "',tecla_1_component_dret = '" . $tecla_1_component_dret .  
                "',tecla_1_valor_dret = '" . $tecla_1_valor_dret .  
                "',tecla_1_unitat_dret = '" . $tecla_1_unitat_dret .  
                "',tecla_1_color_dret = '" . $tecla_1_color_dret .  
                "',tecla_1_periode = '" . $tecla_1_periode .  
                "',tecla_1_files = '" . $tecla_1_files .  
                "',tecla_1_columnes = '" . $tecla_1_columnes .  
                "',tecla_1_x = '" . $tecla_1_x .  
                "',tecla_1_y = '" . $tecla_1_y .  
                "',tecla_2_titol = '" . $tecla_2_titol .  
                "',tecla_2_component_esquerre = '" . $tecla_2_component_esquerre .  
                "',tecla_2_valor_esquerre = '" . $tecla_2_valor_esquerre .  
                "',tecla_2_unitat_esquerre = '" . $tecla_2_unitat_esquerre .  
                "',tecla_2_color_esquerre = '" . $tecla_2_color_esquerre .  
                "',tecla_2_component_dret = '" . $tecla_2_component_dret .  
                "',tecla_2_valor_dret = '" . $tecla_2_valor_dret .  
                "',tecla_2_unitat_dret = '" . $tecla_2_unitat_dret .  
                "',tecla_2_color_dret = '" . $tecla_2_color_dret .  
                "',tecla_2_periode = '" . $tecla_2_periode .  
                "',tecla_2_files = '" . $tecla_2_files .  
                "',tecla_2_columnes = '" . $tecla_2_columnes .  
                "',tecla_2_x = '" . $tecla_2_x .  
                "',tecla_2_y = '" . $tecla_2_y .   
                "',text_horitzontal = '" . $text_horitzontal .  
                "',text_horitzontal_taula_1 = '" . $text_horitzontal_taula_1 .  
                "',text_horitzontal_taula_2 = '" . $text_horitzontal_taula_2 .  
                "',text_horitzontal_taula_3 = '" . $text_horitzontal_taula_3 .  
                "',text_horitzontal_ajuda = '" . $text_horitzontal_ajuda .  
                "',text_horitzontal_files = '" . $text_horitzontal_files .  
                "',text_horitzontal_columnes = '" . $text_horitzontal_columnes .  
                "',text_horitzontal_x = '" . $text_horitzontal_x .  
                "',text_horitzontal_y = '" . $text_horitzontal_y .  
                "',taula_1 = '" . $taula_1 .  
                "',taula_1_taula_1 = '" . $taula_1_taula_1 .  
                "',taula_1_taula_2 = '" . $taula_1_taula_2 .  
                "',taula_1_taula_3 = '" . $taula_1_taula_3 .  
                "',taula_1_ajuda = '" . $taula_1_ajuda .  
                "',taula_1_files = '" . $taula_1_files .  
                "',taula_1_columnes = '" . $taula_1_columnes .  
                "',taula_1_x = '" . $taula_1_x .  
                "',taula_1_y = '" . $taula_1_y .  
                "',taula_2 = '" . $taula_2 .  
                "',taula_2_taula_1 = '" . $taula_2_taula_1 .  
                "',taula_2_taula_2 = '" . $taula_2_taula_2 .  
                "',taula_2_taula_3 = '" . $taula_2_taula_3 .  
                "',taula_2_ajuda = '" . $taula_2_ajuda .  
                "',taula_2_files = '" . $taula_2_files .  
                "',taula_2_columnes = '" . $taula_2_columnes .  
                "',taula_2_x = '" . $taula_2_x .  
                "',taula_2_y = '" . $taula_2_y .  
                "',accelerador_titol = '" . $accelerador_titol .  
                "',accelerador_valors = '" . $accelerador_valors .  
                "',accelerador_periodes = '" . $accelerador_periodes .  
                "',accelerador_ajuda = '" . $accelerador_ajuda .  
                "',accelerador_files = '" . $accelerador_files .  
                "',accelerador_columnes = '" . $accelerador_columnes .  
                "',accelerador_x = '" . $accelerador_x .  
                "',accelerador_y = '" . $accelerador_y .  
                "',accelerador_selector_titol = '" . $accelerador_selector_titol .  
                "',accelerador_selector_noms = '" . $accelerador_selector_noms .  
                "',accelerador_selector_valors = '" . $accelerador_selector_valors .  
                "',accelerador_titol_2 = '" . $accelerador_titol_2 .  
                "',accelerador_valors_2 = '" . $accelerador_valors_2 .  
                "',accelerador_periodes_2 = '" . $accelerador_periodes_2 .  
                "',accelerador_ajuda_2 = '" . $accelerador_ajuda_2 .  
                "',accelerador_files_2 = '" . $accelerador_files_2 .  
                "',accelerador_columnes_2 = '" . $accelerador_columnes_2 .  
                "',accelerador_x_2 = '" . $accelerador_x_2 .  
                "',accelerador_y_2 = '" . $accelerador_y_2 .  
                "',accelerador_selector_titol_2 = '" . $accelerador_selector_titol_2 .  
                "',accelerador_selector_noms_2 = '" . $accelerador_selector_noms_2 .  
                "',accelerador_selector_valors_2 = '" . $accelerador_selector_valors_2 .  
                "',accelerador_titol_3 = '" . $accelerador_titol_3 .  
                "',accelerador_valors_3 = '" . $accelerador_valors_3 .  
                "',accelerador_periodes_3 = '" . $accelerador_periodes_3 .  
                "',accelerador_ajuda_3 = '" . $accelerador_ajuda_3 .  
                "',accelerador_files_3 = '" . $accelerador_files_3 .  
                "',accelerador_columnes_3 = '" . $accelerador_columnes_3 .  
                "',accelerador_x_3 = '" . $accelerador_x_3 .  
                "',accelerador_y_3 = '" . $accelerador_y_3 .  
                "',accelerador_selector_titol_3 = '" . $accelerador_selector_titol_3 .  
                "',accelerador_selector_noms_3 = '" . $accelerador_selector_noms_3 .  
                "',accelerador_selector_valors_3 = '" . $accelerador_selector_valors_3 .  
                "',grafic_linia_titol = '" . $grafic_linia_titol .  
                "',grafic_linia_any_inici = '" . $grafic_linia_any_inici .  
                "',tipus_de_valor = '" . $tipus_de_valor .  
                "',grafic_linia_valor_max = '" . $grafic_linia_valor_max .  
                "',grafic_linia_valor_min = '" . $grafic_linia_valor_min .  
                "',grafic_linia_escala = '" . $grafic_linia_escala .  
                "',grafic_linia_visualitzacio_mesos = '" . $grafic_linia_visualitzacio_mesos .  
                "',grafic_linia_visualitzacio_trimestres = '" . $grafic_linia_visualitzacio_trimestres .  
                "',grafic_linia_visualitzacio_anys = '" . $grafic_linia_visualitzacio_anys .  
                "',grafic_linia_llegenda = '" . $grafic_linia_llegenda .  
                "',grafic_linia_ajuda = '" . $grafic_linia_ajuda .  
                "',grafic_linia_nom_linia_1 = '" . $grafic_linia_nom_linia_1 .  
                "',grafic_linia_mesos_linia_1 = '" . $grafic_linia_mesos_linia_1 .  
                "',grafic_linia_valors_mesos_linia_1 = '" . $grafic_linia_valors_mesos_linia_1 .  
                "',grafic_linia_trimestres_linia_1 = '" . $grafic_linia_trimestres_linia_1 .  
                "',grafic_linia_valors_trimestres_linia_1 = '" . $grafic_linia_valors_trimestres_linia_1 .  
                "',grafic_linia_anys_linia_1 = '" . $grafic_linia_anys_linia_1 .  
                "',grafic_linia_valors_anys_linia_1 = '" . $grafic_linia_valors_anys_linia_1 .  
                "',selector_1_titol = '" . $selector_1_titol .  
                "',selector_1_linia_noms = '" . $selector_1_linia_noms .  
                "',selector_1_linia_valors_mesos = '" . $selector_1_linia_valors_mesos .  
                "',selector_1_linia_valors_trimestres = '" . $selector_1_linia_valors_trimestres .  
                "',selector_1_linia_valors_anys = '" . $selector_1_linia_valors_anys .  
                "',selector_2_titol = '" . $selector_2_titol .  
                "',selector_2_linia_noms = '" . $selector_2_linia_noms .  
                "',selector_2_linia_valors_mesos = '" . $selector_2_linia_valors_mesos .  
                "',selector_2_linia_valors_trimestres = '" . $selector_2_linia_valors_trimestres .  
                "',selector_2_linia_valors_anys = '" . $selector_2_linia_valors_anys .  
                "',selector_3_titol = '" . $selector_3_titol .  
                "',selector_3_linia_noms = '" . $selector_3_linia_noms .  
                "',selector_3_linia_valors_mesos = '" . $selector_3_linia_valors_mesos .  
                "',selector_3_linia_valors_trimestres = '" . $selector_3_linia_valors_trimestres .  
                "',selector_3_linia_valors_anys = '" . $selector_3_linia_valors_anys .  
                "',grafic_linia_files = '" . $grafic_linia_files .  
                "',grafic_linia_columnes = '" . $grafic_linia_columnes .  
                "',grafic_linia_posicio_x = '" . $grafic_linia_posicio_x .  
                "',grafic_linia_posicio_y = '" . $grafic_linia_posicio_y .  
                "',grafic_linia_2_titol = '" . $grafic_linia_2_titol .  
                "',grafic_linia_2_any_inici = '" . $grafic_linia_2_any_inici .  
                "',grafic_linia_2_tipus_de_valor = '" . $grafic_linia_2_tipus_de_valor .  
                "',grafic_linia_2_valor_max = '" . $grafic_linia_2_valor_max .  
                "',grafic_linia_2_valor_min = '" . $grafic_linia_2_valor_min .  
                "',grafic_linia_2_escala = '" . $grafic_linia_2_escala .  
                "',grafic_linia_2_visualitzacio_mesos = '" . $grafic_linia_2_visualitzacio_mesos .  
                "',grafic_linia_2_visualitzacio_trimestres = '" . $grafic_linia_2_visualitzacio_trimestres .  
                "',grafic_linia_2_visualitzacio_anys = '" . $grafic_linia_2_visualitzacio_anys .  
                "',grafic_linia_2_llegenda = '" . $grafic_linia_2_llegenda .  
                "',grafic_linia_2_ajuda = '" . $grafic_linia_2_ajuda .  
                "',grafic_linia_2_nom_linia_1 = '" . $grafic_linia_2_nom_linia_1 .  
                "',grafic_linia_2_mesos_linia_1 = '" . $grafic_linia_2_mesos_linia_1 .  
                "',grafic_linia_2_valors_mesos_linia_1 = '" . $grafic_linia_2_valors_mesos_linia_1 .  
                "',grafic_linia_2_trimestres_linia_1 = '" . $grafic_linia_2_trimestres_linia_1 .  
                "',grafic_linia_2_valors_trimestres_linia_1 = '" . $grafic_linia_2_valors_trimestres_linia_1 .  
                "',grafic_linia_2_anys_linia_1 = '" . $grafic_linia_2_anys_linia_1 .  
                "',grafic_linia_2_valors_anys_linia_1 = '" . $grafic_linia_2_valors_anys_linia_1 .  
                "',grafic_linia_2_selector_1_titol = '" . $grafic_linia_2_selector_1_titol .  
                "',grafic_linia_2_selector_1_linia_noms = '" . $grafic_linia_2_selector_1_linia_noms .  
                "',grafic_linia_2_selector_1_linia_valors_mesos = '" . $grafic_linia_2_selector_1_linia_valors_mesos .  
                "',grafic_linia_2_selector_1_linia_valors_trimestres = '" . $grafic_linia_2_selector_1_linia_valors_trimestres .  
                "',grafic_linia_2_selector_1_linia_valors_anys = '" . $grafic_linia_2_selector_1_linia_valors_anys .  
                "',grafic_linia_2_selector_2_titol = '" . $grafic_linia_2_selector_2_titol .  
                "',grafic_linia_2_selector_2_linia_noms = '" . $grafic_linia_2_selector_2_linia_noms .  
                "',grafic_linia_2_selector_2_linia_valors_mesos = '" . $grafic_linia_2_selector_2_linia_valors_mesos .  
                "',grafic_linia_2_selector_2_linia_valors_trimestres = '" . $grafic_linia_2_selector_2_linia_valors_trimestres .  
                "',grafic_linia_2_selector_2_linia_valors_anys = '" . $grafic_linia_2_selector_2_linia_valors_anys .  
                "',grafic_linia_2_selector_3_titol = '" . $grafic_linia_2_selector_3_titol .  
                "',grafic_linia_2_selector_3_linia_noms = '" . $grafic_linia_2_selector_3_linia_noms .  
                "',grafic_linia_2_selector_3_linia_valors_mesos = '" . $grafic_linia_2_selector_3_linia_valors_mesos .  
                "',grafic_linia_2_selector_3_linia_valors_trimestres = '" . $grafic_linia_2_selector_3_linia_valors_trimestres .  
                "',grafic_linia_2_selector_3_linia_valors_anys = '" . $grafic_linia_2_selector_3_linia_valors_anys .  
                "',grafic_linia_2_files = '" . $grafic_linia_2_files .  
                "',grafic_linia_2_columnes = '" . $grafic_linia_2_columnes .  
                "',grafic_linia_2_posicio_x = '" . $grafic_linia_2_posicio_x .  
                "',grafic_linia_2_posicio_y = '" . $grafic_linia_2_posicio_y .  
                "',grafic_formatge_titol = '" . $grafic_formatge_titol .  
                "',grafic_formatge_periode_inici = '" . $grafic_formatge_periode_inici .  
                "',grafic_formatge_periodes = '" . $grafic_formatge_periodes .  
                "',grafic_formatge_nom_valors = '" . $grafic_formatge_nom_valors .  
                "',grafic_formatge_valors_serie_1 = '" . $grafic_formatge_valors_serie_1 .  
                "',grafic_formatge_valors_serie_2 = '" . $grafic_formatge_valors_serie_2 .  
                "',grafic_formatge_valors_serie_3 = '" . $grafic_formatge_valors_serie_3 .  
                "',grafic_formatge_valors_serie_4 = '" . $grafic_formatge_valors_serie_4 .  
                "',grafic_formatge_valors_serie_5 = '" . $grafic_formatge_valors_serie_5 .  
                "',grafic_formatge_valors_serie_6 = '" . $grafic_formatge_valors_serie_6 .  
                "',grafic_formatge_valors_serie_7 = '" . $grafic_formatge_valors_serie_7 .  
                "',grafic_formatge_valors_serie_8 = '" . $grafic_formatge_valors_serie_8 .  
                "',grafic_formatge_valors_serie_9 = '" . $grafic_formatge_valors_serie_9 .  
                "',grafic_formatge_valors_serie_10 = '" . $grafic_formatge_valors_serie_10 .  
                "',grafic_formatge_nom_subvalors = '" . $grafic_formatge_nom_subvalors .  
                "',grafic_formatge_relacio_subvalors = '" . $grafic_formatge_relacio_subvalors .  
                "',grafic_formatge_subvalors_serie_1 = '" . $grafic_formatge_subvalors_serie_1 .  
                "',grafic_formatge_subvalors_serie_2 = '" . $grafic_formatge_subvalors_serie_2 .  
                "',grafic_formatge_subvalors_serie_3 = '" . $grafic_formatge_subvalors_serie_3 .  
                "',grafic_formatge_subvalors_serie_4 = '" . $grafic_formatge_subvalors_serie_4 .  
                "',grafic_formatge_subvalors_serie_5 = '" . $grafic_formatge_subvalors_serie_5 .  
                "',grafic_formatge_subvalors_serie_6 = '" . $grafic_formatge_subvalors_serie_6 .  
                "',grafic_formatge_subvalors_serie_7 = '" . $grafic_formatge_subvalors_serie_7 .  
                "',grafic_formatge_subvalors_serie_8 = '" . $grafic_formatge_subvalors_serie_8 .  
                "',grafic_formatge_subvalors_serie_9 = '" . $grafic_formatge_subvalors_serie_9 .  
                "',grafic_formatge_subvalors_serie_10 = '" . $grafic_formatge_subvalors_serie_10 .  
                "',grafic_formatge_ajuda = '" . $grafic_formatge_ajuda .  
                "',grafic_formatge_files = '" . $grafic_formatge_files .  
                "',grafic_formatge_columnes = '" . $grafic_formatge_columnes .  
                "',grafic_formatge_posicio_x = '" . $grafic_formatge_posicio_x .  
                "',grafic_formatge_posicio_y = '" . $grafic_formatge_posicio_y .  
                "',grafic_formatge_2_titol = '" . $grafic_formatge_2_titol .  
                "',grafic_formatge_2_periode_inici = '" . $grafic_formatge_2_periode_inici .  
                "',grafic_formatge_2_periodes = '" . $grafic_formatge_2_periodes .  
                "',grafic_formatge_2_nom_valors = '" . $grafic_formatge_2_nom_valors .  
                "',grafic_formatge_2_valors_serie_1 = '" . $grafic_formatge_2_valors_serie_1 .  
                "',grafic_formatge_2_valors_serie_2 = '" . $grafic_formatge_2_valors_serie_2 .  
                "',grafic_formatge_2_valors_serie_3 = '" . $grafic_formatge_2_valors_serie_3 .  
                "',grafic_formatge_2_valors_serie_4 = '" . $grafic_formatge_2_valors_serie_4 .  
                "',grafic_formatge_2_valors_serie_5 = '" . $grafic_formatge_2_valors_serie_5 .  
                "',grafic_formatge_2_valors_serie_6 = '" . $grafic_formatge_2_valors_serie_6 .  
                "',grafic_formatge_2_valors_serie_7 = '" . $grafic_formatge_2_valors_serie_7 .  
                "',grafic_formatge_2_valors_serie_8 = '" . $grafic_formatge_2_valors_serie_8 .  
                "',grafic_formatge_2_valors_serie_9 = '" . $grafic_formatge_2_valors_serie_9 .  
                "',grafic_formatge_2_valors_serie_10 = '" . $grafic_formatge_2_valors_serie_10 .  
                "',grafic_formatge_2_nom_subvalors = '" . $grafic_formatge_2_nom_subvalors .  
                "',grafic_formatge_2_relacio_subvalors = '" . $grafic_formatge_2_relacio_subvalors .  
                "',grafic_formatge_2_subvalors_serie_1 = '" . $grafic_formatge_2_subvalors_serie_1 .  
                "',grafic_formatge_2_subvalors_serie_2 = '" . $grafic_formatge_2_subvalors_serie_2 .  
                "',grafic_formatge_2_subvalors_serie_3 = '" . $grafic_formatge_2_subvalors_serie_3 .  
                "',grafic_formatge_2_subvalors_serie_4 = '" . $grafic_formatge_2_subvalors_serie_4 .  
                "',grafic_formatge_2_subvalors_serie_5 = '" . $grafic_formatge_2_subvalors_serie_5 .  
                "',grafic_formatge_2_subvalors_serie_6 = '" . $grafic_formatge_2_subvalors_serie_6 .  
                "',grafic_formatge_2_subvalors_serie_7 = '" . $grafic_formatge_2_subvalors_serie_7 .  
                "',grafic_formatge_2_subvalors_serie_8 = '" . $grafic_formatge_2_subvalors_serie_8 .  
                "',grafic_formatge_2_subvalors_serie_9 = '" . $grafic_formatge_2_subvalors_serie_9 .  
                "',grafic_formatge_2_subvalors_serie_10 = '" . $grafic_formatge_2_subvalors_serie_10 .  
                "',grafic_formatge_2_ajuda = '" . $grafic_formatge_2_ajuda .  
                "',grafic_formatge_2_files = '" . $grafic_formatge_2_files .  
                "',grafic_formatge_2_columnes = '" . $grafic_formatge_2_columnes .  
                "',grafic_formatge_2_posicio_x = '" . $grafic_formatge_2_posicio_x .  
                "',grafic_formatge_2_posicio_y = '" . $grafic_formatge_2_posicio_y .  
                "',grafic_donut_titol = '" . $grafic_donut_titol .  
                "',grafic_donut_tipus = '" . $grafic_donut_tipus .  
                "',grafic_donut_tipus_valor = '" . $grafic_donut_tipus_valor .  
                "',grafic_donut_nombre_decimals = '" . $grafic_donut_nombre_decimals .  
                "',grafic_donut_colors = '" . $grafic_donut_colors .  
                "',grafic_donut_doble = '" . $grafic_donut_doble .  
                "',grafic_donut_titol_primari = '" . $grafic_donut_titol_primari .  
                "',grafic_donut_noms = '" . $grafic_donut_noms .  
                "',grafic_donut_valors = '" . $grafic_donut_valors .  
                "',grafic_donut_titol_secundari = '" . $grafic_donut_titol_secundari .  
                "',grafic_donut_noms_secundari = '" . $grafic_donut_noms_secundari .  
                "',grafic_donut_valors_secundari = '" . $grafic_donut_valors_secundari .  
                "',grafic_donut_periode_inici = '" . $grafic_donut_periode_inici .  
                "',grafic_donut_periodes = '" . $grafic_donut_periodes .  
                "',grafic_donut_valors_serie_1 = '" . $grafic_donut_valors_serie_1 .  
                "',grafic_donut_valors_serie_2 = '" . $grafic_donut_valors_serie_2 .  
                "',grafic_donut_valors_serie_3 = '" . $grafic_donut_valors_serie_3 .  
                "',grafic_donut_valors_serie_4 = '" . $grafic_donut_valors_serie_4 .  
                "',grafic_donut_valors_serie_5 = '" . $grafic_donut_valors_serie_5 .  
                "',grafic_donut_valors_serie_6 = '" . $grafic_donut_valors_serie_6 .  
                "',grafic_donut_valors_serie_7 = '" . $grafic_donut_valors_serie_7 .  
                "',grafic_donut_valors_serie_8 = '" . $grafic_donut_valors_serie_8 .  
                "',grafic_donut_valors_serie_9 = '" . $grafic_donut_valors_serie_9 .  
                "',grafic_donut_valors_serie_10 = '" . $grafic_donut_valors_serie_10 .  
                "',grafic_donut_etiqueta_totals = '" . $grafic_donut_etiqueta_totals .  
                "',grafic_donut_totals = '" . $grafic_donut_totals .  
                "',grafic_donut_selector_1_titol = '" . $grafic_donut_selector_1_titol .  
                "',grafic_donut_selector_1_anidat = '" . $grafic_donut_selector_1_anidat .  
                "',grafic_donut_selector_1_comparador = '" . $grafic_donut_selector_1_comparador .  
                "',grafic_donut_selector_1_noms_opcio = '" . $grafic_donut_selector_1_noms_opcio .  
                "',grafic_donut_selector_1_categories_noves = '" . $grafic_donut_selector_1_categories_noves .  
                "',grafic_donut_selector_1_valors = '" . $grafic_donut_selector_1_valors .  
                "',grafic_donut_selector_1_totals = '" . $grafic_donut_selector_1_totals .  
                "',grafic_donut_selector_2_titol = '" . $grafic_donut_selector_2_titol .  
                "',grafic_donut_selector_2_noms_opcio = '" . $grafic_donut_selector_2_noms_opcio .  
                "',grafic_donut_selector_2_categories_noves = '" . $grafic_donut_selector_2_categories_noves .  
                "',grafic_donut_selector_2_valors = '" . $grafic_donut_selector_2_valors .  
                "',grafic_donut_selector_2_totals = '" . $grafic_donut_selector_2_totals .  
                "',grafic_donut_ajuda = '" . $grafic_donut_ajuda .  
                "',grafic_donut_files = '" . $grafic_donut_files .  
                "',grafic_donut_columnes = '" . $grafic_donut_columnes .  
                "',grafic_donut_posicio_x = '" . $grafic_donut_posicio_x .  
                "',grafic_donut_posicio_y = '" . $grafic_donut_posicio_y .  
                "',grafic_combinat_titol = '" . $grafic_combinat_titol .  
                "',grafic_combinat_camp_temporal = '" . $grafic_combinat_camp_temporal .  
                "',grafic_combinat_any_inici = '" . $grafic_combinat_any_inici .  
                "',grafic_combinat_tipus_de_valor = '" . $grafic_combinat_tipus_de_valor .  
                "',grafic_combinat_valor_max = '" . $grafic_combinat_valor_max .  
                "',grafic_combinat_valor_min = '" . $grafic_combinat_valor_min .  
                "',grafic_combinat_escala = '" . $grafic_combinat_escala .  
                "',grafic_combinat_eix_x = '" . $grafic_combinat_eix_x .  
                "',grafic_combinat_etiqueta_integrada = '" . $grafic_combinat_etiqueta_integrada .  
                "',grafic_combinat_tipus = '" . $grafic_combinat_tipus .  
                "',grafic_combinat_nom_valors_linia = '" . $grafic_combinat_nom_valors_linia .  
                "',grafic_combinat_tipus_trimestres = '" . $grafic_combinat_tipus_trimestres .  
                "',grafic_combinat_nom_valors_linia_trimestres = '" . $grafic_combinat_nom_valors_linia_trimestres .  
                "',grafic_combinat_tipus_anys = '" . $grafic_combinat_tipus_anys .  
                "',grafic_combinat_nom_valors_linia_anys = '" . $grafic_combinat_nom_valors_linia_anys .  
                "',grafic_combinat_llegenda = '" . $grafic_combinat_llegenda .  
                "',grafic_combinat_colors = '" . $grafic_combinat_colors .  
                "',grafic_combinat_titol_eix_x = '" . $grafic_combinat_titol_eix_x .  
                "',grafic_combinat_titol_eix_y = '" . $grafic_combinat_titol_eix_y .  
                "',grafic_combinat_nom_categories = '" . $grafic_combinat_nom_categories .  
                "',grafic_combinat_nom_categories_trimestres = '" . $grafic_combinat_nom_categories_trimestres .  
                "',grafic_combinat_nom_categories_anys = '" . $grafic_combinat_nom_categories_anys .  
                "',grafic_combinat_nom_series = '" . $grafic_combinat_nom_series .  
                "',grafic_combinat_serie_1 = '" . $grafic_combinat_serie_1 .  
                "',grafic_combinat_serie_1_trimestres = '" . $grafic_combinat_serie_1_trimestres .  
                "',grafic_combinat_serie_1_anys = '" . $grafic_combinat_serie_1_anys .  
                "',grafic_combinat_serie_1_anys_addicional = '" . $grafic_combinat_serie_1_anys_addicional .  
                "',grafic_combinat_serie_1_tipus_de_valor = '" . $grafic_combinat_serie_1_tipus_de_valor .  
                "',grafic_combinat_serie_2 = '" . $grafic_combinat_serie_2 .  
                "',grafic_combinat_serie_2_trimestres = '" . $grafic_combinat_serie_2_trimestres .  
                "',grafic_combinat_serie_2_anys = '" . $grafic_combinat_serie_2_anys .  
                "',grafic_combinat_serie_2_anys_addicional = '" . $grafic_combinat_serie_2_anys_addicional .  
                "',grafic_combinat_serie_2_tipus_de_valor = '" . $grafic_combinat_serie_2_tipus_de_valor .  
                "',grafic_combinat_serie_3 = '" . $grafic_combinat_serie_3 .  
                "',grafic_combinat_serie_3_trimestres = '" . $grafic_combinat_serie_3_trimestres .  
                "',grafic_combinat_serie_3_anys = '" . $grafic_combinat_serie_3_anys .  
                "',grafic_combinat_serie_3_anys_addicional = '" . $grafic_combinat_serie_3_anys_addicional .  
                "',grafic_combinat_serie_3_tipus_de_valor = '" . $grafic_combinat_serie_3_tipus_de_valor .  
                "',grafic_combinat_serie_4 = '" . $grafic_combinat_serie_4 .  
                "',grafic_combinat_serie_4_trimestres = '" . $grafic_combinat_serie_4_trimestres .  
                "',grafic_combinat_serie_4_anys = '" . $grafic_combinat_serie_4_anys .  
                "',grafic_combinat_serie_4_anys_addicional = '" . $grafic_combinat_serie_4_anys_addicional .  
                "',grafic_combinat_serie_4_tipus_de_valor = '" . $grafic_combinat_serie_4_tipus_de_valor .  
                "',grafic_combinat_serie_5 = '" . $grafic_combinat_serie_5 .  
                "',grafic_combinat_serie_5_trimestres = '" . $grafic_combinat_serie_5_trimestres .  
                "',grafic_combinat_serie_5_anys = '" . $grafic_combinat_serie_5_anys .  
                "',grafic_combinat_serie_5_anys_addicional = '" . $grafic_combinat_serie_5_anys_addicional .  
                "',grafic_combinat_serie_5_tipus_de_valor = '" . $grafic_combinat_serie_5_tipus_de_valor .  
                "',grafic_combinat_ajuda = '" . $grafic_combinat_ajuda .  
                "',grafic_combinat_selector_1_titol = '" . $grafic_combinat_selector_1_titol .  
                "',grafic_combinat_selector_1_anidat = '" . $grafic_combinat_selector_1_anidat .  
                "',grafic_combinat_selector_1_noms_series = '" . $grafic_combinat_selector_1_noms_series .  
                "',grafic_combinat_selector_1_noms_series_1 = '" . $grafic_combinat_selector_1_noms_series_1 .  
                "',grafic_combinat_selector_1_valors_mesos = '" . $grafic_combinat_selector_1_valors_mesos .  
                "',grafic_combinat_selector_1_valors_trimestres = '" . $grafic_combinat_selector_1_valors_trimestres .  
                "',grafic_combinat_selector_1_valors_anys = '" . $grafic_combinat_selector_1_valors_anys .  
                "',grafic_combinat_selector_1_valors_anys_addicional = '" . $grafic_combinat_selector_1_valors_anys_addicional .  
                "',grafic_combinat_selector_2_titol = '" . $grafic_combinat_selector_2_titol .  
                "',grafic_combinat_selector_2_noms_series = '" . $grafic_combinat_selector_2_noms_series .  
                "',grafic_combinat_selector_2_series_noves = '" . $grafic_combinat_selector_2_series_noves .  
                "',grafic_combinat_selector_2_noms_series_2 = '" . $grafic_combinat_selector_2_noms_series_2 .  
                "',grafic_combinat_selector_2_valors_mesos = '" . $grafic_combinat_selector_2_valors_mesos .  
                "',grafic_combinat_selector_2_valors_trimestres = '" . $grafic_combinat_selector_2_valors_trimestres .  
                "',grafic_combinat_selector_2_valors_anys = '" . $grafic_combinat_selector_2_valors_anys .  
                "',grafic_combinat_selector_2_valors_anys_addicional = '" . $grafic_combinat_selector_2_valors_anys_addicional .  
                "',grafic_combinat_selector_3_titol = '" . $grafic_combinat_selector_3_titol .  
                "',grafic_combinat_selector_3_noms_series = '" . $grafic_combinat_selector_3_noms_series .  
                "',grafic_combinat_selector_3_series_noves = '" . $grafic_combinat_selector_3_series_noves .  
                "',grafic_combinat_selector_3_noms_series_3 = '" . $grafic_combinat_selector_3_noms_series_3 .  
                "',grafic_combinat_selector_3_valors_mesos = '" . $grafic_combinat_selector_3_valors_mesos .  
                "',grafic_combinat_selector_3_valors_trimestres = '" . $grafic_combinat_selector_3_valors_trimestres .  
                "',grafic_combinat_selector_3_valors_anys = '" . $grafic_combinat_selector_3_valors_anys .  
                "',grafic_combinat_selector_3_valors_anys_addicional = '" . $grafic_combinat_selector_3_valors_anys_addicional .  
                "',grafic_combinat_files = '" . $grafic_combinat_files .  
                "',grafic_combinat_columnes = '" . $grafic_combinat_columnes .  
                "',grafic_combinat_posicio_x = '" . $grafic_combinat_posicio_x .  
                "',grafic_combinat_posicio_y = '" . $grafic_combinat_posicio_y .  
                "',grafic_combinat_2_titol = '" . $grafic_combinat_2_titol .  
                "',grafic_combinat_2_camp_temporal = '" . $grafic_combinat_2_camp_temporal .  
                "',grafic_combinat_2_any_inici = '" . $grafic_combinat_2_any_inici .  
                "',grafic_combinat_2_tipus_de_valor = '" . $grafic_combinat_2_tipus_de_valor .  
                "',grafic_combinat_2_valor_max = '" . $grafic_combinat_2_valor_max .  
                "',grafic_combinat_2_valor_min = '" . $grafic_combinat_2_valor_min .  
                "',grafic_combinat_2_valor_escala = '" . $grafic_combinat_2_valor_escala .  
                "',grafic_combinat_2_eix_x = '" . $grafic_combinat_2_eix_x .  
                "',grafic_combinat_2_etiqueta_integrada = '" . $grafic_combinat_2_etiqueta_integrada .  
                "',grafic_combinat_2_tipus = '" . $grafic_combinat_2_tipus .  
                "',grafic_combinat_2_nom_valors_linia = '" . $grafic_combinat_2_nom_valors_linia .  
                "',grafic_combinat_2_tipus_trimestres = '" . $grafic_combinat_2_tipus_trimestres .  
                "',grafic_combinat_2_nom_valors_linia_trimestres = '" . $grafic_combinat_2_nom_valors_linia_trimestres .  
                "',grafic_combinat_2_tipus_anys = '" . $grafic_combinat_2_tipus_anys .  
                "',grafic_combinat_2_nom_valors_linia_anys = '" . $grafic_combinat_2_nom_valors_linia_anys .  
                "',grafic_combinat_2_llegenda = '" . $grafic_combinat_2_llegenda .  
                "',grafic_combinat_2_colors = '" . $grafic_combinat_2_colors .  
                "',grafic_combinat_2_titol_eix_x = '" . $grafic_combinat_2_titol_eix_x .  
                "',grafic_combinat_2_titol_eix_y = '" . $grafic_combinat_2_titol_eix_y .  
                "',grafic_combinat_2_nom_categories = '" . $grafic_combinat_2_nom_categories .  
                "',grafic_combinat_2_nom_categories_trimestres = '" . $grafic_combinat_2_nom_categories_trimestres .  
                "',grafic_combinat_2_nom_categories_anys = '" . $grafic_combinat_2_nom_categories_anys .  
                "',grafic_combinat_2_nom_series = '" . $grafic_combinat_2_nom_series .  
                "',grafic_combinat_2_serie_1 = '" . $grafic_combinat_2_serie_1 .  
                "',grafic_combinat_2_serie_1_trimestres = '" . $grafic_combinat_2_serie_1_trimestres .  
                "',grafic_combinat_2_serie_1_anys = '" . $grafic_combinat_2_serie_1_anys .  
                "',grafic_combinat_2_serie_1_anys_addicional = '" . $grafic_combinat_2_serie_1_anys_addicional .  
                "',grafic_combinat_2_serie_1_tipus_de_valor = '" . $grafic_combinat_2_serie_1_tipus_de_valor .  
                "',grafic_combinat_2_serie_2 = '" . $grafic_combinat_2_serie_2 .  
                "',grafic_combinat_2_serie_2_trimestres = '" . $grafic_combinat_2_serie_2_trimestres .  
                "',grafic_combinat_2_serie_2_anys = '" . $grafic_combinat_2_serie_2_anys .  
                "',grafic_combinat_2_serie_2_anys_addicional = '" . $grafic_combinat_2_serie_2_anys_addicional .  
                "',grafic_combinat_2_serie_2_tipus_de_valor = '" . $grafic_combinat_2_serie_2_tipus_de_valor .  
                "',grafic_combinat_2_serie_3 = '" . $grafic_combinat_2_serie_3 .  
                "',grafic_combinat_2_serie_3_trimestres = '" . $grafic_combinat_2_serie_3_trimestres .  
                "',grafic_combinat_2_serie_3_anys = '" . $grafic_combinat_2_serie_3_anys .  
                "',grafic_combinat_2_serie_3_anys_addicional = '" . $grafic_combinat_2_serie_3_anys_addicional .  
                "',grafic_combinat_2_serie_3_tipus_de_valor = '" . $grafic_combinat_2_serie_3_tipus_de_valor .  
                "',grafic_combinat_2_serie_4 = '" . $grafic_combinat_2_serie_4 .  
                "',grafic_combinat_2_serie_4_trimestres = '" . $grafic_combinat_2_serie_4_trimestres .  
                "',grafic_combinat_2_serie_4_anys = '" . $grafic_combinat_2_serie_4_anys .  
                "',grafic_combinat_2_serie_4_anys_addicional = '" . $grafic_combinat_2_serie_4_anys_addicional .  
                "',grafic_combinat_2_serie_4_tipus_de_valor = '" . $grafic_combinat_2_serie_4_tipus_de_valor .  
                "',grafic_combinat_2_serie_5 = '" . $grafic_combinat_2_serie_5 .  
                "',grafic_combinat_2_serie_5_trimestres = '" . $grafic_combinat_2_serie_5_trimestres .  
                "',grafic_combinat_2_serie_5_anys = '" . $grafic_combinat_2_serie_5_anys .  
                "',grafic_combinat_2_serie_5_anys_addicional = '" . $grafic_combinat_2_serie_5_anys_addicional .  
                "',grafic_combinat_2_serie_5_tipus_de_valor = '" . $grafic_combinat_2_serie_5_tipus_de_valor .  
                "',grafic_combinat_2_ajuda = '" . $grafic_combinat_2_ajuda .  
                "',grafic_combinat_2_selector_1_titol = '" . $grafic_combinat_2_selector_1_titol .  
                "',grafic_combinat_2_selector_1_anidat = '" . $grafic_combinat_2_selector_1_anidat .  
                "',grafic_combinat_2_selector_1_noms_series = '" . $grafic_combinat_2_selector_1_noms_series .  
                "',grafic_combinat_2_selector_1_noms_series_1 = '" . $grafic_combinat_2_selector_1_noms_series_1 .  
                "',grafic_combinat_2_selector_1_valors_mesos = '" . $grafic_combinat_2_selector_1_valors_mesos .  
                "',grafic_combinat_2_selector_1_valors_trimestres = '" . $grafic_combinat_2_selector_1_valors_trimestres .  
                "',grafic_combinat_2_selector_1_valors_anys = '" . $grafic_combinat_2_selector_1_valors_anys .  
                "',grafic_combinat_2_selector_1_valors_anys_addicional = '" . $grafic_combinat_2_selector_1_valors_anys_addicional .  
                "',grafic_combinat_2_selector_2_titol = '" . $grafic_combinat_2_selector_2_titol .  
                "',grafic_combinat_2_selector_2_noms_series = '" . $grafic_combinat_2_selector_2_noms_series .  
                "',grafic_combinat_2_selector_2_series_noves = '" . $grafic_combinat_2_selector_2_series_noves .  
                "',grafic_combinat_2_selector_2_noms_series_2 = '" . $grafic_combinat_2_selector_2_noms_series_2 .  
                "',grafic_combinat_2_selector_2_valors_mesos = '" . $grafic_combinat_2_selector_2_valors_mesos .  
                "',grafic_combinat_2_selector_2_valors_trimestres = '" . $grafic_combinat_2_selector_2_valors_trimestres .  
                "',grafic_combinat_2_selector_2_valors_anys = '" . $grafic_combinat_2_selector_2_valors_anys .  
                "',grafic_combinat_2_selector_2_valors_anys_addicional = '" . $grafic_combinat_2_selector_2_valors_anys_addicional .  
                "',grafic_combinat_2_selector_3_titol = '" . $grafic_combinat_2_selector_3_titol .  
                "',grafic_combinat_2_selector_3_noms_series = '" . $grafic_combinat_2_selector_3_noms_series .  
                "',grafic_combinat_2_selector_3_series_noves = '" . $grafic_combinat_2_selector_3_series_noves .  
                "',grafic_combinat_2_selector_3_noms_series_3 = '" . $grafic_combinat_2_selector_3_noms_series_3 .  
                "',grafic_combinat_2_selector_3_valors_mesos = '" . $grafic_combinat_2_selector_3_valors_mesos .  
                "',grafic_combinat_2_selector_3_valors_trimestres = '" . $grafic_combinat_2_selector_3_valors_trimestres .  
                "',grafic_combinat_2_selector_3_valors_anys = '" . $grafic_combinat_2_selector_3_valors_anys .  
                "',grafic_combinat_2_selector_3_valors_anys_addicional = '" . $grafic_combinat_2_selector_3_valors_anys_addicional .  
                "',grafic_combinat_2_files = '" . $grafic_combinat_2_files .  
                "',grafic_combinat_2_columnes = '" . $grafic_combinat_2_columnes .  
                "',grafic_combinat_2_posicio_x = '" . $grafic_combinat_2_posicio_x .  
                "',grafic_combinat_2_posicio_y = '" . $grafic_combinat_2_posicio_y .  
                "',grafic_combinat_3_titol = '" . $grafic_combinat_3_titol .  
                "',grafic_combinat_3_camp_temporal = '" . $grafic_combinat_3_camp_temporal .  
                "',grafic_combinat_3_any_inici = '" . $grafic_combinat_3_any_inici .  
                "',grafic_combinat_3_tipus_de_valor = '" . $grafic_combinat_3_tipus_de_valor .  
                "',grafic_combinat_3_valor_max = '" . $grafic_combinat_3_valor_max .  
                "',grafic_combinat_3_valor_min = '" . $grafic_combinat_3_valor_min .  
                "',grafic_combinat_3_valor_escala = '" . $grafic_combinat_3_valor_escala .  
                "',grafic_combinat_3_eix_x = '" . $grafic_combinat_3_eix_x .  
                "',grafic_combinat_3_etiqueta_integrada = '" . $grafic_combinat_3_etiqueta_integrada .  
                "',grafic_combinat_3_tipus = '" . $grafic_combinat_3_tipus .  
                "',grafic_combinat_3_nom_valors_linia = '" . $grafic_combinat_3_nom_valors_linia .  
                "',grafic_combinat_3_tipus_trimestres = '" . $grafic_combinat_3_tipus_trimestres .  
                "',grafic_combinat_3_nom_valors_linia_trimestres = '" . $grafic_combinat_3_nom_valors_linia_trimestres .  
                "',grafic_combinat_3_tipus_anys = '" . $grafic_combinat_3_tipus_anys .  
                "',grafic_combinat_3_nom_valors_linia_anys = '" . $grafic_combinat_3_nom_valors_linia_anys .  
                "',grafic_combinat_3_llegenda = '" . $grafic_combinat_3_llegenda .  
                "',grafic_combinat_3_colors = '" . $grafic_combinat_3_colors .  
                "',grafic_combinat_3_titol_eix_x = '" . $grafic_combinat_3_titol_eix_x .  
                "',grafic_combinat_3_titol_eix_y = '" . $grafic_combinat_3_titol_eix_y .  
                "',grafic_combinat_3_nom_categories = '" . $grafic_combinat_3_nom_categories .  
                "',grafic_combinat_3_nom_categories_trimestres = '" . $grafic_combinat_3_nom_categories_trimestres .  
                "',grafic_combinat_3_nom_categories_anys = '" . $grafic_combinat_3_nom_categories_anys .  
                "',grafic_combinat_3_nom_series = '" . $grafic_combinat_3_nom_series .  
                "',grafic_combinat_3_serie_1 = '" . $grafic_combinat_3_serie_1 .  
                "',grafic_combinat_3_serie_1_trimestres = '" . $grafic_combinat_3_serie_1_trimestres .  
                "',grafic_combinat_3_serie_1_anys = '" . $grafic_combinat_3_serie_1_anys .  
                "',grafic_combinat_3_serie_1_anys_addicional = '" . $grafic_combinat_3_serie_1_anys_addicional .  
                "',grafic_combinat_3_serie_1_tipus_de_valor = '" . $grafic_combinat_3_serie_1_tipus_de_valor .  
                "',grafic_combinat_3_serie_2 = '" . $grafic_combinat_3_serie_2 .  
                "',grafic_combinat_3_serie_2_trimestres = '" . $grafic_combinat_3_serie_2_trimestres .  
                "',grafic_combinat_3_serie_2_anys = '" . $grafic_combinat_3_serie_2_anys .  
                "',grafic_combinat_3_serie_2_anys_addicional = '" . $grafic_combinat_3_serie_2_anys_addicional .  
                "',grafic_combinat_3_serie_2_tipus_de_valor = '" . $grafic_combinat_3_serie_2_tipus_de_valor .  
                "',grafic_combinat_3_serie_3 = '" . $grafic_combinat_3_serie_3 .  
                "',grafic_combinat_3_serie_3_trimestres = '" . $grafic_combinat_3_serie_3_trimestres .  
                "',grafic_combinat_3_serie_3_anys = '" . $grafic_combinat_3_serie_3_anys .  
                "',grafic_combinat_3_serie_3_anys_addicional = '" . $grafic_combinat_3_serie_3_anys_addicional .  
                "',grafic_combinat_3_serie_3_tipus_de_valor = '" . $grafic_combinat_3_serie_3_tipus_de_valor .  
                "',grafic_combinat_3_serie_4 = '" . $grafic_combinat_3_serie_4 .  
                "',grafic_combinat_3_serie_4_trimestres = '" . $grafic_combinat_3_serie_4_trimestres .  
                "',grafic_combinat_3_serie_4_anys = '" . $grafic_combinat_3_serie_4_anys .  
                "',grafic_combinat_3_serie_4_anys_addicional = '" . $grafic_combinat_3_serie_4_anys_addicional .  
                "',grafic_combinat_3_serie_4_tipus_de_valor = '" . $grafic_combinat_3_serie_4_tipus_de_valor .  
                "',grafic_combinat_3_serie_5 = '" . $grafic_combinat_3_serie_5 .  
                "',grafic_combinat_3_serie_5_trimestres = '" . $grafic_combinat_3_serie_5_trimestres .  
                "',grafic_combinat_3_serie_5_anys = '" . $grafic_combinat_3_serie_5_anys .  
                "',grafic_combinat_3_serie_5_anys_addicional = '" . $grafic_combinat_3_serie_5_anys_addicional .  
                "',grafic_combinat_3_serie_5_tipus_de_valor = '" . $grafic_combinat_3_serie_5_tipus_de_valor .  
                "',grafic_combinat_3_ajuda = '" . $grafic_combinat_3_ajuda .  
                "',grafic_combinat_3_selector_1_titol = '" . $grafic_combinat_3_selector_1_titol .  
                "',grafic_combinat_3_selector_1_anidat = '" . $grafic_combinat_3_selector_1_anidat .  
                "',grafic_combinat_3_selector_1_noms_series = '" . $grafic_combinat_3_selector_1_noms_series .  
                "',grafic_combinat_3_selector_1_noms_series_1 = '" . $grafic_combinat_3_selector_1_noms_series_1 .  
                "',grafic_combinat_3_selector_1_valors_mesos = '" . $grafic_combinat_3_selector_1_valors_mesos .  
                "',grafic_combinat_3_selector_1_valors_trimestres = '" . $grafic_combinat_3_selector_1_valors_trimestres .  
                "',grafic_combinat_3_selector_1_valors_anys = '" . $grafic_combinat_3_selector_1_valors_anys .  
                "',grafic_combinat_3_selector_1_valors_anys_addicional = '" . $grafic_combinat_3_selector_1_valors_anys_addicional .  
                "',grafic_combinat_3_selector_2_titol = '" . $grafic_combinat_3_selector_2_titol .  
                "',grafic_combinat_3_selector_2_noms_series = '" . $grafic_combinat_3_selector_2_noms_series .  
                "',grafic_combinat_3_selector_2_series_noves = '" . $grafic_combinat_3_selector_2_series_noves .  
                "',grafic_combinat_3_selector_2_noms_series_2 = '" . $grafic_combinat_3_selector_2_noms_series_2 .  
                "',grafic_combinat_3_selector_2_valors_mesos = '" . $grafic_combinat_3_selector_2_valors_mesos .  
                "',grafic_combinat_3_selector_2_valors_trimestres = '" . $grafic_combinat_3_selector_2_valors_trimestres .  
                "',grafic_combinat_3_selector_2_valors_anys = '" . $grafic_combinat_3_selector_2_valors_anys .  
                "',grafic_combinat_3_selector_2_valors_anys_addicional = '" . $grafic_combinat_3_selector_2_valors_anys_addicional .  
                "',grafic_combinat_3_selector_3_titol = '" . $grafic_combinat_3_selector_3_titol .  
                "',grafic_combinat_3_selector_3_noms_series = '" . $grafic_combinat_3_selector_3_noms_series .  
                "',grafic_combinat_3_selector_3_series_noves = '" . $grafic_combinat_3_selector_3_series_noves .  
                "',grafic_combinat_3_selector_3_noms_series_3 = '" . $grafic_combinat_3_selector_3_noms_series_3 .  
                "',grafic_combinat_3_selector_3_valors_mesos = '" . $grafic_combinat_3_selector_3_valors_mesos .  
                "',grafic_combinat_3_selector_3_valors_trimestres = '" . $grafic_combinat_3_selector_3_valors_trimestres .  
                "',grafic_combinat_3_selector_3_valors_anys = '" . $grafic_combinat_3_selector_3_valors_anys .  
                "',grafic_combinat_3_selector_3_valors_anys_addicional = '" . $grafic_combinat_3_selector_3_valors_anys_addicional .  
                "',grafic_combinat_3_files = '" . $grafic_combinat_3_files .  
                "',grafic_combinat_3_columnes = '" . $grafic_combinat_3_columnes .  
                "',grafic_combinat_3_posicio_x = '" . $grafic_combinat_3_posicio_x .  
                "',grafic_combinat_3_posicio_y = '" . $grafic_combinat_3_posicio_y .  
                "',grafic_rosa_titol = '" . $grafic_rosa_titol .  
                "',grafic_rosa_ajuda = '" . $grafic_rosa_ajuda .  
                "',grafic_rosa_files = '" . $grafic_rosa_files .  
                "',grafic_rosa_columnes = '" . $grafic_rosa_columnes .  
                "',grafic_rosa_posicio_x = '" . $grafic_rosa_posicio_x .  
                "',grafic_rosa_posicio_y = '" . $grafic_rosa_posicio_y .  
                "',mapa_titol = '" . $mapa_titol .  
                "',mapa_europa_illes = '" . $mapa_europa_illes .  
                "',mapa_zoom = '" . $mapa_zoom .  
            // "',mapa_tipus = '" . $mapa_tipus .  
            // "',mapa_mapes = '" . $mapa_mapes .  
                "',mapa_ajuda = '" . $mapa_ajuda .  
                "',mapa_selector_1_titol = '" . $mapa_selector_1_titol .  
                "',mapa_selector_1_columna_bd = '" . $mapa_selector_1_columna_bd .  
                "',mapa_selector_1_noms_opcions = '" . $mapa_selector_1_noms_opcions .  
                "',mapa_selector_1_valors_opcions = '" . $mapa_selector_1_valors_opcions .  
                "',mapa_selector_2_titol = '" . $mapa_selector_2_titol .  
                "',mapa_selector_2_columna_bd = '" . $mapa_selector_2_columna_bd .  
                "',mapa_selector_2_noms_opcions = '" . $mapa_selector_2_noms_opcions .  
                "',mapa_selector_2_valors_opcions = '" . $mapa_selector_2_valors_opcions .  
                "',mapa_selector_3_titol = '" . $mapa_selector_3_titol .  
                "',mapa_selector_3_columna_bd = '" . $mapa_selector_3_columna_bd .  
                "',mapa_selector_3_noms_opcions = '" . $mapa_selector_3_noms_opcions .  
                "',mapa_selector_3_valors_opcions = '" . $mapa_selector_3_valors_opcions .  
                "',mapa_files = '" . $mapa_files .  
                "',mapa_columnes = '" . $mapa_columnes .  
                "',mapa_x = '" . $mapa_x .  
                "',mapa_y = '" . $mapa_y . "' 
            WHERE id= " . $id;

            //echo $query;
            $sql_update = mysqli_query($mysqli , $query);

            if ($sql_update) $missatge="El factor crític <b>". $id . " · " . $article_title . "</b> s'ha actualitzat correctament.";
            else $missatge = "El factor crític <b>". $id . " · " . $article_title . "</b> no s'ha actualitzat correctament. Error: " . mysqli_error($mysqli) ;
        }

        $rownumber++;
    
    }

    fclose($file);
}    

?>


<!DOCTYPE html>
<head>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<title>i|monitor - Fundaci&oacute; IMPULSA BALEARS</title>
<link href="source/media/bootstrap/css/bootstrap.css" rel="stylesheet">
<link href="source/media/bootstrap/css/bootstrap-responsive.css" rel="stylesheet">

<link href="source/media/datetimepicker/css/bootstrap-datetimepicker.min.css" rel="stylesheet">
<link href="source/media/css/style.css" rel="stylesheet">

<link href="source/media/tagmanager/bootstrap-tagmanager.css" rel="stylesheet">
<link href="source/media/select2/select2.css" rel="stylesheet">

<script src="source/media/js/jquery-1.8.2.min.js"></script>
<script src="source/media/bootstrap/js/bootstrap.js"></script>
<script src="source/media/ckeditor/ckeditor.js"></script>

<script
	src="source/media/datetimepicker/js/bootstrap-datetimepicker.min.js"></script>
<script src="source/media/tagmanager/bootstrap-tagmanager.js"></script>
<script src="source/media/select2/select2.js"></script>

<script type="text/javascript" src="source/media/fancybox/jquery.mousewheel-3.0.4.pack.js"></script>
<script type="text/javascript" src="source/media/fancybox/jquery.fancybox-1.3.4.pack.js"></script>
<link rel="stylesheet" type="text/css" href="source/media/fancybox/jquery.fancybox-1.3.4.css" media="screen" />
<link rel="stylesheet" type="text/css" href="//fonts.googleapis.com/css?family=Raleway" />
<style>
body {
	padding-top: 60px;
	padding-bottom: 60px;
	font-family: "Raleway","Helvetica Neue", Helvetica, Arial, sans-serif;
}

.imatge_plantilla {
position: fixed;
top: 0;
right: 0;
z-index: 9500;
cursor: pointer;
width: 300px;
margin-top:60px;
margin-right:10px;
border-radius:5px;
border:1px solid #444;
}
button:focus {outline:0;}
.btn-default{
opacity: 0.2;
filter: alpha(opacity=20); /* For IE8 and earlier */
}
.btn-info {
background-color: #ffa101;
background-image: -webkit-linear-gradient(top,#ffa101,#ffa101);
}
.btn-info:hover {
background-color: #444;
background-image: -webkit-linear-gradient(top,#444,#444);
}
table{
border:0px;
}

.table-bordered>tbody>tr>td, .table-bordered>tfoot>tr>td, .table-bordered>thead>tr>td, .table-bordered>tbody>tr>th, .table-bordered>tfoot>tr>th, .table-bordered>thead>tr>th {
border-bottom:1px solid #efefef;
border-left:0px;
border-right:0px;
border-top:0px;
}

.table-striped tbody>tr>td{
vertical-align:middle;
}

.btn{
border:0px;
}
hr{
display:none;
}

#camps_cercle_valor, #camps_cercle_valor_1, #camps_cercle_valor_2, #camps_text_hor, #camps_taula_1, #camps_taula_2, #camps_accelerador_1, #camps_accelerador_2, #camps_accelerador_3, #camps_grafic_linia, #camps_grafic_linia_2, #camps_formatge, #camps_combinat, #camps_combinat_2_2_pare, #camps_combinat_3_2_pare, #camps_candeles, #camps_rosa, #camps_dispersio, #camps_collocacio, #camps_mapa, #camps_donut {
    background: #f5f5f5;
	padding-left:10px;
	padding-right:10px;
    border-radius: 5px;
}

img{
border-radius:5px;
border: 1px solid #444;
}

button{
margin-top:10px;
font-family: "Raleway","Helvetica Neue", Helvetica, Arial, sans-serif;
}

.modal-body {
max-height: 880px;
}
.modal.fade.in {
top: 3px;
left: 283px;

}
select,input,p {
font-family: "Raleway","Helvetica Neue", Helvetica, Arial, sans-serif;
	
}
</style>
</head>
  <body>
  <div class="modal fade" id="modal_dash" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="width:1140px; height:0px; display:none">
  <div class="modal-dialog" style="width:1132px; height:900px; background:#fff;">
    <div class="modal-content" style="background:#fff;">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true" style="margin-right: 4px;margin-top: 0px;">&times;</button>
      <div class="modal-body" style="height:900px; background:#fff; overflow:hidden">
          <iframe id="contingut_dash" name="contingut_dash" src="" width="1098" height="880" frameborder="0" allowtransparency="true" style="background:#fff" scrolling="no" style="overflow-x:hidden;  overflow-Y:hidden;" seamless="seamless"></iframe>  
      </div>
    </div>
  </div>
</div>

<div class="navbar navbar-inverse navbar-fixed-top">
	<div class="navbar-inner">
		<div class="container">
			<button type="button" class="btn btn-navbar" data-toggle="collapse"
				data-target=".nav-collapse">
				<span class="icon-bar"></span> <span class="icon-bar"></span> <span
					class="icon-bar"></span>			</button>
			
			<div class="nav-collapse collapse">
				<ul class="nav">
					<li><a href="example_01.php">Canals</a></li>
					<li><a href="example_02_change_theme.php">Factors cr&iacute;tics</a></li>
					<li class="active"><a href="update_fc.php">Importació csv</a></li>
                    <li><a href="../login/logout.php">Sortir de l'aplicaci&oacute;</a> </li>
				</ul>
			</div>
			<!--/.nav-collapse -->
		</div>
        
  </div>
    <div style="float:right; margin-right:20px; margin-top:-30px; color:#ffa101"><?php if($_SESSION['email']=='carlescanals@impulsabalears.org'){
		echo 'Carles Canals';
	}else if($_SESSION['email']=='ainaripoll@impulsabalears.org'){
		echo 'Aina Ripoll';
	}else if($_SESSION['email']=='alejandrocampos@impulsabalears.org'){
		echo 'Alejandro Campos';
	}else if($_SESSION['email']=='cosmegarcias@impulsabalears.org'){
		echo 'Cosme Garcias';
	}else if($_SESSION['email']=='rebeccaalemany@impulsabalears.org'){
		echo 'Rebecca Alemany';
	}else if($_SESSION['email']=='antoniriera@impulsabalears.org'){
		echo 'Antoni Riera';
	}else if($_SESSION['email']=='estherdols@impulsabalears.org') {
		echo 'Esther Dols';
	}else if($_SESSION['email']=='aubamorey@impulsabalears.org') {
		echo 'Auba Morey';
	}else if($_SESSION['email']=='lenacanellas@impulsabalears.org') {
		echo 'Lena Cañellas';
	}
		?></div>
</div>

<div class="container well" style="width:1100px; background-color:#fff;">
  <h2>Carrega arxiu CSV del Factor crític a actualitzar</h2>
  <form action='update_fc.php' method='post' enctype="multipart/form-data">
   Importar arxiu : <input type='file' name='sel_file' size='20'>
   <input type='submit' name='submit' value='submit'>
  </form>
  

    <div><?php echo $missatge; ?></div>
</div>
 </body>
</html>