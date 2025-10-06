// mapa.js - LEAF

// Coordenadas iniciales por defecto: Oaxaca
let latInicial = 17;
let lonInicial = -96.5;

// Variable global para la gráfica seleccionada
window.variableActual = 'temperatura';

// Crear mapa
const mapa = L.map('mapa').setView([latInicial, lonInicial], 8);

// Añadir capa OpenStreetMap
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors'
}).addTo(mapa);

// Marcador
let marcador = L.marker([latInicial, lonInicial], {draggable:true}).addTo(mapa);

// Función para actualizar campos ocultos del formulario
function actualizarCampos(lat, lon) {
    document.getElementById('lat').value = lat;
    document.getElementById('lon').value = lon;
}

// Inicializar campos
actualizarCampos(latInicial, lonInicial);

// Función para cambiar la variable de la gráfica
window.seleccionarVariable = function(variable) {
    window.variableActual = variable;
    if (window.cargarGrafica) {
        window.cargarGrafica(window.variableActual);
    }
}

// Intentar usar geolocalización del navegador
if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(
        function(position) {
            latInicial = position.coords.latitude;
            lonInicial = position.coords.longitude;
            mapa.setView([latInicial, lonInicial], 12);
            marcador.setLatLng([latInicial, lonInicial]);
            actualizarCampos(latInicial, lonInicial);
            if (window.cargarGrafica) {
                window.cargarGrafica(window.variableActual);
            }
        },
        function(error) {
            if (window.cargarGrafica) {
                window.cargarGrafica(window.variableActual);
            }
        }
    );
} else {
    if (window.cargarGrafica) {
        window.cargarGrafica(window.variableActual);
    }
}

// Evento click en mapa para mover marcador y actualizar gráfica
mapa.on('click', async function(e) {
    const { lat, lng } = e.latlng;
    marcador.setLatLng([lat, lng]);
    actualizarCampos(lat, lng);
    if (window.enviarDatosAPI) {
        try {
        } catch(err) {
            console.error("Error al enviar datos desde click:", err);
        }
    }
    if (window.cargarGrafica) {
        window.cargarGrafica(window.variableActual);
    }
});


// Evento drag del marcador para actualizar gráfica
marcador.on('moveend', function(e) {
    const { lat, lng } = marcador.getLatLng();
    actualizarCampos(lat, lng);
    if (window.cargarGrafica) {
        window.cargarGrafica(window.variableActual);
    }
});

// Cargar gráfica por defecto al cargar la página
document.addEventListener('DOMContentLoaded', () => {
    if (window.cargarGrafica) {
        window.cargarGrafica(window.variableActual);
    }
});
