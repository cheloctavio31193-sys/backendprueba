<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/visitas', function () {
    $visitas = [
        ['id' => 1, 'usuario' => 'Ana', 'fecha' => '2026-07-28', 'detalle' => 'Ingreso al almacén'],
        ['id' => 2, 'usuario' => 'Luis', 'fecha' => '2026-07-28', 'detalle' => 'Revisión de inventario'],
        ['id' => 3, 'usuario' => 'Marta', 'fecha' => '2026-07-27', 'detalle' => 'Consulta de stock'],
    ];

    return view('visitas', compact('visitas'));
});
