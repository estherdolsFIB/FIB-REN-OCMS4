<?php 
 
// Load the database configuration file 
$sql_host =     "impulsa-balears.rwdesarrollos.es";      
$sql_username = "impulsa";    
$sql_password = "impulsa2022_";       
$sql_database = "rwdesarr_impulsa";  

$mysqli_rw = new mysqli($sql_host , $sql_username , $sql_password , $sql_database );
 
// Fetch records from database 
$query = $mysqli_rw->query("SELECT id, joomla_id FROM rw_impulsabalears_profiles ORDER BY id ASC"); 
 
if($query->num_rows > 0){ 
    $delimiter = ","; 
    $filename = "user_ocms_" . date('Y-m-d') . ".csv"; 
     
    // Create a file pointer 
    $f = fopen('php://memory', 'w'); 
     
    // Set column headers 
    $fields = array('ID', 'JOOMLA ID'); 
    fputcsv($f, $fields, $delimiter); 
     
    // Output each row of the data, format line as csv and write to file pointer 
    while($row = $query->fetch_assoc()){ 
        
        $lineData = array($row['id'], $row['joomla_id']); 
        fputcsv($f, $lineData, $delimiter); 
    } 
     
    // Move back to beginning of file 
    fseek($f, 0); 
     
    // Set headers to download file rather than displayed 
    header('Content-Type: text/csv'); 
    header('Content-Disposition: attachment; filename="' . $filename . '";'); 
     
    //output all remaining data on a file pointer 
    fpassthru($f); 
} 
exit; 
 
?>