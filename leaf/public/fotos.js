// fotos.js - LEAF

// Función para cargar fotos desde el servidor
async function cargarFotos() {
    try {
        const response = await fetch('../api/listar_fotos.php');
        const fotos = await response.json();

        const contenedor = document.getElementById('contenedorFotos');

        if (!contenedor) return;

        contenedor.innerHTML = ''; // limpiar contenido

        fotos.forEach(foto => {
            const div = document.createElement('div');
            div.classList.add('foto-item', 'mb-3');

            div.innerHTML = `
                <img src="../uploads/${foto.id}.${foto.extension}" class="img-fluid mb-2" alt="${foto.descripcion}">
                <p><strong>${foto.nombre_persona}</strong>: ${foto.descripcion}</p>
            `;

            contenedor.appendChild(div);
        });
    } catch (error) {
        console.error("Error al cargar fotos:", error);
    }
}

// Ejecutar al cargar la página
document.addEventListener('DOMContentLoaded', cargarFotos);
