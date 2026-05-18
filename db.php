<?php
$host = "localhost";
$port = "5432";
$dbname = "CarsBackEnd";
$user = "postgres";
$password = "karam12";
$conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");
if (!$conn) {
    die("Connection failed: " . pg_last_error());
}
?>