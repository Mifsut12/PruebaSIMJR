<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    @vite(['resources/css/index.css'])
</head>
<body>
    
    @if(Auth::check() && Auth::user()->administrador == 1)
        @if(count($proyectos) > 0)
            <table>
                <th>
                    <tr>
                        <td>Nombre</td>
                        <td>Tiempo invertido </td>
                    </tr>
                </th>
                @foreach($proyectos as $proyecto)
                    <tr>
                        <td>{{ $proyecto->Titulo }}</td>
                        <td> {{ $proyecto->TiempoGlobal}}
                        <td><form action = '/menuLogin/proyectos/tarea/' method = "POST"> 
                        <input type ="hidden" id = "id" name = "id" value = "{{ $proyecto->id}}"> 
                        <input type = "submit" value = "Agregar tarea">

                        </form></td>
                        <td> <a href = "{{ '/menuLogin/proyectos/' . $proyecto->id }}" title = "Consultar usuario">  -O </a></td>
                    </tr>
                
                @endforeach
            </table>
        @else
            <h1> En estos momentos no tienes proyectos asignados </h1>
            <a href = "/menuLogin"> Volver al perfil </a>
        @endif

    @else
        <h1> No tiene permisos para acceder a esta funcionalidad </h1>
        <a href = "/"> Inicio </a>

        
    @endif


        
</body>
</html>
