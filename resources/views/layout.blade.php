<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca Escolar Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .bg-terracota { background-color: #C85A17 !important; color: white; }
        .bg-crema { background-color: #FDFBF7 !important; }
        .texto-cafe { color: #2B1B10 !important; }
        .btn-naranja { background-color: #FF8C00 !important; color: white; font-weight: bold; }
    </style>
</head>
<body class="bg-crema texto-cafe d-flex flex-column min-vh-100">

    <!-- MENÚ SUPERIOR -->
    <header class="bg-terracota p-3">
        <nav class="container d-flex justify-content-between align-items-center">
            <h1 class="h3 font-bold mb-0">Biblioteca Escolar Digital</h1> 
            <div>
                <a href="/" class="text-white text-decoration-none m-2">INICIO</a> 
                <a href="/categorias" class="text-white text-decoration-none m-2">CATEGORÍAS</a> 
                <a href="/catalogo" class="text-white text-decoration-none m-2">CATÁLOGO</a> 
                <a href="/unam" class="text-white text-decoration-none m-2">UNAM</a> 
                <a href="/colecciones" class="text-white text-decoration-none m-2">COLECCIONES</a> 
            </div>
        </nav>
    </header>

    <!-- CONTENIDO CENTRAL DE CADA PÁGINA -->
    <main class="container flex-grow-1 p-4">
        @yield('content')
    </main>

    <!-- PIE DE PÁGINA (Con Derechos de Autor, Aviso Legal y Contacto) -->
    <footer class="bg-terracota p-3 text-center mt-auto">
        <p class="mb-1 font-light">&copy; {{ date('Y') }} Biblioteca Escolar Digital. Todos los derechos reservados.</p>
        <div>
            <a href="/nosotros" class="text-white text-decoration-none small m-2">Nosotros</a> | 
            <a href="/contacto" class="text-white text-decoration-none small m-2">Contacto y Cuestionario</a> | 
            <a href="/aviso-legal" class="text-white text-decoration-none small m-2">Aviso Legal y Privacidad</a>
        </div>
    </footer>

</body>
</html>