@extends('layout')

@section('content')
    <div class="row mt-4">
        <!-- Barra Lateral (<aside>) -->
        <aside class="col-md-3 bg-white p-4 shadow-sm rounded border border-warning h-100">
            <h3 class="h5 font-bold texto-cafe mb-4">Información de recurso</h3>
            
            <p class="font-bold texto-cafe mb-1">Disponibilidad:</p>
            <p class="text-success mb-3">Disponible para lectura en línea</p>
            
            <p class="font-bold texto-cafe mb-1">Tipo de recurso:</p>
            <p class="text-muted mb-3">Libro Digital interactivo</p>

            <p class="font-bold texto-cafe mb-1">Ficha Técnica:</p>
            <ul class="text-muted small ps-3">
                <li><strong>Idioma:</strong> Español</li>
                <li><strong>Páginas:</strong> 120 (Aprox)</li>
                <li><strong>Categoría:</strong> {{ $datos['categoria'] }}</li>
            </ul>
        </aside>

        <!-- Área Central (<main>, <section>) -->
        <section class="col-md-9 px-4">
            <p class="text-muted mb-4">
                <a href="/" class="text-decoration-none text-muted hover-text-cafe">Inicio</a> > 
                <a href="/catalogo" class="text-decoration-none text-muted hover-text-cafe">Catálogo</a> > Detalle
            </p>
            
            <article class="card p-4 shadow-sm border-0 bg-white">
                <div class="row">
                    <div class="col-md-4 text-center">
                        <!-- La imagen ahora es dinámica -->
                        <img src="{{ asset('img/' . $datos['imagen']) }}" class="img-fluid rounded mb-3 shadow" alt="Portada de {{ $datos['titulo'] }}" style="max-height: 350px; object-fit: cover;">
                        <a href="/catalogo" class="btn btn-naranja btn-lg w-100 font-bold mt-2">[ Consultar Recurso ]</a>
                    </div>
                    
                    <div class="col-md-8">
                        <!-- El Título y Autor son dinámicos -->
                        <h2 class="h1 font-bold texto-cafe mb-3">{{ $datos['titulo'] }}</h2>
                        <h3 class="h5 font-bold texto-cafe mb-3">AUTOR: <span class="font-light">{{ $datos['autor'] }}</span></h3>
                        
                        <div class="d-flex mb-4">
                            <span class="badge bg-warning text-dark me-2 px-3 py-2">Categoría: {{ $datos['categoria'] }}</span>
                            <span class="badge bg-secondary px-3 py-2">Grado: Todos los grados</span>
                        </div>
                        
                        <h4 class="h5 font-bold texto-cafe mt-4">Descripción general:</h4>
                        <!-- La sinopsis es dinámica -->
                        <p class="texto-cafe font-light mb-4" style="text-align: justify;">
                            {{ $datos['sinopsis'] }}
                        </p>

                        <h4 class="h5 font-bold texto-cafe mt-4 border-top pt-4">Reseñas de la comunidad estudiantil:</h4>
                        <div class="bg-light p-3 rounded mb-3 border">
                            <p class="mb-1 font-bold texto-cafe">Estudiante Anónimo <span class="text-warning">★★★★★</span></p>
                            <p class="text-muted small mb-0">"Un recurso excelente. La digitalización es muy clara y la plataforma me permitió leer este material específico sin problemas."</p>
                        </div>
                    </div>
                </div>
            </article>

            
    </div>
@endsection