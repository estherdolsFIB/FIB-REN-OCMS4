<?php
/**
 * Created by PhpStorm.
 * User: Ehtesham Mehmood
 * Date: 11/21/2014
 * Time: 1:13 AM
 */


 $host_name  = "localhost";
    $database   = "db609816589";
    $user_name  = "dbo609816589";
    $password   = "studiolum";

    //$socket  = "/tmp/mysql5.sock";

    $dbcon = mysqli_connect($host_name, $user_name, $password, $database, NULL);

    /*if(mysqli_connect_errno())
    {
    echo '<p>Verbindung zum MySQL Server fehlgeschlagen: '.mysqli_connect_error().'</p>';
    }
    else
    {
    echo '<p>Verbindung zum MySQL Server erfolgreich aufgebaut.</p>';
    }*/

mysqli_select_db($dbcon,"users");

?>