<?php
$servername = 'localhost';
$username = 'root';
$password = '';
$database = 'u182842532_vwm';

try {
    $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    $error = $e;
}


?>