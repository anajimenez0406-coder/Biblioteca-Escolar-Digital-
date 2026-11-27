@extends('layout')

@section('content')
<div class="container mt-4 mb-5">
    <h2 class="h2 font-bold texto-cafe mb-5 text-center">Centro de Ayuda y Recomendaciones</h2>
    
    <div class="row">
        <!-- Formulario de Contacto -->
        <div class="col-md-6 mb-4">
            <form class="bg-white p-5 shadow-sm rounded border border-warning h-100">
                <h3 class="h4 font-bold texto-cafe mb-4">Envíanos un mensaje</h3>
                <div class="mb-3">
                    <label class="form-label font-bold texto-cafe">Nombre Completo</label>
                    <input type="text" class="form-control border-warning" placeholder="Escribe tu nombre">
                </div>
                <div class="mb-3">
                    <label class="form-label font-bold texto-cafe">Correo Electrónico</label>
                    <input type="email" class="form-control border-warning" placeholder="ejemplo@correo.com">
                </div>
                <div class="mb-4">
                    <label class="form-label font-bold texto-cafe">Mensaje o Duda</label>
                    <textarea class="form-control border-warning" rows="4" placeholder="¿En qué podemos ayudarte?"></textarea>
                </div>
                <button type="button" class="btn btn-naranja w-100 font-bold">[ Enviar Mensaje ]</button>
            </form>
        </div>

        <!-- Cuestionario de Intereses -->
        <div class="col-md-6 mb-4">
            <form class="bg-white p-5 shadow-sm rounded border border-warning h-100">
                <h3 class="h4 font-bold texto-cafe mb-4">¿No sabes qué leer?</h3>
                <p class="text-muted mb-4">Responde este breve test para recomendarte recursos de nuestro catálogo.</p>
                
                <div class="mb-4">
                    <label class="form-label font-bold texto-cafe">1. ¿Cuál es tu área de estudio o interés?</label>
                    <select class="form-select border-warning">
                        <option>Ficción y Literatura</option>
                        <option>Ciencias Exactas</option>
                        <option>Tecnología y Software</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="form-label font-bold texto-cafe">2. Formato preferido</label>
                    <div class="mt-2">
                        <input type="radio" name="formato" id="pdf" checked> <label for="pdf" class="text-muted me-3">PDF Digital</label><br>
                        <input type="radio" name="formato" id="audio"> <label for="audio" class="text-muted me-3">Audiolibro</label>
                    </div>
                </div>
                <button type="button" class="btn btn-naranja w-100 font-bold mt-3">[ Obtener Recomendación ]</button>
            </form>
        </div>
    </div>
</div>
@endsection