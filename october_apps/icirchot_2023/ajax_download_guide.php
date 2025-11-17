<?php
include_once('../../config_impulsa/config_recursos.php');
$name = $_POST['name'];
$surnames = $_POST['surnames'];
$company = $_POST['company'];
$position = $_POST['position'];
$email = $_POST['email'];
$id_joomla = $_POST['id_joomla'];

$query_insert_form = mysqli_query($mysqli, "INSERT INTO  icirchot_download_guide 
                                            (name, surname, company, 
                                            position, email, id_joomla, download_date)
                                            VALUES 
                                            ('".$name."', '".$surnames."', '".$company."',
                                            '".$position."', '".$email."', ".$id_joomla.", NOW())");

if ($query_insert_form) echo "ok";
else echo "ko";
?>