<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Asignaturas</title>
</head>
<body>
    <h1>Asignaturas</h1>
    <ul>
        @foreach($asignaturas as $asignatura)
            <li>{{ $asignatura->nombre }} - {{ $asignatura->nivel }}</li>
        @endforeach
    </ul>
</body>
</html>
