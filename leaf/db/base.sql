CREATE DATABASE IF NOT EXISTS leaf;
USE leaf;

CREATE TABLE fotos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_persona VARCHAR(100) NOT NULL,
    descripcion TEXT,
    extension VARCHAR(10) NOT NULL,
    fecha_subida TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    lat DECIMAL(9,6) NOT NULL,
    lon DECIMAL(9,6) NOT NULL
);
