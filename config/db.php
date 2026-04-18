\\ Codigo que conecta el proyecto con la base de datos
<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "smile_db";

$conexion = mysqli_connect($host, $user, $pass, $db);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

// Configurar caracteres para que se vean bien los acentos y la ñ
mysqli_set_charset($conexion, "utf8");
?>