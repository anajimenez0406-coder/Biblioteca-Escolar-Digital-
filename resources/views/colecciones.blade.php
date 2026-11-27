@extends('layout')

@section('content')
    <section class="container mt-4">
        <div class="mb-5">
            <h2 class="h2 font-bold texto-cafe">Colecciones Digitales: Explora las colecciones disponibles</h2>
            <p class="text-muted">Inicio UNAM > Colecciones</p>
        </div>

        <article class="row">
            <div class="col-12 mb-4">
                <div class="card p-4 shadow-sm border-0 border-start border-warning border-4 bg-white d-flex flex-row align-items-center">
                    <img src="{{ asset('img/coleccion1.png') }}" alt="Colección 1" style="width: 150px; height: 100px; object-fit: cover;" class="rounded me-4">
                    <div class="flex-grow-1">
                        <h3 class="h4 font-bold texto-cafe">[COLECCIÓN 1]</h3>
                        <p class="text-muted mb-0">Descripción breve de los recursos que se pueden encontrar en esta colección universitaria.</p>
                    </div>
                    <a href="/libros" class="btn btn-naranja ms-4 px-4 py-2">[ Explorar ]</a>
                </div>
            </div>

            <div class="col-12 mb-4">
                <div class="card p-4 shadow-sm border-0 border-start border-warning border-4 bg-white d-flex flex-row align-items-center">
                    <img src="{{ asset('img/coleccion2.png') }}" alt="Colección 2" style="width: 150px; height: 100px; object-fit: cover;" class="rounded me-4">
                    <div class="flex-grow-1">
                        <h3 class="h4 font-bold texto-cafe">[COLECCIÓN 2]</h3>
                        <p class="text-muted mb-0">Descripción breve de los recursos que se pueden encontrar en esta colección universitaria.</p>
                    </div>
                    <a href="/libros" class="btn btn-naranja ms-4 px-4 py-2">[ Explorar ]</a>
                </div>
            </div>
        </article>
    </section>
@endsection