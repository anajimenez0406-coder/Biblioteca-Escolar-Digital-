// 1. Función explícita para la acción de pasar el mouse (mouseover)
function resaltarProducto(evento) {
    var productDiv = evento.currentTarget;

    // Aplicar transformación de escala (5% más grande)
    productDiv.style.transform = "scale(1.05)";
    
    // Aumentar el tamaño del div un 5% basado en su ancho actual
    productDiv.style.width = (parseFloat(getComputedStyle(productDiv).width) * 1.05) + "px";

    // Cambiar el color del borde con classList
    productDiv.classList.remove('border-gray-400');
    productDiv.classList.add('border-red-500');

    // Agregar sombra con Tailwind usando classList
    productDiv.classList.add('shadow-2xl');
}

// 2. Función explícita para la acción de retirar el mouse (mouseout)
function normalizarProducto(evento) {
    var productDiv = evento.currentTarget;

    // Restaurar escala y tamaño original (256px corresponde a w-64 de Tailwind)
    productDiv.style.transform = "scale(1)";
    productDiv.style.width = "256px";

    // Restaurar el color del borde original
    productDiv.classList.remove('border-red-500');
    productDiv.classList.add('border-gray-400');

    // Eliminar la sombra adicional
    productDiv.classList.remove('shadow-2xl');
}

// 3. Enlace a componentes y asignación de eventos al cargar la página
window.addEventListener("DOMContentLoaded", function() {
    // Enlace a divisiones mediante ClassName
    var productos = document.getElementsByClassName('product-div');

    // Recorremos las divisiones para agregar los eventos mediante addEventListener
    for (var i = 0; i < productos.length; i++) {
        productos[i].addEventListener("mouseover", resaltarProducto);
        productos[i].addEventListener("mouseout", normalizarProducto);
    }
});