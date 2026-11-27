var categoriaBotonActiva = 'todas';

// Función explícita para procesar todos los filtros y la búsqueda
function procesarFiltros() {
    var libros = document.getElementsByClassName('libro-item');
    var checkboxes = document.getElementsByClassName('check-sub');
    var checkTodos = document.getElementById('check-todos');
    
    // Obtener texto del buscador (Actividad 15)
    var inputBusqueda = document.getElementById('input-busqueda');
    var textoBuscado = inputBusqueda.value.toLowerCase().trim();

    var seleccionLiteratura = [];
    var seleccionCiencia = [];
    var seleccionMatematicas = [];
    var hayCheckActivo = false;

    // Recolectar checkboxes
    for (var i = 0; i < checkboxes.length; i++) {
        if (checkboxes[i].checked) {
            hayCheckActivo = true;
            var catMadre = checkboxes[i].getAttribute('data-categoria');
            var valor = checkboxes[i].value;

            if (catMadre === 'literatura') seleccionLiteratura.push(valor);
            if (catMadre === 'ciencia') seleccionCiencia.push(valor);
            if (catMadre === 'matematicas') seleccionMatematicas.push(valor);
        }
    }

    // Evaluar divisiones (libros)
    for (var i = 0; i < libros.length; i++) {
        var libro = libros[i];
        var debeMostrarse = true;

        // 1. Filtro del Buscador por Nombre en las clases (Actividad 15)
        if (textoBuscado !== '') {
            // Verifica si el nombre agregado al class coincide con lo escrito
            if (!libro.className.toLowerCase().includes(textoBuscado)) {
                debeMostrarse = false;
            }
        }

        // 2. Filtro del Botón Superior
        if (categoriaBotonActiva !== 'todas') {
            if (!libro.classList.contains(categoriaBotonActiva)) debeMostrarse = false;
        }

        // 3. Filtro de Subcategorías (Checkboxes)
        if (hayCheckActivo && !checkTodos.checked) {
            if (seleccionLiteratura.length > 0) {
                var tieneLit = false;
                for (var j = 0; j < seleccionLiteratura.length; j++) {
                    if (libro.classList.contains(seleccionLiteratura[j])) tieneLit = true;
                }
                if (!tieneLit) debeMostrarse = false;
            }
            if (seleccionCiencia.length > 0) {
                var tieneCie = false;
                for (var j = 0; j < seleccionCiencia.length; j++) {
                    if (libro.classList.contains(seleccionCiencia[j])) tieneCie = true;
                }
                if (!tieneCie) debeMostrarse = false;
            }
            if (seleccionMatematicas.length > 0) {
                var tieneMat = false;
                for (var j = 0; j < seleccionMatematicas.length; j++) {
                    if (libro.classList.contains(seleccionMatematicas[j])) tieneMat = true;
                }
                if (!tieneMat) debeMostrarse = false;
            }
        }

        // Ocultar y mostrar mediante uso de clase CSS
        if (debeMostrarse) {
            libro.classList.remove('d-none');
        } else {
            libro.classList.add('d-none');
        }
    }
}

// Asignar eventos mediante addEventListener
window.addEventListener('DOMContentLoaded', function() {
    
    // Evento de búsqueda por teclado (Actividad 15)
    var inputBusqueda = document.getElementById('input-busqueda');
    if (inputBusqueda) {
        inputBusqueda.addEventListener('keyup', procesarFiltros);
    }

    // Eventos de botones
    var btnCategorias = document.getElementsByClassName('btn-cat');
    for (var b = 0; b < btnCategorias.length; b++) {
        btnCategorias[b].addEventListener('click', function(evento) {
            categoriaBotonActiva = evento.target.getAttribute('data-categoria');
            procesarFiltros();
        });
    }

    // Evento Checkbox Todos
    var checkTodos = document.getElementById('check-todos');
    if (checkTodos) {
        checkTodos.addEventListener('change', function(evento) {
            if (evento.target.checked) {
                var checksSub = document.getElementsByClassName('check-sub');
                for (var i = 0; i < checksSub.length; i++) {
                    checksSub[i].checked = false;
                }
                procesarFiltros();
            }
        });
    }

    // Eventos Checkboxes laterales
    var checksSub = document.getElementsByClassName('check-sub');
    for (var i = 0; i < checksSub.length; i++) {
        checksSub[i].addEventListener('change', function() {
            var elCheckTodos = document.getElementById('check-todos');
            if (elCheckTodos) elCheckTodos.checked = false;
            procesarFiltros();
        });
    }
});