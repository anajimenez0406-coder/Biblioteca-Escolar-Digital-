@extends('layout')

@section('content')
    <section class="container mt-4">
        <p class="text-muted mb-4">Inicio > Búsqueda > Detalle del recurso</p> <!--[cite: 5]-->
        <h2 class="h2 font-bold texto-cafe mb-4">Detalle del recurso</h2> <!--[cite: 5]-->
        
        <article class="card p-4 shadow-sm border-0 bg-white">
            <div class="row">
                <!-- Zona Multimedia: Integración de Video -->
                <div class="col-md-6 text-center">
                    <div class="ratio ratio-16x9 mb-3 shadow-sm rounded">
                        <video controls class="w-100 rounded">
                            <source src="{{ asset('video/recurso_educativo.mp4') }}" type="video/mp4">
                            Tu navegador no soporta reproducción de video.
                        </video>
                    </div>
                    <p class="text-muted font-light small">Video documental de la colección.</p>
                </div>
                
                <div class="col-md-6">
                    <h3 class="h1 font-bold texto-cafe mb-3">CIENCIAS EXACTAS</h3> <!--[cite: 5]-->
                    <h4 class="h5 font-bold texto-cafe">AUTOR: <span class="font-light">Investigadores UNAM</span></h4> <!--[cite: 5]-->
                    <p class="text-muted mb-1">TIPO DE RECURSO: Multimedia / Video</p> <!--[cite: 5]-->
                    <p class="text-muted mb-4">COLECCIÓN: Acervo Histórico</p> <!--[cite: 5]-->
                    
                    <h5 class="font-bold texto-cafe">DESCRIPCIÓN:</h5> <!--[cite: 5]-->
                    <p class="texto-cafe font-light mb-4">Este material audiovisual interactivo explica los fundamentos de la materia a través de una experiencia inmersiva para el usuario final.</p>
                    
                    <button class="btn btn-naranja btn-lg w-100 font-bold">[ CONSULTAR RECURSO ]</button> <!--[cite: 5]-->
                </div>
            </div>
        </article>

    
    </section>
@endsection