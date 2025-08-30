<?php
$host = "localhost:8889";  
$dbUser = "root";        
$password = "root";    
$dbname = "methods_db";

// Connessione al db
$mysqli = new mysqli($host, $dbUser, $password, $dbname);

if ($mysqli->connect_error) {
    die("Connessione fallita: " . $mysqli->connect_error);
}

?>
