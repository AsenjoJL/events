<?php
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'events_db';
$port = 3307;

$connection = new mysqli($host, $user, $password, $database, $port);

if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}
?>

