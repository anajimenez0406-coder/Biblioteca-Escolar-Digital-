// Función explícita para filtrar
function filtrarArticulos(categoriaSeleccionada) {
    // Enlace a divisiones mediante ClassName
    var elementos = document.getElementsByClassName('libro-item');

    for (var i = 0; i < elementos.length; i++) {
        var elemento = elementos[i];

        if (categoriaSeleccionada === 'todas' || elemento.classList.contains(categoriaSeleccionada)) {
            // Ocultar y mostrar mediante el uso de classList (usando 'd-none' de Bootstrap)
            elemento.classList.remove('d-none');
        } else {
            elemento.classList.add('d-none');
        }
    }
}

// Función explícita para el evento de clic
function gestionarClick(evento) {
    // Hacer uso del atributo data-
    var categoria = evento.target.getAttribute('data-categoria');
    filtrarArticulos(categoria);
}

// Agregar evento mediante addEventListener
window.addEventListener('DOMContentLoaded', function() {
    // Enlace a componentes mediante ById
    var btnTodas = document.getElementById('btn-todas');
    var btnLiteratura = document.getElementById('btn-literatura');
    var btnCiencia = document.getElementById('btn-ciencia');
    var btnMatematicas = document.getElementById('btn-matematicas');

    if(btnTodas) btnTodas.addEventListener('click', gestionarClick);
    if(btnLiteratura) btnLiteratura.addEventListener('click', gestionarClick);
    if(btnCiencia) btnCiencia.addEventListener('click', gestionarClick);
    if(btnMatematicas) btnMatematicas.addEventListener('click', gestionarClick);
});