@extends('layout')

@section('content')
    <section class="container mt-4">
        <h2 class="h2 font-bold texto-cafe text-center mb-5">Búsqueda de recursos</h2> <!--[cite: 5]-->

        <!-- Formulario Interactivo (<form>) -->
        <form class="card p-5 shadow-sm border-warning bg-white mb-5">
            <h3 class="h4 font-bold texto-cafe text-center mb-4">¿QUÉ RECURSOS ESTÁS BUSCANDO?</h3> <!--[cite: 5]-->
            
            <div class="input-group input-group-lg mb-4">
                <input type="text" class="form-control border-warning" placeholder="Escribe el nombre del libro..."> <!--[cite: 5]-->
                <button class="btn btn-naranja px-5 font-bold" type="button">[ Buscar ]</button> <!--[cite: 5]-->
            </div>
        </form>

        <!-- Filtros Secundarios -->
        <section class="row justify-content-center">
            <div class="col-md-8 bg-white p-4 rounded shadow-sm border border-warning">
                <h4 class="h5 font-bold texto-cafe mb-3 text-center">FILTRAR BÚSQUEDA</h4> <!--[cite: 5]-->
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label font-bold texto-cafe">Categoría</label>
                        <select class="form-select border-warning"><option>Todas</option></select> <!--[cite: 5]-->
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label font-bold texto-cafe">Tipo de recurso</label>
                        <select class="form-select border-warning"><option>Todos</option></select> <!--[cite: 5]-->
                    </div>
                </div>
                <button class="btn border-warning text-warning w-100 font-bold mt-2">[ APLICAR FILTROS ]</button> <!--[cite: 5]-->
            </div>
        </section>

        <div class="mt-5 text-start">
            <a href="/libros" class="texto-cafe font-bold text-decoration-none h6"><- Volver a libros</a> <!--[cite: 5]-->
        </div>
    </section>
@endsection