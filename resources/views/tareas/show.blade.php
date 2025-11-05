@extends('layouts.app') 
@section('title', $tarea['titulo']) 
@section('content') 
<h2>{{ $tarea['titulo'] }}</h2> 
<p>{{ $tarea['descripcion'] }}</p> 
<p>Estado: {{ $tarea['completada'] ? 'Completada' : 'Pendiente' }}</p> 
<a href="{{ route('tareas.index') }}">← Volver</a> 
@endsection 