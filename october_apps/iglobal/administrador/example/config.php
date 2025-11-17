<?php
	
/*sql_host =     "localhost";      
$sql_username = "root";    
$sql_password = "";       
$sql_database = "impulsa";    */  

$sql_host =     "localhost";      
$sql_username = "dbo751361933";    
$sql_password = "studiolum";       
$sql_database = "db751361933";  

$mysqli = new mysqli($sql_host , $sql_username , $sql_password , $sql_database );


/* check connection */
if ($mysqli->connect_errno) {
    printf("Connect failed: %s\n", $mysqli->connect_error);
    exit();
}


function getCategories(){
	global $mysqli;
	$result  = $mysqli->query ('select id,category_name from categories' );
	//$categories = $result->fetch_all ( MYSQLI_ASSOC );
	$options = array();
	$options[''] = '';
	while ($v = $result->fetch_assoc()) {
		$options[$v['id']] = $v['category_name'];
	}

	return $options;
}
?>
