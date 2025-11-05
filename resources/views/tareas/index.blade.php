@extends('layouts.app') 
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
@endsection