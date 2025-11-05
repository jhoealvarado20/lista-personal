{{-- @extends('layouts.app') 
@section('title', 'Lista de Tareas') 
@section('content') 
<h2>Tareas Pendientes</h2> 
    <ul> 
    @foreach($tareas as $t) 
        <li> 
            <a href="{{ route('tareas.show', $t['id']) }}"> 
                {{ $t['titulo'] }}  
                @if($t['completada']) ✅ 
                @else ❌  
                @endif 
            </a> 
        </li> 
    @endforeach 
    </ul> 
@endsection --}}
<!DOCTYPE html> 
<html lang="es"> 
<head> 
    <meta charset="UTF-8"> 
    <title>Mi Lista Personal</title> 
    <style> 
       body { font-family: Arial, sans-serif; margin: 2rem; background-color: #f8f9fa; } 
       h1 { color: #333; } 
       .tarea { background: #fff; border-radius: 10px; margin: 10px 0; padding: 15px; box-shadow: 0 2px 4px 
rgba(0,0,0,0.1); } 
       a { text-decoration: none; color: #007bff; } 
       a:hover { text-decoration: underline; } 
       .completada { color: green; } 
       .pendiente { color: red; } 
       nav a { margin-right: 10px; } 
    </style> 
</head> 
<body> 
    <h1>Mi Lista Personal</h1> 
    <nav> 
       <a href="{{ route('tareas.index') }}">Inicio</a> | 
       <a href="{{ route('about') }}">Acerca de</a> 
    </nav> 
    <hr> 
    
    @foreach($tareas as $tarea) 
        <div class="tarea"> 
            <h3> 
               <a href="{{ route('tareas.show', $tarea['id']) }}">{{ $tarea['titulo'] }}</a> 
            </h3> 
            <p>{{ $tarea['descripcion'] }}</p> 
            <p>Fecha: {{ $tarea['fecha'] }}</p> 
            <p class="{{ $tarea['completada'] ? 'completada' : 'pendiente' }}"> 
               Estado: {{ $tarea['completada'] ? 'Completada ✅' : 'Pendiente ❌' }}      
            </p> 
        </div> 
    @endforeach 
</body> 
</html> 