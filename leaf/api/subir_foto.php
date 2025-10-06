<?php
// subir_foto.php - LEAF

require_once "../config/config.php";
require_once "../db/conexion.php";

// Verificar que se envió el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre_persona = $_POST['nombre_persona'] ?? '';
    $descripcion    = $_POST['descripcion'] ?? '';
    $lat            = $_POST['lat'] ?? '';
    $lon            = $_POST['lon'] ?? '';
    $foto           = $_FILES['foto'] ?? null;

    // Validaciones básicas
    if (!$nombre_persona || !$descripcion || !$lat || !$lon || !$foto) {
        die("¡ERROR!!! Todos los campos son obligatorios.");
    }

    // Validar tipo de archivo (solo imágenes)
    $extensiones_permitidas = ['jpg','jpeg','png','gif'];
    $info = pathinfo($foto['name']);
    $extension = strtolower($info['extension']);

    if (!in_array($extension, $extensiones_permitidas)) {
        die("¡ERROR!!! Solo se permiten imágenes: jpg, jpeg, png, gif.");
    }

    // Insertar información en la base de datos
    $stmt = $conexion->prepare("INSERT INTO fotos (nombre_persona, descripcion, extension, lat, lon) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssdd", $nombre_persona, $descripcion, $extension, $lat, $lon);

    if ($stmt->execute()) {
        $id = $stmt->insert_id; // ID generado para el archivo
        $nombre_archivo = $id . "." . $extension;
        $ruta_final = $ruta_uploads . $nombre_archivo;

        // Mover archivo a carpeta uploads
        if (move_uploaded_file($foto['tmp_name'], $ruta_final)) {
            echo "Foto subida correctamente con ID $id";
        } else {
            die("¡ERROR!!! No se pudo guardar la foto en el servidor.");
        }
    } else {
        die("¡ERROR!!! No se pudo guardar la información en la base de datos.");
    }

    $stmt->close();
    $conexion->close();
} else {
    die("¡ERROR!!! Método no permitido.");
}
?>
