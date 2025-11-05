<?php

use App\Http\Controllers\TareaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
/*  */
Route::get('/', [TareaController::class, 'index'])->name('tareas.index'); 
Route::get('/tareas/{id}', [TareaController::class, 'show'])->name('tareas.show'); 
/* about */
Route::get('/about', [TareaController::class, 'about'])->name('about');
