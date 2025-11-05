{{-- @extends('layouts.app') 
@section('title', $tarea['titulo']) 
@section('content') 
<h2>{{ $tarea['titulo'] }}</h2> 
<p>{{ $tarea['descripcion'] }}</p> 
<p>Estado: {{ $tarea['completada'] ? 'Completada' : 'Pendiente' }}</p> 
<a href="{{ route('tareas.index') }}">← Volver</a> 
@endsection  --}}

<!DOCTYPE html> 
<html lang="es"> 
<head> 
   <meta charset="UTF-8"> 
   <title>{{ $tarea['titulo'] }}</title> 
   <style> 
       body { font-family: Arial, sans-serif; margin: 2rem; background-color: #f0f0f0; } 
       a { text-decoration: none; color: #007bff; } 
       a:hover { text-decoration: underline; } 
       .tarea-detalle { background: #fff; padding: 20px; border-radius: 10px; width: 50%; box-shadow: 0 2px 5px 
       rgba(0,0,0,0.1); } 
    </style> 
</head> 
<body> 
    <a href="{{ route('tareas.index') }}">← Volver a la lista</a> 
    <div class="tarea-detalle"> 
       <h2>{{ $tarea['titulo'] }}</h2> 
       <p><strong>Descripción:</strong> {{ $tarea['descripcion'] }}</p> 
       <p><strong>Fecha:</strong> {{ $tarea['fecha'] }}</p> 
       <p><strong>Estado:</strong> {{ $tarea['completada'] ? 'Completada ✅' : 'Pendiente ❌'}}</p>    
    </div> 
</body> 
</html>