<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TareaController extends Controller
{
    private array $tareas = [
        [
            'id' => 1,
            'titulo' => 'Revisar correos',
            'descripcion' => 'Leer y responder mensajes importantes',
            'completada' => true,
            'fecha' => '2025-10-01'
        ],
        [
            'id' => 2,
            'titulo' => 'Preparar presentación',
            'descripcion' => 'Diseñar diapositivas para el taller de Laravel',
            'completada' => false,
            'fecha' => '2025-10-02'
        ],
        [
            'id' => 3,
            'titulo' => 'Actualizar repositorio',
            'descripcion' => 'Subir los últimos cambios al repositorio GitHub',
            'completada' => true,
            'fecha' => '2025-10-03'
        ],
        [
            'id' => 4,
            'titulo' => 'Estudiar Blade',
            'descripcion' => 'Revisar documentación sobre plantillas Blade',
            'completada' => false,
            'fecha' => '2025-10-04'
        ],
        [
            'id' => 5,
            'titulo' => 'Practicar rutas',
            'descripcion' => 'Crear nuevas rutas y probar controladores',
            'completada' => true,
            'fecha' => '2025-10-05'
        ],
        [
            'id' => 6,
            'titulo' => 'Configurar entorno',
            'descripcion' => 'Verificar instalación de Composer y PHP',
            'completada' => true,
            'fecha' => '2025-10-06'
        ],
        [
            'id' => 7,
            'titulo' => 'Revisar Artisan',
            'descripcion' => 'Explorar comandos básicos de Artisan',
            'completada' => false,
            'fecha' => '2025-10-07'
        ],
        [
            'id' => 8,
            'titulo' => 'Hacer copia de seguridad',
            'descripcion' => 'Guardar el proyecto en una carpeta comprimida',
            'completada' => true,
            'fecha' => '2025-10-08'
        ],
        [
            'id' => 9,
            'titulo' => 'Investigar migraciones',
            'descripcion' => 'Leer sobre bases de datos y migraciones en Laravel',
            'completada' => false,
            'fecha' => '2025-10-09'
        ],
        [
            'id' => 10,
            'titulo' => 'Planificar próxima clase',
            'descripcion' => 'Organizar ejemplos para la siguiente sesión',
            'completada' => false,
            'fecha' => '2025-10-10'
        ],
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
