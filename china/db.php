<?php
$host = 'localhost';
$user = 'root';
$pass = ''; 
$dbname = 'chinese_restaurant';

$mysqli = new mysqli($host, $user, $pass, $dbname);
if ($mysqli->connect_errno) {
    die("Error de conexión MySQL: " . $mysqli->connect_error);
}
$mysqli->set_charset('utf8mb4');
