<?php
use Illuminate\Support\Facades\Route;

// 1. Páginas Principales
Route::get('/', function () { return view('inicio'); });
Route::get('/categorias', function () { return view('categorias'); });
Route::get('/catalogo', function () { return view('catalogo'); });
Route::get('/detalle/{id}', function ($id) {
    // Mini base de datos simulada para el detalle dinámico de libros
    $libros = [
        'principito' => [
            'titulo' => 'EL PRINCIPITO',
            'autor' => 'Antoine de Saint-Exupéry',
            'categoria' => 'Literatura',
            'imagen' => 'principito.jpg',
            'sinopsis' => 'Un aviador que sufre una avería en el desierto del Sahara se encuentra con un pequeño príncipe proveniente de un asteroide. Esta obra clásica invita a la reflexión mediante una narrativa poética.'
        ],
        'quijote' => [
            'titulo' => 'DON QUIJOTE DE LA MANCHA',
            'autor' => 'Miguel de Cervantes',
            'categoria' => 'Literatura',
            'imagen' => 'quijote.jpg',
            'sinopsis' => 'La historia del hidalgo Alonso Quijano, que enloquece leyendo libros de caballerías y decide convertirse en caballero andante junto a su fiel escudero Sancho Panza.'
        ],
        'ciencia' => [
            'titulo' => 'CIENCIAS NATURALES',
            'autor' => 'Ediciones Escolares',
            'categoria' => 'Ciencias',
            'imagen' => 'ciencia.jpg',
            'sinopsis' => 'Un recorrido fundamental por los principios de la biología, la física y la química. Este material ha sido digitalizado y optimizado para garantizar una excelente experiencia de estudio.'
        ]
    ];
    $datos = $libros[$id] ?? $libros['principito'];
    return view('detalle', compact('datos'));
});

// 2. Sección UNAM y Acervos
Route::get('/unam', function () { return view('unam'); });
Route::get('/colecciones', function () { return view('colecciones'); });
Route::get('/libros', function () { return view('libros'); });

// 3. Búsqueda y Resultados
Route::get('/busqueda', function () { return view('busqueda'); });
Route::get('/resultados', function () { return view('resultados'); });
Route::get('/detalle_recurso', function () { return view('detalle_recurso'); });

// 4. Páginas Nuevas (Modificaciones solicitadas por el maestro)
Route::get('/nosotros', function () { return view('nosotros'); });
Route::get('/contacto', function () { return view('contacto'); });
Route::get('/aviso-legal', function () { return view('aviso-legal'); });