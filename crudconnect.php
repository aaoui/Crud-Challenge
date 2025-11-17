<?php
$host = 'localhost';
$database = 'crud_adil';    
$user = 'root';
$password = '';


// Verbinding maken
$conn = new mysqli($host, $user, $password, $database);

// Controleren op fouten
if ($conn->connect_error) {
    die("Verbinding mislukt: " . $conn->connect_error);
}
?>
