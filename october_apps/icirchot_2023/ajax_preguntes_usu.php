<?php 
include('dades_form_usu.php');
$pregunta = $_POST['pregunta'];
$denominacio = $_POST['denominacio'];
switch ($pregunta) {
		/** BB1 **/
	case 'bb1_p1':
		$bb1_p1_1 = floatval($_POST['bb1_p1_1']);
		$bb1_p1_2 = floatval($_POST['bb1_p1_2']);
		$bb1_p1_3 = floatval($_POST['bb1_p1_3']);
		if ($id_form!=""){ // -->  UPDATE
			$query_update=mysqli_query($mysqli,"UPDATE icirchot_form_usu SET bb1_p1_1 = ".$bb1_p1_1.", bb1_p1_2 = ".$bb1_p1_2.", bb1_p1_3 = ".$bb1_p1_3." WHERE tipus=1 AND id_form = " . $id_form);
			if ($query_update) echo "ok";
			else echo "ko";
		}else{ // --> INSERT
			
			$last_id = mysqli_query($mysqli,"select max(id_form) as id from icirchot_form_usu");
			$id_form=1;
			if (mysqli_num_rows($last_id)>0) {
				$last_id_fetch=  mysqli_fetch_assoc($last_id);
				$id_form = $last_id_fetch["id"]+1;
			}
			$query_insert = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu (nom_companyia, id_form, id_usuari, tipus, bb1_p1_1, bb1_p1_2, bb1_p1_3, accept_terms, date_form)
												   VALUES ('".$denominacio."', ".$id_form.",".$usu_joomla.", 1, ".$bb1_p1_1.", ".$bb1_p1_2.", ".$bb1_p1_3.", ".$terms.", NOW())");
			if ($query_insert) echo "ok";
			else echo "ko";
		}
		break;
	case 'bb1_p2':
		$bb1_p2_1 = floatval($_POST['bb1_p2_1']);
		$bb1_p2_2 = floatval($_POST['bb1_p2_2']);
		$bb1_p2_3 = floatval($_POST['bb1_p2_3']);
		$ids = explode(',',$_POST["ids"]);
		$bb1_p2_1h = explode(',',$_POST["bb1_p2_1h"]);
		$bb1_p2_2h = explode(',',$_POST["bb1_p2_2h"]);
		$bb1_p2_3h = explode(',',$_POST["bb1_p2_3h"]);
		if ($id_form!=""){ // -->  UPDATE
			$query_update=mysqli_query($mysqli,"UPDATE icirchot_form_usu SET bb1_p2_1 = ".$bb1_p2_1.", bb1_p2_2 = ".$bb1_p2_2.", bb1_p2_3 = ".$bb1_p2_3." WHERE tipus=1 AND id_form = " . $id_form);
			
			if ($query_update){

				/**** DESAGREGACIÓ PER ESTABLIMENT *****/
				for ($i=0; $i<count($ids); $i++) {
					$query_est = mysqli_query($mysqli, "SELECT * FROM icirchot_form_usu WHERE id_form = " . $id_form . " AND tipus = 2 AND id_establiment = " . $ids[$i]);
					if (mysqli_num_rows($query_est)>0) {	//UPDATE
						$query_qest = mysqli_query($mysqli, "UPDATE icirchot_form_usu SET bb1_p2_1 = ".(empty($bb1_p2_1h[$i]) ? 'NULL' : $bb1_p2_1h[$i]).",
												bb1_p2_2 = ".(empty($bb1_p2_2h[$i]) ? 'NULL' : $bb1_p2_2h[$i]).",
												bb1_p2_3 = ".(empty($bb1_p2_3h[$i]) ? 'NULL' : $bb1_p2_3h[$i])."
												WHERE id_form = " . $id_form . " AND tipus = 2 AND id_establiment = " . $ids[$i]);
					}else{	//INSERT

						$query_quest = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu (nom_companyia, id_form, id_usuari, id_establiment, tipus, bb1_p2_1,bb1_p2_2,bb1_p2_3) VALUES 
												(".$id_form.", ".$usu_joomla.", ".$ids[$i].", 2, ".(empty($bb1_p2_1h[$i]) ? 'NULL' : $bb1_p2_1h[$i]).",".(empty($bb1_p2_2h[$i]) ? 'NULL' : $bb1_p2_2h[$i]).", ".(empty($bb1_p2_2h[$i]) ? 'NULL' : $bb1_p2_3h[$i]).")");					
					}
				}
				echo "ok";
			}else echo "ko";
		}else{ // --> INSERT
			
			$last_id = mysqli_query($mysqli,"select max(id_form) as id from icirchot_form_usu");
			$id_form=1;
			if (mysqli_num_rows($last_id)>0) {
				$last_id_fetch=  mysqli_fetch_assoc($last_id);
				$id_form = $last_id_fetch["id"]+1;
			}
			$query_insert = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu (nom_companyia, id_form, id_usuari, tipus, bb1_p2_1, bb1_p2_2, bb1_p2_3, accept_terms, date_form)
												   VALUES ('".$denominacio."', ".$id_form.",".$usu_joomla.", 1, ".$bb1_p2_1.", ".$bb1_p2_2.", ".$bb1_p2_3.", ".$terms.", NOW())");
			if ($query_insert) {
				$last_id = mysqli_insert_id($mysqli);
				for ($i=0; $i<count($ids); $i++) {//INSERT

					$query_quest = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu (nom_companyia, id_form, id_usuari, id_establiment, tipus, bb1_p2_1,bb1_p2_2,bb1_p2_3) VALUES 
											(".$last_id.", ".$usu_joomla.", ".$ids[$i].", 2, ".(empty($bb1_p2_1h[$i]) ? 'NULL' : $bb1_p2_1h[$i]).",".(empty($bb1_p2_2h[$i]) ? 'NULL' : $bb1_p2_2h[$i]).", ".(empty($bb1_p2_3h[$i]) ? 'NULL' : $bb1_p2_3h[$i]).")");					
				}
				
				echo "ok";
			}
			else echo "ko";
		}
		break;
	case 'bb1_p3':
		$bb1_p3_1 = $_POST['bb1_p3_1'];
		$bb1_p3_2 = $_POST['bb1_p3_2'];
		$bb1_p3_3 = $_POST['bb1_p3_3'];
		$bb1_p3_4 = $_POST['bb1_p3_4'];
		$bb1_p3_5 = $_POST['bb1_p3_5'];
		if ($id_form!=""){ // -->  UPDATE
			$query_update=mysqli_query($mysqli,"UPDATE icirchot_form_usu SET bb1_p3_1 = ".$bb1_p3_1.", bb1_p3_2 = ".$bb1_p3_2.", bb1_p3_3 = ".$bb1_p3_3.", bb1_p3_4 = ".$bb1_p3_4.", bb1_p3_5 = ".$bb1_p3_5." WHERE tipus=1 AND id_form = " . $id_form);
			if ($query_update) echo "ok";
			else echo "ko";
		}else{ // --> INSERT
			
			$last_id = mysqli_query($mysqli,"select max(id_form) as id from icirchot_form_usu");
			$id_form=1;
			if (mysqli_num_rows($last_id)>0) {
				$last_id_fetch=  mysqli_fetch_assoc($last_id);
				$id_form = $last_id_fetch["id"]+1;
			}
			$query_insert = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu (nom_companyia, id_form, id_usuari, tipus, bb1_p3_1, bb1_p3_2, bb1_p3_3, bb1_p3_4, bb1_p3_5, accept_terms, date_form)
												   VALUES ('".$denominacio."', ".$id_form.",".$usu_joomla.", 1, ".$bb1_p3_1.", ".$bb1_p3_2.", ".$bb1_p3_3.", ".$bb1_p3_4.", ".$bb1_p3_5.", ".$terms.", NOW())");
			if ($query_insert) echo "ok";
			else echo "ko";
		}
		break;
	case 'bb1_p4':
		$bb1_p4_1 = $_POST['bb1_p4_1'];
		$bb1_p4_2 = $_POST['bb1_p4_2'];
		$bb1_p4_3 = $_POST['bb1_p4_3'];
		$bb1_p4_4 = $_POST['bb1_p4_4'];
		$bb1_p4_5 = $_POST['bb1_p4_5'];
		if ($id_form!=""){ // -->  UPDATE
			$query_update=mysqli_query($mysqli,"UPDATE icirchot_form_usu SET bb1_p4_1 = ".$bb1_p4_1.", bb1_p4_2 = ".$bb1_p4_2.", bb1_p4_3 = ".$bb1_p4_3.", bb1_p4_4 = ".$bb1_p4_4.", bb1_p4_5 = ".$bb1_p4_5." WHERE tipus=1 AND id_form = " . $id_form);
			if ($query_update) echo "ok";
			else echo "ko";
		}else{ // --> INSERT
			
			$last_id = mysqli_query($mysqli,"select max(id_form) as id from icirchot_form_usu");
			$id_form=1;
			if (mysqli_num_rows($last_id)>0) {
				$last_id_fetch=  mysqli_fetch_assoc($last_id);
				$id_form = $last_id_fetch["id"]+1;
			}
			$query_insert = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu (nom_companyia, id_form, id_usuari, tipus, bb1_p4_1, bb1_p4_2, bb1_p4_3, bb1_p4_4, bb1_p4_5, accept_terms, date_form)
												   VALUES ('".$denominacio."', ".$id_form.",".$usu_joomla.", 1, ".$bb1_p4_1.", ".$bb1_p4_2.", ".$bb1_p4_3.", ".$bb1_p4_4.", ".$bb1_p4_5.", ".$terms.", NOW())");
			if ($query_insert) echo "ok";
			else echo "ko";
		}
		break;
	case 'bb1_p5':
		$bb1_p5_1 = $_POST['bb1_p5_1'];
		if ($id_form!=""){ // -->  UPDATE
			$query_update=mysqli_query($mysqli,"UPDATE icirchot_form_usu SET bb1_p5_1 = ".$bb1_p5_1." WHERE tipus=1 AND id_form = " . $id_form);
			if ($query_update) echo "ok";
			else echo "ko";
		}else{ // --> INSERT
			
			$last_id = mysqli_query($mysqli,"select max(id_form) as id from icirchot_form_usu");
			$id_form=1;
			if (mysqli_num_rows($last_id)>0) {
				$last_id_fetch=  mysqli_fetch_assoc($last_id);
				$id_form = $last_id_fetch["id"]+1;
			}
			$query_insert = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu (nom_companyia, id_form, id_usuari, tipus, bb1_p5_1, accept_terms, date_form)
												   VALUES ('".$denominacio."', ".$id_form.",".$usu_joomla.", 1, ".$bb1_p5_1.", ".$terms.", NOW())");
			if ($query_insert) echo "ok";
			else echo "ko";
		}
		break;
	case 'bb1_p6':
		$bb1_p6_1 = $_POST['bb1_p6_1'];
		$bb1_p6_2 = $_POST['bb1_p6_2'];
		$bb1_p6_3 = $_POST['bb1_p6_3'];
		$bb1_p6_4 = $_POST['bb1_p6_4'];
		$bb1_p6_5 = $_POST['bb1_p6_5'];
		$bb1_p6_6 = $_POST['bb1_p6_6'];
		$bb1_p6_7 = $_POST['bb1_p6_7'];
		$ids = explode(',',$_POST["ids"]);
		$bb1_p6_1h = explode(',',$_POST["bb1_p6_1h"]);
		$bb1_p6_2h = explode(',',$_POST["bb1_p6_2h"]);
		$bb1_p6_3h = explode(',',$_POST["bb1_p6_3h"]);
		$bb1_p6_4h = explode(',',$_POST["bb1_p6_4h"]);
		$bb1_p6_5h = explode(',',$_POST["bb1_p6_5h"]);
		$bb1_p6_6h = explode(',',$_POST["bb1_p6_6h"]);
		$bb1_p6_7h = explode(',',$_POST["bb1_p6_7h"]);
		if ($id_form!=""){ // -->  UPDATE
			$query_update=mysqli_query($mysqli,"UPDATE icirchot_form_usu SET bb1_p6_1 = ".$bb1_p6_1.", bb1_p6_2 = ".$bb1_p6_2.", bb1_p6_3 = ".$bb1_p6_3.", bb1_p6_4 = ".$bb1_p6_4.", bb1_p6_5 = ".$bb1_p6_5.", bb1_p6_6 = ".$bb1_p6_6.", bb1_p6_7 = ".$bb1_p6_7." WHERE tipus=1 AND id_form = " . $id_form);
			if ($query_update) {
				/**** DESAGREGACIÓ PER ESTABLIMENT *****/
				for ($i=0; $i<count($ids); $i++) {
					$query_est = mysqli_query($mysqli, "SELECT * FROM icirchot_form_usu WHERE id_form = " . $id_form . " AND tipus = 2 AND id_establiment = " . $ids[$i]);
					if (mysqli_num_rows($query_est)>0) {	//UPDATE
						$query_qest = mysqli_query($mysqli, "UPDATE icirchot_form_usu SET bb1_p6_1 = ".($bb1_p6_1h[$i]=="-1" ? 'NULL' : $bb1_p6_1h[$i]).",
												bb1_p6_2 = ".($bb1_p6_2h[$i]=="-1" ? 'NULL' : $bb1_p6_2h[$i]).",
												bb1_p6_3 = ".($bb1_p6_3h[$i]=="-1" ? 'NULL' : $bb1_p6_3h[$i]).",
												bb1_p6_4 = ".($bb1_p6_4h[$i]=="-1" ? 'NULL' : $bb1_p6_4h[$i]).",
												bb1_p6_5 = ".($bb1_p6_5h[$i]=="-1" ? 'NULL' : $bb1_p6_5h[$i]).",
												bb1_p6_6 = ".($bb1_p6_6h[$i]=="-1" ? 'NULL' : $bb1_p6_6h[$i]).",
												bb1_p6_7 = ".($bb1_p6_7h[$i]=="-1" ? 'NULL' : $bb1_p6_7h[$i])."
												WHERE id_form = " . $id_form . " AND tipus = 2 AND id_establiment = " . $ids[$i]);
					}else{	//INSERT

						$query_quest = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu (nom_companyia, id_form, id_usuari, id_establiment, tipus, bb1_p6_1,bb1_p6_2,bb1_p6_3,bb1_p6_4,bb1_p6_5,bb1_p6_6,bb1_p6_7) VALUES 
												(".$id_form.", ".$usu_joomla.", ".$ids[$i].", 2, ".($bb1_p6_1h[$i]=="-1" ? 'NULL' : $bb1_p6_1h[$i]).",".($bb1_p6_2h[$i]=="-1" ? 'NULL' : $bb1_p6_2h[$i]).", ".($bb1_p6_3h[$i]=="-1" ? 'NULL' : $bb1_p6_3h[$i]).", ".($bb1_p6_4h[$i]=="-1" ? 'NULL' : $bb1_p6_4h[$i]).", ".($bb1_p6_5h[$i]=="-1" ? 'NULL' : $bb1_p6_5h[$i]).", ".($bb1_p6_6h[$i]=="-1" ? 'NULL' : $bb1_p6_6h[$i]).", ".($bb1_p6_7h[$i]=="-1" ? 'NULL' : $bb1_p6_7h[$i]).")");					
					}
				}
				echo "ok";
				
			}else echo "ko";
		}else{ // --> INSERT
			
			$last_id = mysqli_query($mysqli,"select max(id_form) as id from icirchot_form_usu");
			$id_form=1;
			if (mysqli_num_rows($last_id)>0) {
				$last_id_fetch=  mysqli_fetch_assoc($last_id);
				$id_form = $last_id_fetch["id"]+1;
			}
			$query_insert = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu (nom_companyia, id_form, id_usuari, tipus, bb1_p6_1, bb1_p6_2, bb1_p6_3, bb1_p6_4, bb1_p6_5, bb1_p6_6, bb1_p6_7, accept_terms, date_form)
												   VALUES ('".$denominacio."', ".$id_form.",".$usu_joomla.", 1, ".$bb1_p6_1.", ".$bb1_p6_2.", ".$bb1_p6_3.", ".$bb1_p6_4.", ".$bb1_p6_5.", ".$bb1_p6_6.", ".$bb1_p6_7.", ".$terms.", NOW())");
			$last_id = mysqli_insert_id($mysqli);
			if ($query_insert) {
				/**** DESAGREGACIÓ PER ESTABLIMENT *****/
				for ($i=0; $i<count($ids); $i++) {
					$query_est = mysqli_query($mysqli, "SELECT * FROM icirchot_form_usu WHERE id_form = " . $id_form . " AND tipus = 2 AND id_establiment = " . $ids[$i]);
					//INSERT
					$query_quest = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu (nom_companyia, id_form, id_usuari, id_establiment, tipus, bb1_p6_1,bb1_p6_2,bb1_p6_3,bb1_p6_4,bb1_p6_5,bb1_p6_6,bb1_p6_7) VALUES 
											(".$last_id.", ".$usu_joomla.", ".$ids[$i].", 2, ".($bb1_p6_1h[$i]=="-1" ? 'NULL' : $bb1_p6_1h[$i]).",".($bb1_p6_2h[$i]=="-1" ? 'NULL' : $bb1_p6_2h[$i]).", ".($bb1_p6_3h[$i]=="-1" ? 'NULL' : $bb1_p6_3h[$i]).", ".($bb1_p6_4h[$i]=="-1" ? 'NULL' : $bb1_p6_4h[$i]).", ".($bb1_p6_5h[$i]=="-1" ? 'NULL' : $bb1_p6_5h[$i]).", ".($bb1_p6_6h[$i]=="-1" ? 'NULL' : $bb1_p6_6h[$i]).", ".($bb1_p6_7h[$i]=="-1" ? 'NULL' : $bb1_p6_7h[$i]).")");					
				}
				echo "ok";
			}else echo "ko";
		}
		break;
	case 'bb1_p7':
		$bb1_p7_1 = $_POST['bb1_p7_1'];
		if ($id_form!=""){ // -->  UPDATE
			$query_update=mysqli_query($mysqli,"UPDATE icirchot_form_usu SET bb1_p7_1 = ".$bb1_p7_1." WHERE tipus=1 AND id_form = " . $id_form);
			if ($query_update) echo "ok";
			else echo "ko";
		}else{ // --> INSERT
			
			$last_id = mysqli_query($mysqli,"select max(id_form) as id from icirchot_form_usu");
			$id_form=1;
			if (mysqli_num_rows($last_id)>0) {
				$last_id_fetch=  mysqli_fetch_assoc($last_id);
				$id_form = $last_id_fetch["id"]+1;
			}
			$query_insert = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu (nom_companyia, id_form, id_usuari, tipus, bb1_p7_1, accept_terms, date_form)
												   VALUES ('".$denominacio."', ".$id_form.",".$usu_joomla.", 1, ".$bb1_p7_1.", ".$terms.", NOW())");
			if ($query_insert) echo "ok";
			else echo "ko";
		}
		break;
	case 'bb1_p8':
		$bb1_p8_1 = $_POST['bb1_p8_1'];
		$bb1_p8_2 = $_POST['bb1_p8_2'];
		$bb1_p8_3 = $_POST['bb1_p8_3'];
		$bb1_p8_4 = $_POST['bb1_p8_4'];
		$bb1_p8_5 = $_POST['bb1_p8_5'];
		$bb1_p8_6 = $_POST['bb1_p8_6'];
		if ($id_form!=""){ // -->  UPDATE
			$query_update=mysqli_query($mysqli,"UPDATE icirchot_form_usu SET bb1_p8_1 = ".$bb1_p8_1.", bb1_p8_2 = ".$bb1_p8_2.", bb1_p8_3 = ".$bb1_p8_3.", bb1_p8_4 = ".$bb1_p8_4.", bb1_p8_5 = ".$bb1_p8_5.", bb1_p8_6 = ".$bb1_p8_6." WHERE tipus=1 AND id_form = " . $id_form);
			if ($query_update) echo "ok";
			else echo "ko";
		}else{ // --> INSERT
			
			$last_id = mysqli_query($mysqli,"select max(id_form) as id from icirchot_form_usu");
			$id_form=1;
			if (mysqli_num_rows($last_id)>0) {
				$last_id_fetch=  mysqli_fetch_assoc($last_id);
				$id_form = $last_id_fetch["id"]+1;
			}
			$query_insert = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu (nom_companyia, id_form, id_usuari, tipus, bb1_p8_1, bb1_p8_2, bb1_p8_3, bb1_p8_4, bb1_p8_5, bb1_p8_6, accept_terms, date_form)
												   VALUES ('".$denominacio."', ".$id_form.",".$usu_joomla.", 1, ".$bb1_p8_1.", ".$bb1_p8_2.", ".$bb1_p8_3.", ".$bb1_p8_4.", ".$bb1_p8_5.", ".$bb1_p8_6.", ".$terms.", NOW())");
			if ($query_insert) echo "ok";
			else echo "ko";
		}
		break;
	case 'bb1_p9':
		$bb1_p9_1 = $_POST['bb1_p9_1'];
		if ($id_form!=""){ // -->  UPDATE
			$query_update=mysqli_query($mysqli,"UPDATE icirchot_form_usu SET bb1_p9_1 = ".$bb1_p9_1." WHERE tipus=1 AND id_form = " . $id_form);
			if ($query_update) echo "ok";
			else echo "ko";
		}else{ // --> INSERT
			
			$last_id = mysqli_query($mysqli,"select max(id_form) as id from icirchot_form_usu");
			$id_form=1;
			if (mysqli_num_rows($last_id)>0) {
				$last_id_fetch=  mysqli_fetch_assoc($last_id);
				$id_form = $last_id_fetch["id"]+1;
			}
			$query_insert = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu (nom_companyia, id_form, id_usuari, tipus, bb1_p9_1, accept_terms, date_form)
												   VALUES ('".$denominacio."', ".$id_form.",".$usu_joomla.", 1, ".$bb1_p9_1.", ".$terms.", NOW())");
			if ($query_insert) echo "ok";
			else echo "ko";
		}
		break;
	case 'bb1_p10':
		$bb1_p10_1 = $_POST['bb1_p10_1'];
		$bb1_p10_2 = $_POST['bb1_p10_2'];
		if ($id_form!=""){ // -->  UPDATE
			$query_update=mysqli_query($mysqli,"UPDATE icirchot_form_usu SET bb1_p10_1 = ".($bb1_p10_1=='' ? 'NULL' : $bb1_p10_1 ).",bb1_p10_2 = ".$bb1_p10_2." WHERE tipus=1 AND id_form = " . $id_form);
			if ($query_update) echo "ok";
			else echo "ko";
		}else{ // --> INSERT
			
			$last_id = mysqli_query($mysqli,"select max(id_form) as id from icirchot_form_usu");
			$id_form=1;
			if (mysqli_num_rows($last_id)>0) {
				$last_id_fetch=  mysqli_fetch_assoc($last_id);
				$id_form = $last_id_fetch["id"]+1;
			}
			$query_insert = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu (nom_companyia, id_form, id_usuari, tipus, bb1_p10_1, bb1_p10_2, accept_terms, date_form)
												   VALUES ('".$denominacio."', ".$id_form.",".$usu_joomla.", 1, ".($bb1_p10_1=='' ? 'NULL' : $bb1_p10_1 ).", ".$bb1_p10_2.", ".$terms.", NOW())");
			if ($query_insert) echo "ok";
			else echo "ko";
		}
		break;
		/** BB2 **/
	case 'bb2_p1':
		$ids = explode(',',$_POST["ids"]);
		$bb2_p1_1h = explode(',',$_POST["bb2_p1_1"]);
		$bb2_p1_2h = explode(',',$_POST["bb2_p1_2"]);
		$bb2_p1_3h = explode(',',$_POST["bb2_p1_3"]);
		$bb2_p1_4h = explode(',',$_POST["bb2_p1_4"]);
		$bb2_p1_5h = explode(',',$_POST["bb2_p1_5"]);
		$bb2_p1_6h = explode(',',$_POST["bb2_p1_6"]);
		$bb2_p1_7h = explode(',',$_POST["bb2_p1_7"]);
		$bb2_p1_8h = explode(',',$_POST["bb2_p1_8"]);

		$oks=0;
		/**** DESAGREGACIÓ PER ESTABLIMENT *****/
		for ($i=0; $i<count($ids); $i++) {
			if($id_form!=""){
				$query_est = mysqli_query($mysqli, "SELECT * FROM icirchot_form_usu WHERE id_form = " . $id_form . " AND tipus = 2 AND id_establiment = " . $ids[$i]);
				if (mysqli_num_rows($query_est)>0) {	//UPDATE
					$query_qest = mysqli_query($mysqli, "UPDATE icirchot_form_usu SET bb2_p1_1 = ".$bb2_p1_1h[$i].", bb2_p1_2 = ".$bb2_p1_2h[$i].", bb2_p1_3 = ".$bb2_p1_3h[$i].", bb2_p1_4 = ".$bb2_p1_4h[$i].", bb2_p1_5 = ".$bb2_p1_5h[$i].", bb2_p1_6 = ".$bb2_p1_6h[$i].", bb2_p1_7 = ".$bb2_p1_7h[$i].", bb2_p1_8= ".$bb2_p1_8h[$i]."
											WHERE id_form = " . $id_form . " AND tipus = 2 AND id_establiment = " . $ids[$i]);

					if ($query_qest) $oks++;
				}else{	//INSERT

					$query_qest = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu (nom_companyia, id_form, id_usuari, id_establiment, tipus, bb2_p1_1, bb2_p1_2, bb2_p1_3, bb2_p1_4, bb2_p1_5, bb2_p1_6, bb2_p1_7, bb2_p1_8) VALUES 
											(".$id_form.", ".$usu_joomla.", ".$ids[$i].", 2, ".$bb2_p1_1h[$i]." , ".$bb2_p1_2h[$i]." , ".$bb2_p1_3h[$i]." , ".$bb2_p1_4h[$i]." , ".$bb2_p1_5h[$i]." , ".$bb2_p1_6h[$i]." , ".$bb2_p1_7h[$i]." , ".$bb2_p1_8h[$i].")");	
					if ($query_qest) $oks++;
				}
			}else {
				$last_id = mysqli_query($mysqli,"select max(id_form) as id from icirchot_form_usu");
				$id_form=1;
				if (mysqli_num_rows($last_id)>0) {
					$last_id_fetch=  mysqli_fetch_assoc($last_id);
					$id_form = $last_id_fetch["id"]+1;
					$query_qest = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu (nom_companyia, id_form, id_usuari, id_establiment, tipus, bb2_p1_1, bb2_p1_2, bb2_p1_3, bb2_p1_4, bb2_p1_5, bb2_p1_6, bb2_p1_7, bb2_p1_8) VALUES 
											(".$id_form.", ".$usu_joomla.", ".$ids[$i].", 2, ".$bb2_p1_1h[$i]." , ".$bb2_p1_2h[$i]." , ".$bb2_p1_3h[$i]." , ".$bb2_p1_4h[$i]." , ".$bb2_p1_5h[$i]." , ".$bb2_p1_6h[$i]." , ".$bb2_p1_7h[$i]." , ".$bb2_p1_8h[$i].")");	
					if ($query_qest) $oks++;
				}
			}
		}
		if ($query_qest == count($ids))		echo "ok";
		else echo "ko";
		break;
	case 'bb2_p2':
		$bb2_p2_1 = $_POST['bb2_p2_1'];
		if ($id_form!=""){ // -->  UPDATE
			$query_update=mysqli_query($mysqli,"UPDATE icirchot_form_usu SET bb2_p2_1 = ".$bb2_p2_1." WHERE tipus=1 AND id_form = " . $id_form);
			if ($query_update) echo "ok";
			else echo "ko";
		}else{ // --> INSERT
			
			$last_id = mysqli_query($mysqli,"select max(id_form) as id from icirchot_form_usu");
			$id_form=1;
			if (mysqli_num_rows($last_id)>0) {
				$last_id_fetch=  mysqli_fetch_assoc($last_id);
				$id_form = $last_id_fetch["id"]+1;
			}
			$query_insert = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu (nom_companyia, id_form, id_usuari, tipus, bb2_p2_1, accept_terms, date_form)
												   VALUES ('".$denominacio."', ".$id_form.",".$usu_joomla.", 1, ".$bb2_p2_1.", ".$terms.", NOW())");
			if ($query_insert) echo "ok";
			else echo "ko";
		}
		break;
	case 'bb2_p3':
		$ids = explode(',',$_POST["ids"]);
		$bb2_p3_1h = explode(',',$_POST["bb2_p3_1h"]);
		/**** DESAGREGACIÓ PER ESTABLIMENT *****/
		for ($i=0; $i<count($ids); $i++) {
			if($id_form!=""){
				$query_est = mysqli_query($mysqli, "SELECT * FROM icirchot_form_usu WHERE id_form = " . $id_form . " AND tipus = 2 AND id_establiment = " . $ids[$i]);
				if (mysqli_num_rows($query_est)>0) {	//UPDATE
					$query_qest = mysqli_query($mysqli, "UPDATE icirchot_form_usu SET bb2_p3_2022 = ".($bb2_p3_1h[$i]=="-1" ? 'NULL' : $bb2_p3_1h[$i])."
											WHERE id_form = " . $id_form . " AND tipus = 2 AND id_establiment = " . $ids[$i]);
				}else{	//INSERT

					$query_quest = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu (nom_companyia, id_form, id_usuari, id_establiment, tipus, bb2_p3_2022) VALUES 
											(".$id_form.", ".$usu_joomla.", ".$ids[$i].", 2, ".($bb2_p3_1h[$i]=="-1" ? 'NULL' : $bb2_p3_1h[$i]).")");					
				}
			}else {
				$last_id = mysqli_query($mysqli,"select max(id_form) as id from icirchot_form_usu");
				$id_form=1;
				if (mysqli_num_rows($last_id)>0) {
					$last_id_fetch=  mysqli_fetch_assoc($last_id);
					$id_form = $last_id_fetch["id"]+1;
					$query_quest = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu (nom_companyia, id_form, id_usuari, id_establiment, tipus, bb2_p3_2022) VALUES 
											(".$id_form.", ".$usu_joomla.", ".$ids[$i].", 2, ".($bb2_p3_1h[$i]=="-1" ? 'NULL' : $bb2_p3_1h[$i]).")");	
				}
			}
		}
		echo "ok";
		break;
	case 'bb2_p4':
		$bb2_p4_1 = $_POST['bb2_p4_1'];
		if ($id_form!=""){ // -->  UPDATE
			$query_update=mysqli_query($mysqli,"UPDATE icirchot_form_usu SET bb2_p4_1 = ".$bb2_p4_1." WHERE tipus=1 AND id_form = " . $id_form);
			if ($query_update) echo "ok";
			else echo "ko";
		}else{ // --> INSERT
			
			$last_id = mysqli_query($mysqli,"select max(id_form) as id from icirchot_form_usu");
			$id_form=1;
			if (mysqli_num_rows($last_id)>0) {
				$last_id_fetch=  mysqli_fetch_assoc($last_id);
				$id_form = $last_id_fetch["id"]+1;
			}
			$query_insert = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu (nom_companyia, id_form, id_usuari, tipus, bb2_p4_1, accept_terms, date_form)
												   VALUES ('".$denominacio."', ".$id_form.",".$usu_joomla.", 1, ".$bb2_p4_1.", ".$terms.", NOW())");
			if ($query_insert) echo "ok";
			else echo "ko";
		}
		break;
	case 'bb2_p5':
		$bb2_p5_1 = $_POST['bb2_p5_1'];
		$bb2_p5_2 = $_POST['bb2_p5_2'];
		$bb2_p5_3 = $_POST['bb2_p5_3'];
		$bb2_p5_4 = $_POST['bb2_p5_4'];
		if ($id_form!=""){ // -->  UPDATE
			$query_update=mysqli_query($mysqli,"UPDATE icirchot_form_usu SET bb2_p5_1 = ".$bb2_p5_1.", bb2_p5_2 = ".$bb2_p5_2.", bb2_p5_3 = ".$bb2_p5_3.", bb2_p5_4 = ".$bb2_p5_4." WHERE tipus=1 AND id_form = " . $id_form);
			if ($query_update) echo "ok";
			else echo "ko";
		}else{ // --> INSERT
			
			$last_id = mysqli_query($mysqli,"select max(id_form) as id from icirchot_form_usu");
			$id_form=1;
			if (mysqli_num_rows($last_id)>0) {
				$last_id_fetch=  mysqli_fetch_assoc($last_id);
				$id_form = $last_id_fetch["id"]+1;
			}
			$query_insert = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu (nom_companyia, id_form, id_usuari, tipus, bb2_p5_1, bb2_p5_2, bb2_p5_3, bb2_p5_4, accept_terms, date_form)
												   VALUES ('".$denominacio."', ".$id_form.",".$usu_joomla.", 1, ".$bb2_p5_1.", ".$bb2_p5_2.", ".$bb2_p5_3.", ".$bb2_p5_4.", ".$terms.", NOW())");
			if ($query_insert) echo "ok";
			else echo "ko";
		}
		break;
	case 'bb2_p6':
		$ids = explode(',',$_POST["ids"]);
		$bb2_p6_1h = explode(',',$_POST["bb2_p6_1h"]);
		$bb2_p6_2h = explode(',',$_POST["bb2_p6_2h"]);
		$bb2_p6_3h = explode(',',$_POST["bb2_p6_3h"]);
		$oks = 0;
		/**** DESAGREGACIÓ PER ESTABLIMENT *****/
		for ($i=0; $i<count($ids); $i++) {
			if($id_form!=""){
				$query_est = mysqli_query($mysqli, "SELECT * FROM icirchot_form_usu WHERE id_form = " . $id_form . " AND tipus = 2 AND id_establiment = " . $ids[$i]);
				if (mysqli_num_rows($query_est)>0) {	//UPDATE
					$query_qest = mysqli_query($mysqli, "UPDATE icirchot_form_usu SET bb2_p6_1 = ".($bb2_p6_1h[$i]=="-1" ? 'NULL' : $bb2_p6_1h[$i]).", bb2_p6_2 = ".($bb2_p6_2h[$i]=="-1" ? 'NULL' : $bb2_p6_2h[$i]).", bb2_p6_3 = ".($bb2_p6_3h[$i]=="-1" ? 'NULL' : $bb2_p6_3h[$i])."
											WHERE id_form = " . $id_form . " AND tipus = 2 AND id_establiment = " . $ids[$i]);

					if ($query_qest) $oks++;
				}else{	//INSERT

					$query_qest = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu (nom_companyia, id_form, id_usuari, id_establiment, tipus, bb2_p6_1, bb2_p6_2, bb2_p6_3) VALUES 
											(".$id_form.", ".$usu_joomla.", ".$ids[$i].", 2, ".($bb2_p6_1h[$i]=="-1" ? 'NULL' : $bb2_p6_1h[$i]).", ".($bb2_p6_2h[$i]=="-1" ? 'NULL' : $bb2_p6_2h[$i]).", ".($bb2_p6_3h[$i]=="-1" ? 'NULL' : $bb2_p6_3h[$i]).")");	
					if ($query_qest) $oks++;
				}
			}else {
				$last_id = mysqli_query($mysqli,"select max(id_form) as id from icirchot_form_usu");
				$id_form=1;
				if (mysqli_num_rows($last_id)>0) {
					$last_id_fetch=  mysqli_fetch_assoc($last_id);
					$id_form = $last_id_fetch["id"]+1;
					$query_qest = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu (nom_companyia, id_form, id_usuari, id_establiment, tipus, bb2_p6_1, bb2_p6_2, bb2_p6_3) VALUES 
											(".$id_form.", ".$usu_joomla.", ".$ids[$i].", 2, ".($bb2_p6_1h[$i]=="-1" ? 'NULL' : $bb2_p6_1h[$i]).", ".($bb2_p6_2h[$i]=="-1" ? 'NULL' : $bb2_p6_2h[$i]).", ".($bb2_p6_3h[$i]=="-1" ? 'NULL' : $bb2_p6_3h[$i]).")");	
					if ($query_qest) $oks++;
				}
			}
		}
		if ($query_qest == count($ids))		echo "ok";
		else echo "ko";
		break;
	case 'bb2_p7':
		$bb2_p7_1 = $_POST['bb2_p7_1'];
		$bb2_p7_2 = $_POST['bb2_p7_2'];
		$bb2_p7_3 = $_POST['bb2_p7_3'];
		$bb2_p7_4 = $_POST['bb2_p7_4'];
		$bb2_p7_5 = $_POST['bb2_p7_5'];
		$bb2_p7_6 = $_POST['bb2_p7_6'];
		$bb2_p7_7 = $_POST['bb2_p7_7'];

		if ($id_form!=""){ // -->  UPDATE
			$query_update=mysqli_query($mysqli,"UPDATE icirchot_form_usu SET bb2_p7_1 = ".$bb2_p7_1.", bb2_p7_2 = ".$bb2_p7_2.", bb2_p7_3 = ".$bb2_p7_3.", bb2_p7_4 = ".$bb2_p7_4.", bb2_p7_5 = ".$bb2_p7_5.", bb2_p7_6 = ".$bb2_p7_6.", bb2_p7_7 = ".$bb2_p7_7." WHERE tipus=1 AND id_form = " . $id_form);
			if ($query_update) echo "ok";
			else echo "ko";
		}else{ // --> INSERT
			
			$last_id = mysqli_query($mysqli,"select max(id_form) as id from icirchot_form_usu");
			$id_form=1;
			if (mysqli_num_rows($last_id)>0) {
				$last_id_fetch=  mysqli_fetch_assoc($last_id);
				$id_form = $last_id_fetch["id"]+1;
			}
			$query_insert = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu (nom_companyia, id_form, id_usuari, tipus, bb2_p7_1, bb2_p7_2, bb2_p7_3, bb2_p7_4, bb2_p7_5, bb2_p7_6, bb2_p7_7, accept_terms, date_form)
												   VALUES ('".$denominacio."', ".$id_form.",".$usu_joomla.", 1, ".$bb2_p7_1.", ".$bb2_p7_2.", ".$bb2_p7_3.", ".$bb2_p7_4.", ".$bb2_p7_5.", ".$bb2_p7_6.", ".$bb2_p7_7.", ".$terms.", NOW())");
			if ($query_insert) echo "ok";
			else echo "ko";
		}
		break;
	case 'bb2_p8':
		$bb2_p8_1 = $_POST['bb2_p8_1'];
		$bb2_p8_2 = $_POST['bb2_p8_2'];
		$bb2_p8_3 = $_POST['bb2_p8_3'];
		$bb2_p8_4 = $_POST['bb2_p8_4'];
		if ($id_form!=""){ // -->  UPDATE
			$query_update=mysqli_query($mysqli,"UPDATE icirchot_form_usu SET bb2_p8_1 = ".$bb2_p8_1.", bb2_p8_2 = ".$bb2_p8_2.", bb2_p8_3 = ".$bb2_p8_3.", bb2_p8_4 = ".$bb2_p8_4." WHERE tipus=1 AND id_form = " . $id_form);
			if ($query_update) echo "ok";
			else echo "ko";
		}else{ // --> INSERT
			
			$last_id = mysqli_query($mysqli,"select max(id_form) as id from icirchot_form_usu");
			$id_form=1;
			if (mysqli_num_rows($last_id)>0) {
				$last_id_fetch=  mysqli_fetch_assoc($last_id);
				$id_form = $last_id_fetch["id"]+1;
			}
			$query_insert = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu (nom_companyia, id_form, id_usuari, tipus, bb2_p8_1, bb2_p8_2, bb2_p8_3, bb2_p8_4, accept_terms, date_form)
												   VALUES ('".$denominacio."', ".$id_form.",".$usu_joomla.", 1, ".$bb2_p8_1.", ".$bb2_p8_2.", ".$bb2_p8_3.", ".$bb2_p8_4.", ".$terms.", NOW())");
			if ($query_insert) echo "ok";
			else echo "ko";
		}
		break;
	case 'bb2_p9':
		$bb2_p9_1 = $_POST['bb2_p9_1'];
		$bb2_p9_2 = $_POST['bb2_p9_2'];
		$bb2_p9_3 = $_POST['bb2_p9_3'];
		$bb2_p9_4 = $_POST['bb2_p9_4'];

		if ($id_form!=""){ // -->  UPDATE
			$query_update=mysqli_query($mysqli,"UPDATE icirchot_form_usu SET bb2_p9_1 = ".$bb2_p9_1.", bb2_p9_2 = ".$bb2_p9_2.", bb2_p9_3 = ".$bb2_p9_3.", bb2_p9_4 = ".$bb2_p9_4." WHERE tipus=1 AND id_form = " . $id_form);
			if ($query_update) echo "ok";
			else echo "ko";
		}else{ // --> INSERT
			
			$last_id = mysqli_query($mysqli,"select max(id_form) as id from icirchot_form_usu");
			$id_form=1;
			if (mysqli_num_rows($last_id)>0) {
				$last_id_fetch=  mysqli_fetch_assoc($last_id);
				$id_form = $last_id_fetch["id"]+1;
			}
			$query_insert = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu (nom_companyia, id_form, id_usuari, tipus, bb2_p9_1, bb2_p9_2, bb2_p9_3, bb2_p9_4, accept_termps, date_form)
												   VALUES ('".$denominacio."', ".$id_form.",".$usu_joomla.", 1, ".$bb2_p9_1.", ".$bb2_p9_2.", ".$bb2_p9_3.", ".$bb2_p9_4.", ".$terms.", NOW())");
			if ($query_insert) echo "ok";
			else echo "ko";
		}
		break;
	case 'bb2_p10':
		$ids = explode(',',$_POST["ids"]);
		$bb2_p10_1h = explode(',',$_POST["bb2_p10_1h"]);
		$bb2_p10_2h = explode(',',$_POST["bb2_p10_2h"]);
		$bb2_p10_3h = explode(',',$_POST["bb2_p10_3h"]);
		$bb2_p10_4h = explode(',',$_POST["bb2_p10_4h"]);
		$bb2_p10_5h = explode(',',$_POST["bb2_p10_5h"]);
		$bb2_p10_6h = explode(',',$_POST["bb2_p10_6h"]);
		$oks = 0;
		/**** DESAGREGACIÓ PER ESTABLIMENT *****/
		for ($i=0; $i<count($ids); $i++) {
			if($id_form!=""){
				$query_est = mysqli_query($mysqli, "SELECT * FROM icirchot_form_usu WHERE id_form = " . $id_form . " AND tipus = 2 AND id_establiment = " . $ids[$i]);
				if (mysqli_num_rows($query_est)>0) {	//UPDATE
					$query_qest = mysqli_query($mysqli, "UPDATE icirchot_form_usu SET bb2_p10_1 = ".($bb2_p10_1h[$i]=="" ? 'NULL' : $bb2_p10_1h[$i]).", bb2_p10_2 = ".($bb2_p10_2h[$i]=="" ? 'NULL' : $bb2_p10_2h[$i]).", bb2_p10_3 = ".($bb2_p10_3h[$i]=="" ? 'NULL' : $bb2_p10_3h[$i]).", bb2_p10_4 = ".($bb2_p10_4h[$i]=="" ? 'NULL' : $bb2_p10_4h[$i]).", bb2_p10_5 = ".($bb2_p10_5h[$i]=="" ? 'NULL' : $bb2_p10_5h[$i]).", bb2_p10_6 = ".($bb2_p10_6h[$i]=="" ? 'NULL' : $bb2_p10_6h[$i])."
											WHERE id_form = " . $id_form . " AND tipus = 2 AND id_establiment = " . $ids[$i]);

					if ($query_qest) $oks++;
				}else{	//INSERT

					$query_qest = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu (nom_companyia, id_form, id_usuari, id_establiment, tipus, bb2_p10_1, bb2_p10_2, bb2_p10_3, bb2_p10_4, bb2_p10_5, bb2_p10_6) VALUES 
											(".$id_form.", ".$usu_joomla.", ".$ids[$i].", 2, ".($bb2_p10_1h[$i]=="" ? '' : $bb2_p10_1h[$i]).", ".($bb2_p10_2h[$i]=="" ? 'NULL' : $bb2_p10_2h[$i]).", ".($bb2_p10_3h[$i]=="" ? 'NULL' : $bb2_p10_3h[$i]).", ".($bb2_p10_4h[$i]=="" ? 'NULL' : $bb2_p10_4h[$i]).", ".($bb2_p10_5h[$i]=="" ? 'NULL' : $bb2_p10_5h[$i]).", ".($bb2_p10_6h[$i]=="" ? 'NULL' : $bb2_p10_6h[$i]).")");	
					if ($query_qest) $oks++;
				}
			}else {
				$last_id = mysqli_query($mysqli,"select max(id_form) as id from icirchot_form_usu");
				$id_form=1;
				if (mysqli_num_rows($last_id)>0) {
					$last_id_fetch=  mysqli_fetch_assoc($last_id);
					$id_form = $last_id_fetch["id"]+1;
					$query_qest = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu (nom_companyia, id_form, id_usuari, id_establiment, tipus, bb2_p10_1, bb2_p10_2, bb2_p10_3) VALUES 
											(".$id_form.", ".$usu_joomla.", ".$ids[$i].", 2, ".($bb2_p10_1h[$i]=="" ? 'NULL' : $bb2_p10_1h[$i]).", ".($bb2_p10_2h[$i]=="" ? 'NULL' : $bb2_p10_2h[$i]).", ".($bb2_p10_3h[$i]=="" ? 'NULL' : $bb2_p10_3h[$i]).", ".($bb2_p10_4h[$i]=="" ? 'NULL' : $bb2_p10_4h[$i]).", ".($bb2_p10_5h[$i]=="" ? 'NULL' : $bb2_p10_5h[$i]).", ".($bb2_p10_6h[$i]=="" ? 'NULL' : $bb2_p10_6h[$i]).")");	
					if ($query_qest) $oks++;
				}
			}
		}
		if ($query_qest == count($ids))		echo "ok";
		else echo "ko";
		break;
	case 'bb2_p11':
		$ids = explode(',',$_POST["ids"]);
		$bb2_p11_1h = explode(',',$_POST["bb2_p11_1h"]);
		/**** DESAGREGACIÓ PER ESTABLIMENT *****/
		for ($i=0; $i<count($ids); $i++) {
			if($id_form!=""){
				$query_est = mysqli_query($mysqli, "SELECT * FROM icirchot_form_usu WHERE id_form = " . $id_form . " AND tipus = 2 AND id_establiment = " . $ids[$i]);
				if (mysqli_num_rows($query_est)>0) {	//UPDATE
					$query_qest = mysqli_query($mysqli, "UPDATE icirchot_form_usu SET bb2_p11_1 = ".($bb2_p11_1h[$i]=="" ? 'NULL' : $bb2_p11_1h[$i])."
											WHERE id_form = " . $id_form . " AND tipus = 2 AND id_establiment = " . $ids[$i]);
				}else{	//INSERT

					$query_quest = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu (nom_companyia, id_form, id_usuari, id_establiment, tipus, bb2_p11_1) VALUES 
											(".$id_form.", ".$usu_joomla.", ".$ids[$i].", 2, ".($bb2_p11_1h[$i]=="" ? 'NULL' : $bb2_p11_1h[$i]).")");					
				}
			}else {
				$last_id = mysqli_query($mysqli,"select max(id_form) as id from icirchot_form_usu");
				$id_form=1;
				if (mysqli_num_rows($last_id)>0) {
					$last_id_fetch=  mysqli_fetch_assoc($last_id);
					$id_form = $last_id_fetch["id"]+1;
					$query_quest = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu (nom_companyia, id_form, id_usuari, id_establiment, tipus, bb2_p11_1) VALUES 
											(".$id_form.", ".$usu_joomla.", ".$ids[$i].", 2, ".($bb2_p11_1h[$i]=="" ? 'NULL' : $bb2_p11_1h[$i]).")");	
				}
			}
		}
		echo "ok";
		break;
		case 'bb2_p12':
			$ids = explode(',',$_POST["ids"]);
			$bb2_p12_1h = explode(',',$_POST["bb2_p12_1h"]);
			$bb2_p12_2h = explode(',',$_POST["bb2_p12_2h"]);
			$oks = 0;
			/**** DESAGREGACIÓ PER ESTABLIMENT *****/
			for ($i=0; $i<count($ids); $i++) {
				if($id_form!=""){
					$query_est = mysqli_query($mysqli, "SELECT * FROM icirchot_form_usu WHERE id_form = " . $id_form . " AND tipus = 2 AND id_establiment = " . $ids[$i]);
					if (mysqli_num_rows($query_est)>0) {	//UPDATE
						$query_qest = mysqli_query($mysqli, "UPDATE icirchot_form_usu SET bb2_p12_1_2022 = ".($bb2_p12_1h[$i]=="-1" ? 'NULL' : $bb2_p12_1h[$i]).", bb2_p12_2_2022 = ".($bb2_p12_2h[$i]=="-1" ? 'NULL' : $bb2_p12_2h[$i])."
												WHERE id_form = " . $id_form . " AND tipus = 2 AND id_establiment = " . $ids[$i]);
	
						if ($query_qest) $oks++;
					}else{	//INSERT
	
						$query_qest = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu (id_form, id_usuari, id_establiment, tipus, bb2_p12_1_2022, bb2_p12_2_2022) VALUES 
												(".$id_form.", ".$id_usuari.", ".$ids[$i].", 2, ".($bb2_p12_1h[$i]=="-1" ? 'NULL' : $bb2_p12_1h[$i]).", ".($bb2_p6_2h[$i]=="-1" ? 'NULL' : $bb2_p12_2h[$i]).")");	
						if ($query_qest) $oks++;
					}
				}else {
					$last_id = mysqli_query($mysqli,"select max(id_form) as id from icirchot_form_usu");
					$id_form=1;
					if (mysqli_num_rows($last_id)>0) {
						$last_id_fetch=  mysqli_fetch_assoc($last_id);
						$id_form = $last_id_fetch["id"]+1;
						$query_qest = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu (id_form, id_usuari, id_establiment, tipus, bb2_p12_1_2022, bb2_p12_2_2022) VALUES 
												(".$id_form.", ".$id_usuari.", ".$ids[$i].", 2, ".($bb2_p12_1h[$i]=="-1" ? 'NULL' : $bb2_p12_1h[$i]).", ".($bb2_p12_2h[$i]=="-1" ? 'NULL' : $bb2_p12_2h[$i]).")");	
						if ($query_qest) $oks++;
					}
				}
			}
			if ($query_qest == count($ids))		echo "ok";
			else echo "ko";
			break;
		
		/***BB3***/
	case 'bb3_p1':
		$bb3_p1_1 = $_POST['bb3_p1_1'];
		$bb3_p1_2 = $_POST['bb3_p1_2'];
		$bb3_p1_3 = $_POST['bb3_p1_3'];
		$bb3_p1_4 = $_POST['bb3_p1_4'];
		if ($id_form!=""){ // -->  UPDATE
			$query_update=mysqli_query($mysqli,"UPDATE icirchot_form_usu SET bb3_p1_1 = ".$bb3_p1_1.", bb3_p1_2 = ".$bb3_p1_2.", bb3_p1_3 = ".$bb3_p1_3.", bb3_p1_4 = ".$bb3_p1_4." WHERE tipus=1 AND id_form = " . $id_form);

			if ($query_update) echo "ok";
			else echo "ko";
		}else{ // --> INSERT
			
			$last_id = mysqli_query($mysqli,"select max(id_form) as id from icirchot_form_usu");
			$id_form=1;
			if (mysqli_num_rows($last_id)>0) {
				$last_id_fetch=  mysqli_fetch_assoc($last_id);
				$id_form = $last_id_fetch["id"]+1;
			}
			$query_insert = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu (nom_companyia, id_form, id_usuari, tipus, bb3_p1_1, bb3_p1_2, bb3_p1_3, bb3_p1_4, accept_terms, date_form)
												   VALUES ('".$denominacio."', ".$id_form.",".$usu_joomla.", 1, ".$bb3_p1_1.", ".$bb3_p1_2.", ".$bb3_p1_3.", ".$bb3_p1_4.", ".$terms.", NOW())");
			if ($query_insert) echo "ok";
			else echo "ko";
		}
		break;
	case 'bb3_p2':
		$bb3_p2_1 = floatval($_POST['bb3_p2_1']);
		$bb3_p2_2 = floatval($_POST['bb3_p2_2']);
		$bb3_p2_3 = floatval($_POST['bb3_p2_3']);
		$bb3_p2_4 = floatval($_POST['bb3_p2_4']);
		
		$ids = explode(',',$_POST["ids"]);
		$bb3_p2_2h = explode(',',$_POST["bb3_p2_2h"]);
		$bb3_p2_3h = explode(',',$_POST["bb3_p2_3h"]);
		$bb3_p2_4h = explode(',',$_POST["bb3_p2_4h"]);
		if ($id_form!=""){ // -->  UPDATE
			$query_update=mysqli_query($mysqli,"UPDATE icirchot_form_usu SET bb3_p2_1 = ".$bb3_p2_1.", bb3_p2_2 = ".$bb3_p2_2.", bb3_p2_3 = ".$bb3_p2_3.", bb3_p2_4 = ".$bb3_p2_4." WHERE tipus=1 AND id_form = " . $id_form);
			
			if ($query_update){

				/**** DESAGREGACIÓ PER ESTABLIMENT *****/
				for ($i=0; $i<count($ids); $i++) {
					$query_est = mysqli_query($mysqli, "SELECT * FROM icirchot_form_usu WHERE id_form = " . $id_form . " AND tipus = 2 AND id_establiment = " . $ids[$i]);
					if (mysqli_num_rows($query_est)>0) {	//UPDATE
						$query_qest = mysqli_query($mysqli, "UPDATE icirchot_form_usu SET bb3_p2_2 = ".(empty($bb3_p2_2h[$i]) ? 'NULL' : $bb3_p2_2h[$i]).",
												bb3_p2_3 = ".(empty($bb3_p2_3h[$i]) ? 'NULL' : $bb3_p2_3h[$i]).",
												bb3_p2_4 = ".(empty($bb3_p2_4h[$i]) ? 'NULL' : $bb3_p2_4h[$i])."
												WHERE id_form = " . $id_form . " AND tipus = 2 AND id_establiment = " . $ids[$i]);
					}else{	//INSERT

						$query_quest = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu (nom_companyia, id_form, id_usuari, id_establiment, tipus, bb3_p2_2,bb3_p2_3,bb3_p2_4) VALUES 
												(".$id_form.", ".$usu_joomla.", ".$ids[$i].", 2, ".(empty($bb3_p2_2h[$i]) ? 'NULL' : $bb3_p2_2h[$i]).",".(empty($bb3_p2_3h[$i]) ? 'NULL' : $bb3_p2_3h[$i]).", ".(empty($bb3_p2_4h[$i]) ? 'NULL' : $bb3_p2_4h[$i]).")");					
					}
				}
				echo "ok";
			}else echo "ko";
		}else{ // --> INSERT
			
			$last_id = mysqli_query($mysqli,"select max(id_form) as id from icirchot_form_usu");
			$id_form=1;
			if (mysqli_num_rows($last_id)>0) {
				$last_id_fetch=  mysqli_fetch_assoc($last_id);
				$id_form = $last_id_fetch["id"]+1;
			}
			$query_insert = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu (nom_companyia, id_form, id_usuari, tipus, bb3_p2_1, bb3_p2_2, bb3_p2_3, bb3_p2_4, accept_terms, date_form)
												   VALUES ('".$denominacio."', ".$id_form.",".$usu_joomla.", 1, ".$bb3_p2_1.", ".$bb3_p2_2.", ".$bb3_p2_3.", ".$bb3_p2_4.", ".$terms.", NOW())");
			if ($query_insert) {
				$last_id = mysqli_insert_id($mysqli);
				for ($i=0; $i<count($ids); $i++) {//INSERT

					$query_quest = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu (nom_companyia, id_form, id_usuari, id_establiment, tipus, bb3_p2_2,bb3_p2_3,bb3_p2_4) VALUES 
											(".$last_id.", ".$usu_joomla.", ".$ids[$i].", 2, ".(empty($bb3_p2_2h[$i]) ? 'NULL' : $bb3_p2_2h[$i]).",".(empty($bb3_p2_3h[$i]) ? 'NULL' : $bb3_p2_3h[$i]).", ".(empty($bb3_p2_4h[$i]) ? 'NULL' : $bb3_p2_4h[$i]).")");					
				}
				
				echo "ok";
			}
			else echo "ko";
		}
		break;
	case 'bb3_p3':
		$bb3_p3_1 = $_POST['bb3_p3_1'];
		$bb3_p3_2 = $_POST['bb3_p3_2'];
		$bb3_p3_3 = $_POST['bb3_p3_3'];
		$bb3_p3_4 = $_POST['bb3_p3_4'];
		if ($id_form!=""){ // -->  UPDATE
			$query_update=mysqli_query($mysqli,"UPDATE icirchot_form_usu SET bb3_p3_1 = ".$bb3_p3_1.", bb3_p3_2 = ".$bb3_p3_2.", bb3_p3_3 = ".$bb3_p3_3.", bb3_p3_4 = ".$bb3_p3_4." WHERE tipus=1 AND id_form = " . $id_form);
			if ($query_update) echo "ok";
			else echo "ko";
		}else{ // --> INSERT
			
			$last_id = mysqli_query($mysqli,"select max(id_form) as id from icirchot_form_usu");
			$id_form=1;
			if (mysqli_num_rows($last_id)>0) {
				$last_id_fetch=  mysqli_fetch_assoc($last_id);
				$id_form = $last_id_fetch["id"]+1;
			}
			$query_insert = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu (nom_companyia, id_form, id_usuari, tipus, bb3_p3_1, bb3_p3_2, bb3_p3_3, bb3_p3_4, accept_terms, date_form)
												   VALUES ('".$denominacio."', ".$id_form.",".$usu_joomla.", 1, ".$bb3_p3_1.", ".$bb3_p3_2.", ".$bb3_p3_3.", ".$bb3_p3_4.", ".$terms.", NOW())");
			if ($query_insert) echo "ok";
			else echo "ko";
		}
		break;
	case 'bb3_p4':
		$bb3_p4_1 = $_POST['bb3_p4_1'];
		$bb3_p4_2 = $_POST['bb3_p4_2'];
		if ($id_form!=""){ // -->  UPDATE
			$query_update=mysqli_query($mysqli,"UPDATE icirchot_form_usu SET bb3_p4_1 = ".$bb3_p4_1.", bb3_p4_2 = ".$bb3_p4_2." WHERE tipus=1 AND id_form = " . $id_form);

			if ($query_update) echo "ok";
			else echo "ko";
		}else{ // --> INSERT
			
			$last_id = mysqli_query($mysqli,"select max(id_form) as id from icirchot_form_usu");
			$id_form=1;
			if (mysqli_num_rows($last_id)>0) {
				$last_id_fetch=  mysqli_fetch_assoc($last_id);
				$id_form = $last_id_fetch["id"]+1;
			}
			$query_insert = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu (nom_companyia, id_form, id_usuari, tipus, bb3_p4_1, bb3_p4_2, accept_terms, date_form)
												   VALUES ('".$denominacio."', ".$id_form.",".$usu_joomla.", 1, ".$bb3_p4_1.", ".$bb3_p4_2.", ".$terms.", NOW())");
			if ($query_insert) echo "ok";
			else echo "ko";
		}
		break;
	case 'bb3_p5':
		$bb3_p5_1 = $_POST['bb3_p5_1'];
		if ($id_form!=""){ // -->  UPDATE
			$query_update=mysqli_query($mysqli,"UPDATE icirchot_form_usu SET bb3_p5_1 = ".$bb3_p5_1." WHERE tipus=1 AND id_form = " . $id_form);
			if ($query_update) echo "ok";
			else echo "ko";
		}else{ // --> INSERT
			
			$last_id = mysqli_query($mysqli,"select max(id_form) as id from icirchot_form_usu");
			$id_form=1;
			if (mysqli_num_rows($last_id)>0) {
				$last_id_fetch=  mysqli_fetch_assoc($last_id);
				$id_form = $last_id_fetch["id"]+1;
			}
			$query_insert = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu (nom_companyia, id_form, id_usuari, tipus, bb3_p5_1, accept_terms, date_form)
												   VALUES ('".$denominacio."', ".$id_form.",".$usu_joomla.", 1, ".$bb3_p5_1.", ".$terms.", NOW(), ".$terms.", NOW())");
			if ($query_insert) echo "ok";
			else echo "ko";
		}
		break;
	case 'bb3_p6':
		$bb3_p6_1 = $_POST['bb3_p6_1'];

		if ($id_form!=""){ // -->  UPDATE
			$query_update=mysqli_query($mysqli,"UPDATE icirchot_form_usu SET bb3_p6_1 = ".$bb3_p6_1." WHERE tipus=1 AND id_form = " . $id_form);
			if ($query_update) echo "ok";
			else echo "ko";
		}else{ // --> INSERT
			
			$last_id = mysqli_query($mysqli,"select max(id_form) as id from icirchot_form_usu");
			$id_form=1;
			if (mysqli_num_rows($last_id)>0) {
				$last_id_fetch=  mysqli_fetch_assoc($last_id);
				$id_form = $last_id_fetch["id"]+1;
			}
			$query_insert = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu (nom_companyia, id_form, id_usuari, tipus, bb3_p6_1, accept_terms, date_form)
												   VALUES ('".$denominacio."', ".$id_form.",".$usu_joomla.", 1, ".$bb3_p6_1.", ".$terms.", NOW())");
			if ($query_insert) echo "ok";
			else echo "ko";
		}
		break;
	case 'bb3_p7':
		$bb3_p7_1 = $_POST['bb3_p7_1'];
		$bb3_p7_2 = $_POST['bb3_p7_2'];
		$bb3_p7_3 = $_POST['bb3_p7_3'];
		if ($id_form!=""){ // -->  UPDATE
			$query_update=mysqli_query($mysqli,"UPDATE icirchot_form_usu SET bb3_p7_1 = ".$bb3_p7_1.", bb3_p7_2 = ".$bb3_p7_2.", bb3_p7_3 = ".$bb3_p7_3." WHERE tipus=1 AND id_form = " . $id_form);

			if ($query_update) echo "ok";
			else echo "ko";
		}else{ // --> INSERT
			
			$last_id = mysqli_query($mysqli,"select max(id_form) as id from icirchot_form_usu");
			$id_form=1;
			if (mysqli_num_rows($last_id)>0) {
				$last_id_fetch=  mysqli_fetch_assoc($last_id);
				$id_form = $last_id_fetch["id"]+1;
			}
			$query_insert = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu (nom_companyia, id_form, id_usuari, tipus, bb3_p7_1, bb3_p7_2, bb3_p7_3, accept_terms, date_form)
												   VALUES ('".$denominacio."', ".$id_form.",".$usu_joomla.", 1, ".$bb3_p7_1.", ".$bb3_p7_2.", ".$bb3_p7_3.", ".$terms.", NOW())");
			if ($query_insert) echo "ok";
			else echo "ko";
		}
		break;
	case 'bb3_p8':
		$bb3_p8_1 = $_POST['bb3_p8_1'];
		$bb3_p8_2 = $_POST['bb3_p8_2'];
		$bb3_p8_3 = $_POST['bb3_p8_3'];
		$bb3_p8_4 = $_POST['bb3_p8_4'];
		$bb3_p8_5 = $_POST['bb3_p8_5'];
		if ($id_form!=""){ // -->  UPDATE
			$query_update=mysqli_query($mysqli,"UPDATE icirchot_form_usu SET bb3_p8_1 = ".$bb3_p8_1.", bb3_p8_2 = ".$bb3_p8_2.", bb3_p8_3 = ".$bb3_p8_3.", bb3_p8_4 = ".$bb3_p8_4.", bb3_p8_5 = ".$bb3_p8_5." WHERE tipus=1 AND id_form = " . $id_form);

			if ($query_update) echo "ok";
			else echo "ko";
		}else{ // --> INSERT
			
			$last_id = mysqli_query($mysqli,"select max(id_form) as id from icirchot_form_usu");
			$id_form=1;
			if (mysqli_num_rows($last_id)>0) {
				$last_id_fetch=  mysqli_fetch_assoc($last_id);
				$id_form = $last_id_fetch["id"]+1;
			}
			$query_insert = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu (nom_companyia, id_form, id_usuari, tipus, bb3_p8_1, bb3_p8_2, bb3_p8_3, bb3_p8_4, bb3_p8_5, accept_terms, date_form)
												   VALUES ('".$denominacio."', ".$id_form.",".$usu_joomla.", 1, ".$bb3_p8_1.", ".$bb3_p8_2.", ".$bb3_p8_3.", ".$bb3_p8_4.", ".$bb3_p8_5.", ".$terms.", NOW())");
			if ($query_insert) echo "ok";
			else echo "ko";
		}
		break;
	case 'bb3_p9':
		$bb3_p9_1 = floatval($_POST['bb3_p9_1']);
		$bb3_p9_2 = floatval($_POST['bb3_p9_2']);
		$bb3_p9_3 = floatval($_POST['bb3_p9_3']);
		$bb3_p9_4 = floatval($_POST['bb3_p9_4']);
		$bb3_p9_5 = floatval($_POST['bb3_p9_5']);
		$bb3_p9_6 = floatval($_POST['bb3_p9_6']);
		$bb3_p9_7 = floatval($_POST['bb3_p9_7']);
		$ids = explode(',',$_POST["ids"]);
		$bb3_p9_1h = explode(',',$_POST["bb3_p9_1h"]);
		$bb3_p9_2h = explode(',',$_POST["bb3_p9_2h"]);
		$bb3_p9_3h = explode(',',$_POST["bb3_p9_3h"]);
		$bb3_p9_4h = explode(',',$_POST["bb3_p9_4h"]);
		$bb3_p9_5h = explode(',',$_POST["bb3_p9_5h"]);
		$bb3_p9_6h = explode(',',$_POST["bb3_p9_6h"]);
		$bb3_p9_7h = explode(',',$_POST["bb3_p9_7h"]);
		if ($id_form!=""){ // -->  UPDATE
			$query_update=mysqli_query($mysqli,"UPDATE icirchot_form_usu SET bb3_p9_1 = ".$bb3_p9_1.", bb3_p9_2 = ".$bb3_p9_2.", bb3_p9_3 = ".$bb3_p9_3.", bb3_p9_4 = ".$bb3_p9_4.", bb3_p9_5 = ".$bb3_p9_5.", bb3_p9_6 = ".$bb3_p9_6.", bb3_p9_7 = ".$bb3_p9_7." WHERE tipus=1 AND id_form = " . $id_form);
			
			if ($query_update){

				/**** DESAGREGACIÓ PER ESTABLIMENT *****/
				for ($i=0; $i<count($ids); $i++) {
					$query_est = mysqli_query($mysqli, "SELECT * FROM icirchot_form_usu WHERE id_form = " . $id_form . " AND tipus = 2 AND id_establiment = " . $ids[$i]);
					if (mysqli_num_rows($query_est)>0) {	//UPDATE
						$query_qest = mysqli_query($mysqli, "UPDATE icirchot_form_usu SET bb3_p9_1 = ".(is_null($bb3_p9_1h[$i]) || strlen($bb3_p9_1h[$i])==0 ? 'NULL' : $bb3_p9_1h[$i]).",
												bb3_p9_2 = ".(is_null($bb3_p9_2h[$i]) || strlen($bb3_p9_2h[$i])==0  ? 'NULL' : $bb3_p9_2h[$i]).",
												bb3_p9_3 = ".(is_null($bb3_p9_3h[$i]) || strlen($bb3_p9_3h[$i])==0  ? 'NULL' : $bb3_p9_3h[$i]).",
												bb3_p9_4 = ".(is_null($bb3_p9_4h[$i]) || strlen($bb3_p9_4h[$i])==0  ? 'NULL' : $bb3_p9_4h[$i]).",
												bb3_p9_5 = ".(is_null($bb3_p9_5h[$i]) || strlen($bb3_p9_5h[$i])==0  ? 'NULL' : $bb3_p9_5h[$i]).",
												bb3_p9_6 = ".(is_null($bb3_p9_6h[$i]) || strlen($bb3_p9_6h[$i])==0  ? 'NULL' : $bb3_p9_6h[$i]).",
												bb3_p9_7 = ".(is_null($bb3_p9_7h[$i]) || strlen($bb3_p9_7h[$i])==0 ? 'NULL' : $bb3_p9_7h[$i])."
												WHERE id_form = " . $id_form . " AND tipus = 2 AND id_establiment = " . $ids[$i]);

					}else{	//INSERT

						$query_quest = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu (nom_companyia, id_form, id_usuari, id_establiment, tipus, bb3_p9_1,bb3_p9_2, bb3_p9_3, bb3_p9_4, bb3_p9_5, bb3_p9_6, bb3_p9_7) VALUES 
												(".$id_form.", ".$usu_joomla.", ".$ids[$i].", 2, ".(is_null($bb3_p9_1h[$i]) ? 'NULL' : $bb3_p9_1h[$i]).",".(is_null($bb3_p9_2h[$i]) ? 'NULL' : $bb3_p9_2h[$i]).", ".(is_null($bb3_p9_3h[$i]) ? 'NULL' : $bb3_p9_3h[$i]).", ".(is_null($bb3_p9_4h[$i]) ? 'NULL' : $bb3_p9_4h[$i]).", ".(is_null($bb3_p9_5h[$i]) ? 'NULL' : $bb3_p9_5h[$i]).", ".(is_null($bb3_p9_6h[$i]) ? 'NULL' : $bb3_p9_6h[$i]).", ".(is_null($bb3_p9_7h[$i]) ? 'NULL' : $bb3_p9_7h[$i]).")");					
					}
				}
				echo "ok";
			}else echo "ko";
		}else{ // --> INSERT
			
			$last_id = mysqli_query($mysqli,"select max(id_form) as id from icirchot_form_usu");
			$id_form=1;
			if (mysqli_num_rows($last_id)>0) {
				$last_id_fetch=  mysqli_fetch_assoc($last_id);
				$id_form = $last_id_fetch["id"]+1;
			}
			$query_insert = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu (nom_companyia, id_form, id_usuari, tipus, bb3_p9_1, bb3_p9_2, bb3_p9_3, bb3_p9_4, bb3_p9_5, bb3_p9_6, bb3_p9_7, accept_terms, date_form)
												   VALUES ('".$denominacio."', ".$id_form.",".$usu_joomla.", 1, ".$bb3_p9_1.", ".$bb3_p9_2.", ".$bb3_p9_3.", ".$bb3_p9_4.", ".$bb3_p9_5.", ".$bb3_p9_6.", ".$bb3_p9_7.", ".$terms.", NOW())");
			if ($query_insert) {
				$last_id = mysqli_insert_id($mysqli);
				for ($i=0; $i<count($ids); $i++) {//INSERT

					$query_quest = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu (nom_companyia, id_form, id_usuari, id_establiment, tipus, bb3_p9_1,bb3_p9_2, bb3_p9_3, bb3_p9_4, bb3_p9_5, bb3_p9_6, bb3_p9_7) VALUES 
												(".$id_form.", ".$usu_joomla.", ".$ids[$i].", 2, ".(empty($bb3_p9_1h[$i]) ? 'NULL' : $bb3_p9_1h[$i]).",".(empty($bb3_p9_2h[$i]) ? 'NULL' : $bb3_p9_2h[$i]).", ".(empty($bb3_p9_3h[$i]) ? 'NULL' : $bb3_p9_3h[$i]).", ".(empty($bb3_p9_4h[$i]) ? 'NULL' : $bb3_p9_4h[$i]).", ".(empty($bb3_p9_5h[$i]) ? 'NULL' : $bb3_p9_5h[$i]).", ".(empty($bb3_p9_6h[$i]) ? 'NULL' : $bb3_p9_6h[$i]).", ".(empty($bb3_p9_7h[$i]) ? 'NULL' : $bb3_p9_7h[$i]).")");					
				}
				
				echo "ok";
			}
			else echo "ko";
		}
		break;
	case 'bb3_p10':
		$bb3_p10_1 = $_POST['bb3_p10_1'];
		$bb3_p10_2 = $_POST['bb3_p10_2'];
		$bb3_p10_3 = $_POST['bb3_p10_3'];
		$bb3_p10_4 = $_POST['bb3_p10_4'];
		if ($id_form!=""){ // -->  UPDATE
			$query_update=mysqli_query($mysqli,"UPDATE icirchot_form_usu SET bb3_p10_1 = ".$bb3_p10_1.", bb3_p10_2 = ".$bb3_p10_2.", bb3_p10_3 = ".$bb3_p10_3.", bb3_p10_4 = ".$bb3_p10_4." WHERE tipus=1 AND id_form = " . $id_form);
			if ($query_update) echo "ok";
			else echo "ko";
		}else{ // --> INSERT
			
			$last_id = mysqli_query($mysqli,"select max(id_form) as id from icirchot_form_usu");
			$id_form=1;
			if (mysqli_num_rows($last_id)>0) {
				$last_id_fetch=  mysqli_fetch_assoc($last_id);
				$id_form = $last_id_fetch["id"]+1;
			}
			$query_insert = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu (nom_companyia, id_form, id_usuari, tipus, bb3_p10_1, bb3_p10_2, bb3_p10_3, bb3_p10_4, accept_terms, date_form)
												   VALUES ('".$denominacio."', ".$id_form.",".$usu_joomla.", 1, ".$bb3_p10_1.", ".$bb3_p10_2.", ".$bb3_p10_3.", ".$bb3_p10_4.", ".$terms.", NOW())");
			if ($query_insert) echo "ok";
			else echo "ko";
		}
		break;
	case 'bb3_p11':
		$bb3_p11_1 = $_POST['bb3_p11_1'];
		if ($id_form!=""){ // -->  UPDATE
			$query_update=mysqli_query($mysqli,"UPDATE icirchot_form_usu SET bb3_p11_1 = ".$bb3_p11_1." WHERE tipus=1 AND id_form = " . $id_form);
			if ($query_update) echo "ok";
			else echo "ko";
		}else{ // --> INSERT
			
			$last_id = mysqli_query($mysqli,"select max(id_form) as id from icirchot_form_usu");
			$id_form=1;
			if (mysqli_num_rows($last_id)>0) {
				$last_id_fetch=  mysqli_fetch_assoc($last_id);
				$id_form = $last_id_fetch["id"]+1;
			}
			$query_insert = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu (nom_companyia, id_form, id_usuari, tipus, bb3_p11_1, accept_terms, date_form)
												   VALUES ('".$denominacio."', ".$id_form.",".$usu_joomla.", 1, ".$bb3_p11_1.", ".$terms.", NOW())");
			if ($query_insert) echo "ok";
			else echo "ko";
		}
		break;
}
?>