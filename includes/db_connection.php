<?php 
$server_name = 'localhost';
$host_name = 'root';
$password = '';
$db_name = 'event_db';

$conn = mysqli_connect($server_name, $host_name, $password, $db_name) or die("Connection failed: " . mysqli_connect_error());

?>

