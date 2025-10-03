<?php
$server = "localhost";
$username = "root";
$password = "";
$database = "draftmartinez";
$db = mysqli_connect($server, $username, $password, $database);
mysqli_query($db, "SET NAMES 'utf-8'");



//Iniciar la sesión
session_start();
?>