@extends('layout')

@section('content')
    <!-- Banner Principal con imagen de fondo -->
    <section class="p-5 text-center rounded mb-4" style="background-image: url('{{ asset('img/banner.jpg') }}'); background-size: cover; background-position: center; color: white;">
        <div class="p-4 rounded d-inline-block" style="background-color: rgba(43, 27, 16, 0.7);">
            <h2 class="h1 font-bold">Consulta libros y recursos digitales de forma sencilla</h2>
            <a href="/catalogo" class="btn btn-naranja mt-3">Explorar catálogo</a>
        </div>
    </section>

    <!-- Sección Novedades -->
    <section class="text-center mb-5">
        <h3 class="h3 font-bold mb-4 texto-cafe">CATÁLOGO | COLECCIONES | BÚSQUEDA</h3>
        
        <article class="row justify-content-center">
            
            <!-- Libro 1 -->
            <div class="col-md-3 m-2">
                <div class="card p-3 shadow-sm border-0 border-bottom border-warning border-4 bg-white">
                    <img src="{{ asset('img/elprincipito.jpg') }}" class="img-fluid rounded mb-3 shadow-sm" alt="Portada 1" style="height: 250px; object-fit: cover;">
                    <a href="/detalle/principito" class="btn btn-naranja w-100">[ VER MÁS ]</a>
                </div>
            </div>
            
            <!-- Libro 2 -->
            <div class="col-md-3 m-2">
                <div class="card p-3 shadow-sm border-0 border-bottom border-warning border-4 bg-white">
                    <img src="{{ asset('img/quijote.jpg') }}" class="img-fluid rounded mb-3 shadow-sm" alt="Portada 2" style="height: 250px; object-fit: cover;">
                    <a href="/detalle/quijote" class="btn btn-naranja w-100">[ VER MÁS ]</a>
                </div>
            </div>
            
            <!-- Libro 3 -->
            <div class="col-md-3 m-2">
                <div class="card p-3 shadow-sm border-0 border-bottom border-warning border-4 bg-white">
                    <img src="{{ asset('img/ciencia.jpg') }}" class="img-fluid rounded mb-3 shadow-sm" alt="Portada 3" style="height: 250px; object-fit: cover;">
                    <a href="/detalle/ciencia" class="btn btn-naranja w-100">[ VER MÁS ]</a>
                </div>
            </div>
            
        </article>
    </section>
@endsection