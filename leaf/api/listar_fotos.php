<?php
// listar_fotos.php - LEAF

require_once "../db/conexion.php";

// Consulta todas las fotos
$query = "SELECT id, nombre_persona, descripcion, extension FROM fotos ORDER BY id DESC";
$result = $conexion->query($query);

$fotos = [];

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $fotos[] = [
            "id" => $row['id'],
            "nombre_persona" => $row['nombre_persona'],
            "descripcion" => $row['descripcion'],
            "extension" => $row['extension']
        ];
    }
}

// Devolver JSON
header('Content-Type: application/json');
echo json_encode($fotos);

$conexion->close();
?>
