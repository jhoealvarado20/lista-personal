<!DOCTYPE html> 
<html lang="es"> 
<head> 
<meta charset="UTF-8"> 
<title>@yield('title', 'Mi Lista Personal')</title> 
</head> 
<body> 
<header> 
    <h1>Mi Lista Personal</h1> 
        <nav>
            <a href="{{ route('tareas.index') }}">Inicio</a>
            <a href="{{ route('about') }}">Sobre mí</a>
        </nav> 
    <hr> 
</header> 
<main>@yield('content')</main> 
<footer>
    <hr>
    <small>© {{ date('Y') }}</small>
</footer> 
</body> 
</html> 