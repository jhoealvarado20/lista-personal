<?php

use App\Http\Controllers\TareaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
/* Pagina principal con la lista de tareas */
Route::get('/', [TareaController::class, 'index'])->name('tareas.index'); 
/* Detalle de cada tarea */
Route::get('/tareas/{id}', [TareaController::class, 'show'])->name('tareas.show'); 
/* Pagina acerca de */
Route::get('/about', [TareaController::class, 'about'])->name('about');
