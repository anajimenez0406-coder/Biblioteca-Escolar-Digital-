@extends('layout')

@section('content')
    <section class="text-center mb-5 mt-4">
        <!-- Título de la página -->
        <h2 class="h2 font-bold mb-5 texto-cafe">Categorías: Selecciona una categoría para explorar los recursos disponibles</h2> <!---->

        <!-- Cuadrícula de Categorías (<article>) --> <!--[cite: 2]-->
        <article class="row justify-content-center">
            
            <!-- Bloque 1: Literatura -->
            <div class="col-md-3 m-3 p-4 bg-white shadow-sm rounded border border-warning">
                <!-- AQUÍ VA LA IMAGEN DE LITERATURA -->
                <img src="{{ asset('img/literatura.jpg') }}" class="img-fluid rounded mb-3 shadow-sm" alt="Literatura" style="height: 180px; width: 100%; object-fit: cover;">
                
                <h3 class="h4 font-bold texto-cafe mb-4">LITERATURA</h3> <!--[cite: 2]-->
                <a href="/catalogo" class="btn btn-naranja w-100">[ VER CATÁLOGO ]</a> <!--[cite: 2]-->
            </div>
            
            <!-- Bloque 2: Ciencia -->
            <div class="col-md-3 m-3 p-4 bg-white shadow-sm rounded border border-warning">
                <!-- AQUÍ VA LA IMAGEN DE CIENCIA -->
                <img src="{{ asset('img/ciencia.jpg') }}" class="img-fluid rounded mb-3 shadow-sm" alt="Ciencia" style="height: 180px; width: 100%; object-fit: cover;">
                
                <h3 class="h4 font-bold texto-cafe mb-4">CIENCIA Y TECNOLOGÍA</h3> <!--[cite: 2]-->
                <a href="/catalogo" class="btn btn-naranja w-100">[ VER CATÁLOGO ]</a> <!--[cite: 2]-->
            </div>
            
            <!-- Bloque 3: Matemáticas -->
            <div class="col-md-3 m-3 p-4 bg-white shadow-sm rounded border border-warning">
                <!-- AQUÍ VA LA IMAGEN DE MATEMÁTICAS -->
                <img src="{{ asset('img/matematicas.jpeg') }}" class="img-fluid rounded mb-3 shadow-sm" alt="Matemáticas" style="height: 180px; width: 100%; object-fit: cover;">
                
                <h3 class="h4 font-bold texto-cafe mb-4">MATEMÁTICAS</h3> <!--[cite: 2]-->
                <a href="/catalogo" class="btn btn-naranja w-100">[ VER CATÁLOGO ]</a> <!--[cite: 2]-->
            </div>
            
        </article>

    
    </section>
@endsection