<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TareaController extends Controller
{
    private array $tareas = [
        ['id' => 1, 'titulo' => 'Revisar correo', 'descripcion' => 'Leer y responder mensajes', 'completada' => false],
        ['id' => 2, 'titulo' => 'Hacer reporte', 'descripcion' => 'Preparar informe semanal', 'completada' => true],
        ['id' => 3, 'titulo' => 'Estudiar Laravel', 'descripcion' => 'Repasar estructura MVC', 'completada' => false],
    ];
    public function index()
    {
        $tareas = $this->tareas;
        return view('tareas.index', compact('tareas'));
    }
    public function show($id)
    {
        $tarea = collect($this->tareas)->firstWhere('id', (int)$id);
        abort_if(!$tarea, 404);
        return view('tareas.show', compact('tarea'));
    }
    /* agregar about */
    public function about()
    {
        return view('about');
    }

}
