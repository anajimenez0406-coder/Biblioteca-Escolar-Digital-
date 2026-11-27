@extends('layout')

@section('content')
    <section class="container mt-4 text-center">
        <!-- Título y Ruta -->
        <div class="mb-5 text-start">
            <h2 class="h2 font-bold texto-cafe">Libros Digitales</h2>
            <p class="text-muted">Inicio UNAM > Colecciones > Libros</p>
        </div>

        <!-- Cuadrícula de Libros -->
        <article class="row justify-content-center">
            
            <!-- Libro UNAM 1 -->
            <div class="col-md-3 mb-4 mx-2">
                <div class="card p-3 shadow-sm border-0 bg-white">
                    <img src="{{ asset('img/elprincipito.jpg') }}" class="img-fluid rounded mb-3" alt="Libro 1" style="height: 250px; object-fit: cover; background-color:#e9ecef;">
                    <p class="font-bold texto-cafe mb-3">AUTOR: _____________</p>
                    <!-- Enlace corregido -->
                    <a href="/detalle/principito" class="btn btn-naranja w-100">[ Ver recurso ]</a>
                </div>
            </div>

            <!-- Libro UNAM 2 -->
            <div class="col-md-3 mb-4 mx-2">
                <div class="card p-3 shadow-sm border-0 bg-white">
                    <img src="{{ asset('img/quijote.jpg') }}" class="img-fluid rounded mb-3" alt="Libro 2" style="height: 250px; object-fit: cover; background-color:#e9ecef;">
                    <p class="font-bold texto-cafe mb-3">AUTOR: _____________</p>
                    <!-- Enlace corregido -->
                    <a href="/detalle/quijote" class="btn btn-naranja w-100">[ Ver recurso ]</a>
                </div>
            </div>

            <!-- Libro UNAM 3 -->
            <div class="col-md-3 mb-4 mx-2">
                <div class="card p-3 shadow-sm border-0 bg-white">
                    <img src="{{ asset('img/ciencia.jpg') }}" class="img-fluid rounded mb-3" alt="Libro 3" style="height: 250px; object-fit: cover; background-color:#e9ecef;">
                    <p class="font-bold texto-cafe mb-3">AUTOR: _____________</p>
                    <!-- Enlace corregido -->
                    <a href="/detalle/ciencia" class="btn btn-naranja w-100">[ Ver recurso ]</a>
                </div>
            </div>

        </article>
    </section>
@endsection