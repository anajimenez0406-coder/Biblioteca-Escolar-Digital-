@extends('layout')

@section('content')
<div class="container bg-white p-5 rounded shadow-sm border border-warning">
    <h2 class="h2 font-bold texto-cafe mb-4">Aviso Legal y Términos de Uso</h2>
    <p class="text-muted font-bold">Última actualización: {{ date('F Y') }}</p>
    
    <h3 class="h5 font-bold texto-cafe mt-4">1. Propiedad Intelectual</h3>
    <p class="text-muted">Todos los recursos, textos y portadas mostrados en esta Biblioteca Digital son utilizados con fines exclusivamente educativos y académicos. Los derechos de autor de las obras pertenecen a sus respectivos creadores o editoriales.</p>

    <h3 class="h5 font-bold texto-cafe mt-4">2. Privacidad de Datos</h3>
    <p class="text-muted">La información recopilada mediante nuestros formularios de contacto o cuestionarios será tratada de manera estrictamente confidencial y no será compartida con terceros sin el consentimiento expreso del usuario.</p>
</div>
@endsection