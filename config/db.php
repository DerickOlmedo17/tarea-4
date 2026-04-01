<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "02_tareas";

$conexion = mysqli_connect($host, $user, $pass, $db);

if (!$conexion) {
    die("Error: " . mysqli_connect_error());
}
?>