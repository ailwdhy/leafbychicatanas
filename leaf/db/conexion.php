<?php
// conexion.php - LEAF

$host = "localhost";      // usualmente localhost en XAMPP
$usuario_db = "root";     // tu usuario de MySQL
$clave_db = "";           // tu contraseña de MySQL
$nombre_db = "leaf";      // nombre de la base de datos

// Crear conexión
$conexion = new mysqli($host, $usuario_db, $clave_db, $nombre_db);

// Revisar conexión
if ($conexion->connect_error) {
    die("¡ERROR DE CONEXIÓN A DB!!!: " . $conexion->connect_error);
}

// Función opcional para cerrar conexión
function cerrarConexion($conexion) {
    $conexion->close();
}
?>
