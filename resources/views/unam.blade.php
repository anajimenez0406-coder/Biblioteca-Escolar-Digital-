@extends('layout')

@section('content')
    <div class="row mt-3">
        <aside class="col-md-3 bg-white p-4 shadow-sm rounded border border-warning h-100">
            <h3 class="h4 font-bold texto-cafe mb-4">Información introductoria</h3>
            <p class="texto-cafe font-light mb-4">
                Bienvenido al portal de conexión con el acervo digital de la UNAM. Aquí encontrarás recursos exclusivos para complementar tu formación académica.
            </p>
            <!-- BOTÓN ARREGLADO CON ENLACE REAL -->
            <a href="/colecciones" class="btn btn-naranja w-100 text-center text-decoration-none d-block">[ Explorar colecciones ]</a>
        </aside>

        <section class="col-md-9 px-4 text-center">
            <div class="p-5 rounded mb-5 shadow-sm" style="background-color: #2B1B10; color: white;">
                <h2 class="h1 font-bold">Biblioteca digital UNAM</h2>
                <p class="mt-3">Acceso al conocimiento universitario.</p>
            </div>
            
            <h3 class="h3 font-bold mb-4 texto-cafe">Colecciones Destacadas</h3>

            <article class="row justify-content-center mb-5">
                <div class="col-md-4 mb-4">
                    <div class="card p-3 shadow-sm border-0 bg-white text-center">
                        <img src="{{ asset('img/coleccion1.png') }}" class="img-fluid rounded mb-3" alt="Colección 1" style="height: 180px; object-fit: cover;">
                        <h4 class="h5 font-bold texto-cafe">[COLECCIÓN 1]</h4>
                        <!-- BOTÓN ARREGLADO -->
                        <a href="/colecciones" class="btn btn-naranja w-100 mt-2">[ Ver ]</a>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card p-3 shadow-sm border-0 bg-white text-center">
                        <img src="{{ asset('img/coleccion2.png') }}" class="img-fluid rounded mb-3" alt="Colección 2" style="height: 180px; object-fit: cover;">
                        <h4 class="h5 font-bold texto-cafe">[COLECCIÓN 2]</h4>
                        <!-- BOTÓN ARREGLADO -->
                        <a href="/colecciones" class="btn btn-naranja w-100 mt-2">[ Ver ]</a>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card p-3 shadow-sm border-0 bg-white text-center">
                        <img src="{{ asset('img/coleccion3.png') }}" class="img-fluid rounded mb-3" alt="Colección 3" style="height: 180px; object-fit: cover;">
                        <h4 class="h5 font-bold texto-cafe">[COLECCIÓN 3]</h4>
                        <!-- BOTÓN ARREGLADO -->
                        <a href="/colecciones" class="btn btn-naranja w-100 mt-2">[ Ver ]</a>
                    </div>
                </div>
            </article>
        </section>
    </div>
@endsection