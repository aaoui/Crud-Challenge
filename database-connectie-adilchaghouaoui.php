<?php


    $host = 'localhost';
    $db   = '2217483-database1';
    $user = 'Adilchag';
    $pass = 'Dilichag2007';




$dsn = "mysql:host=$host;dbname=$db;";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_SILENT,
];

$pdo = new PDO($dsn, $user, $pass, $options);
