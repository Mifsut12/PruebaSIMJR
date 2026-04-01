<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite(['resources/css/index.css'])
</head>
<body>
  
    @if(Auth::check())

    
        @if (count($tareas) > 0)
            <h1> Listado de tareas para {{Auth::user()->name}}</h1>
                    <table>
                        <th>
                            <tr>
                                <td>Titulo</td>
                                <td>Asignado a</td>
                            </tr>
                        </th>
                        @foreach($tareas as $tarea)
                            <tr>
                                <td>{{ $tarea->Titulo }}</td>
                                <td> {{ $tarea->user->email}}
                            </tr>
                        @endforeach
                    </table>

        @else
            <h1> En estos momentos el proyecto no tiene tareas </h1>
            
        @endif
        <a href = "/menuLogin"> Volver al perfil </a>
    @else
        <h1> Usted no tiene permisos para acceder a esta funcionalidad </h1>
        <a href = "/"> Inicio </a>
    @endif
</body>
</html>
