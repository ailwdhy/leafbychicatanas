// graficas.js - versión enfocada solo en las gráficas dinámicas

let graficaActual = null; // Referencia a la gráfica activa

// === 1. Calcular fechas (ayer y hoy) ===
function getFechasAyerHoy() {
    const hoy = new Date();
    const ayer = new Date();
    ayer.setDate(hoy.getDate() - 1);
    const formato = d => d.toISOString().slice(0, 10);
    return {
        fecha_inicio: formato(ayer),
        fecha_fin: formato(hoy)
    };
}

// === 2. Obtener datos desde PHP (Meteomatics) ===
async function obtenerDatos(variable) {
    try {
        const { fecha_inicio, fecha_fin } = getFechasAyerHoy();

        // Log de fechas
        console.log("Fecha inicio:", fecha_inicio, "Fecha fin:", fecha_fin);

        // Obtén lat/lon de inputs o usa valores por defecto
        let lat, lon;
        try {
            lat = document.getElementById('lat')?.value || 17;
            lon = document.getElementById('lon')?.value || -96.5;
            console.log("Latitud:", lat, "Longitud:", lon);
        } catch (e) {
            console.error("Error obteniendo lat/lon:", e);
            lat = 17;
            lon = -96.5;
        }

        const url = `../api/obtener_datos.php?variable=${variable}&fecha_inicio=${fecha_inicio}&fecha_fin=${fecha_fin}&lat=${lat}&lon=${lon}`;
        console.log("URL de petición:", url);

        let response, texto;
        try {
            response = await fetch(url);
            texto = await response.text();
            console.log("Respuesta cruda del backend:", texto);
        } catch (e) {
            console.error("Error en fetch:", e);
            return { error: "Error en fetch" };
        }

        if (texto.trim().startsWith("<") || texto.trim() === "") {
            console.error("❌ El servidor devolvió HTML o vacío. Respuesta:");
            console.log(texto);
            alert("Error: el servidor devolvió HTML o vacío. Revisa el archivo obtener_datos.php o la API de Meteomatics.");
            return { error: "Respuesta HTML o vacía" };
        }

        let data;
        try {
            data = JSON.parse(texto);
            console.log("JSON parseado:", data);
        } catch (e) {
            console.error("Error parseando JSON:", e, "Texto:", texto);
            return { error: "Error parseando JSON" };
        }

        return data;
    } catch (error) {
        console.error("❌ Error inesperado en obtenerDatos:", error);
        return { error: "Error inesperado" };
    }
}

// === 3. Dibujar la gráfica en el canvas ===
function dibujarGrafica(variable, datos) {
    const ctx = document.getElementById('grafica').getContext('2d');

    if (!Array.isArray(datos) || datos.length === 0) {
        alert("No se recibieron datos válidos para la gráfica.");
        return;
    }

    // Extraer etiquetas (fechas) y valores según variable
    const etiquetas = datos.map(d => d.fecha);
    let valores = [];

    switch (variable) {
        case 'temperatura':
        case 'sensacion':
        default:
            valores = datos.map(d => d.valor || 0);
    }

    // Destruir la gráfica anterior si existe
    if (graficaActual) graficaActual.destroy();

    // Crear nueva gráfica con Chart.js
    graficaActual = new Chart(ctx, {
        type: 'line',
        data: {
            labels: etiquetas,
            datasets: [{
                label: `📊 ${variable.toUpperCase()}`,
                data: valores,
                borderColor: '#007bff',
                backgroundColor: 'rgba(0,123,255,0.2)',
                borderWidth: 2,
                tension: 0.3,
                pointRadius: 3,
                fill: true
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top' },
                title: { display: true, text: `Gráfica de ${variable}` }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: { display: true, text: 'Valor' }
                },
                x: {
                    title: { display: true, text: 'Fecha' }
                }
            }
        }
    });
}

// === 4. Función principal para mostrar gráfica ===
async function mostrarGrafica(variable) {
    const datos = await obtenerDatos(variable);
    
    if (datos && !datos.error) {
        dibujarGrafica(variable, datos);
    } else {
        console.error("No se pudieron mostrar los datos:", datos);
    }
}

// === 5. Conexión con botones del HTML ===
window.cargarGrafica = mostrarGrafica;

// === 6. Cargar una gráfica por defecto (temperatura) ===
document.addEventListener('DOMContentLoaded', () => {
    mostrarGrafica('temperatura');
});