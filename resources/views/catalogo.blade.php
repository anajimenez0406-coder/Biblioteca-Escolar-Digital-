@extends('layout')

@section('content')
    <div class="row mt-3">
        <!-- BARRA LATERAL: Filtros y Buscador (Actividades anteriores) -->
        <aside class="col-md-3 bg-white p-4 shadow-sm rounded border border-warning h-100">
            <h3 class="h4 font-bold texto-cafe mb-4">CATÁLOGO INTERACTIVO</h3>
            <div class="mb-4">
                <label class="form-label font-bold texto-cafe">Buscar recurso:</label>
                <input type="text" id="input-busqueda" class="form-control border-warning mb-3" placeholder="Ej. principito...">
            </div>
        </aside>

        <!-- ÁREA CENTRAL -->
        <section class="col-md-9 px-4">
            <h2 class="h2 font-bold mb-4 texto-cafe">Catálogo General (Efectos y Transiciones)</h2>
            
            <!-- Contenedor principal de los productos -->
            <article class="row" id="contenedor-libros">
                
                <!-- Libro 1: El Principito -->
                <div class="col-md-4 mb-4">
                    <div class="product-div bg-white border border-gray-400 rounded-lg p-4 w-64 shadow-md transition-all duration-300 libro-item literatura cuento principito">
                        <img src="{{ asset('img/elprincipito.jpg') }}" class="img-fluid rounded mb-3 shadow-sm" alt="El Principito" style="height: 180px; object-fit: cover;">
                        <h4 class="h5 texto-cafe font-bold">El Principito</h4>
                        <a href="/detalle/principito" class="btn btn-naranja w-100 mt-2">[ DETALLE ]</a>
                    </div>
                </div>
                
                <!-- Libro 2: Don Quijote -->
                <div class="col-md-4 mb-4">
                    <div class="product-div bg-white border border-gray-400 rounded-lg p-4 w-64 shadow-md transition-all duration-300 libro-item literatura novela quijote">
                        <img src="{{ asset('img/quijote.jpg') }}" class="img-fluid rounded mb-3 shadow-sm" alt="Don Quijote" style="height: 180px; object-fit: cover;">
                        <h4 class="h5 texto-cafe font-bold">Don Quijote</h4>
                        <a href="/detalle/quijote" class="btn btn-naranja w-100 mt-2">[ DETALLE ]</a>
                    </div>
                </div>
                
                <!-- Libro 3: Ciencias Naturales -->
                <div class="col-md-4 mb-4">
                    <div class="product-div bg-white border border-gray-400 rounded-lg p-4 w-64 shadow-md transition-all duration-300 libro-item ciencia biologia ciencias">
                        <img src="{{ asset('img/ciencia.jpg') }}" class="img-fluid rounded mb-3 shadow-sm" alt="Ciencias" style="height: 180px; object-fit: cover;">
                        <h4 class="h5 texto-cafe font-bold">Ciencias Naturales</h4>
                        <a href="/detalle/ciencia" class="btn btn-naranja w-100 mt-2">[ DETALLE ]</a>
                    </div>
                </div>

                <!-- Libro 4: Álgebra -->
                <div class="col-md-4 mb-4">
                    <div class="product-div bg-white border border-gray-400 rounded-lg p-4 w-64 shadow-md transition-all duration-300 libro-item matematicas algebra algebra">
                        <img src="{{ asset('img/libromatematicas.jpg') }}" class="img-fluid rounded mb-3 shadow-sm" alt="Álgebra" style="height: 180px; object-fit: cover;">
                        <h4 class="h5 texto-cafe font-bold">Álgebra de Baldor</h4>
                        <a href="/detalle/algebra" class="btn btn-naranja w-100 mt-2">[ DETALLE ]</a>
                    </div>
                </div>

            </article>
        </section>
    </div>

    <!-- Enlazamos nuestro archivo JavaScript con los efectos del mouse -->
    <script src="{{ asset('js/efectos-mouse.js') }}"></script>
@endsection