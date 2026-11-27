@extends('layout')

@section('content')
    <section class="container mt-4">
        <h2 class="h2 font-bold texto-cafe mb-4">Resultados de búsqueda</h2> <!--[cite: 5]-->
        
        <article class="row">
            <!-- Resultado 1 -->
            <div class="col-12 mb-4">
                <div class="card p-3 shadow-sm border-start border-warning border-4 bg-white d-flex flex-row align-items-center">
                    <img src="{{ asset('img/principito.jpg') }}" class="img-fluid rounded me-4" alt="Portada" style="width: 100px; height: 140px; object-fit: cover;">
                    <div class="flex-grow-1">
                        <h3 class="h4 font-bold texto-cafe">EL PRINCIPITO</h3> <!--[cite: 5]-->
                        <p class="text-muted mb-1">AUTOR: Antoine de Saint-Exupéry</p> <!--[cite: 5]-->
                        <p class="text-muted mb-0">TIPO: Libro Digital</p> <!--[cite: 5]-->
                    </div>
                    <a href="/detalle_recurso" class="btn btn-naranja ms-4 px-4 py-2 font-bold">[ Ver detalle ]</a> <!--[cite: 5]-->
                </div>
            </div>

            <!-- Resultado 2 -->
            <div class="col-12 mb-4">
                <div class="card p-3 shadow-sm border-start border-warning border-4 bg-white d-flex flex-row align-items-center">
                    <img src="{{ asset('img/ciencia.jpg') }}" class="img-fluid rounded me-4" alt="Portada" style="width: 100px; height: 140px; object-fit: cover;">
                    <div class="flex-grow-1">
                        <h3 class="h4 font-bold texto-cafe">LIBRO DE CIENCIAS</h3> <!--[cite: 5]-->
                        <p class="text-muted mb-1">AUTOR: UNAM</p> <!--[cite: 5]-->
                        <p class="text-muted mb-0">TIPO: Video / Multimedia</p> <!--[cite: 5]-->
                    </div>
                    <a href="/detalle_recurso" class="btn btn-naranja ms-4 px-4 py-2 font-bold">[ Ver detalle ]</a> <!--[cite: 5]-->
                </div>
            </div>
        </article>

        
    </section>
@endsection