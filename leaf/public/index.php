<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>LEAF</title>

    <!-- Bootstrap CSS desde CDN -->
    <link 
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" 
      rel="stylesheet">

    <!-- Leaflet CSS desde CDN -->
    <link 
      rel="stylesheet" 
      href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <!-- Tus estilos -->
    <link rel="stylesheet" href="css/estilos.css">
    <style>
        #mapa { height: 400px; width: 100%; margin-bottom: 20px; }
    </style>
</head>
<body>
<div class="container mt-4">
    <h1 class="mb-4">🌿 LEAF by chicatanas </h1>

    <!-- MAPA -->
    <div id="mapa"></div>

    <!-- FORMULARIO DE SUBIDA DE FOTOS -->
    <div class="card mb-4">
        <div class="card-header">📸 Subir foto en el mapa</div>
        <div class="card-body">
            <form id="formSubirFoto" action="../api/subir_foto.php" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre</label>
                    <input type="text" class="form-control" id="nombre" name="nombre_persona" required>
                </div>

                <div class="mb-3">
                    <label for="descripcion" class="form-label">Descripción</label>
                    <textarea class="form-control" id="descripcion" name="descripcion" rows="2" required></textarea>
                </div>

                <div class="mb-3">
                    <label for="foto" class="form-label">Selecciona una foto</label>
                    <input type="file" class="form-control" id="foto" name="foto" accept="image/*" required>
                </div>

                <!-- coordenadas ocultas -->
                <input type="hidden" id="lat" name="lat">
                <input type="hidden" id="lon" name="lon">

                <button type="submit" class="btn btn-success">Subir foto</button>
            </form>
        </div>
    </div>

    

    <!-- SECCIÓN DE GRÁFICAS -->
    <div class="card mb-4">
        <div class="card-header">📊 Gráficas meteorológicas</div>
        <div class="card-body">

            <!-- SELECTOR DE VARIABLE -->
            <div class="mb-3">
                <label class="form-label"><strong>Elige la variable para la gráfica:</strong></label>
                <div class="btn-group" role="group" aria-label="Selector de variables">
                    <button type="button" class="btn btn-primary" onclick="cargarGrafica('temperatura')">🌡 Temperatura</button>
                </div>
            </div>

            <canvas id="grafica"></canvas>
        </div>
    </div>

    <!-- SECCIÓN DE FOTOS SUBIDAS -->
    <div class="card mb-4">
        <div class="card-header">📸 Fotos subidas por los usuarios</div>
        <div class="card-body" id="contenedorFotos">
            <!-- Las fotos se cargarán aquí dinámicamente con fotos.js -->
        </div>
    </div>

</div>

<!-- Leaflet JS desde CDN -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<!-- Bootstrap Bundle JS desde CDN (incluye Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Tus scripts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="graficas.js"></script>
<script src="prediccion.js"></script>
<script src="fotos.js"></script>
<script src="mapa.js"></script>
</body>
</html>
