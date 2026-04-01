<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de usuarios</title>
    @vite(['resources/css/index.css'])
</head>
<body>
    <header>
        <nav class = "header-nav">
        <ul class = "header-nav-ul">
            <li class="header-nav-ul-li"><a href = "/">Inicio</a></li>
        </ul>    
    </header>
        
        @if (count($usuarios) > 0)
            @if( $operacion == 'consulta')
                <h1> Listado de usuarios registrados en el sistema </h1>
                <table>
                    <th>
                        <tr>
                            <td>Nombre</td>
                            
                            <td>Administrador</td>
                        </tr>
                    </th>
                    @foreach($usuarios as $usuario)
                        <tr>
                            <td>{{ $usuario->name }}</td>
                            
                            @if($usuario->administrador == 0)
                                <td>No</td>
                            @else
                                <td>Si</td>
                            @endif

                            <td> <a href = "{{ '/usuario/' . $usuario->id }}" title = "Consultar usuario">  -O </a></td>
                        </tr>
                    
                    @endforeach
                </table>
            @elseif( $operacion == 'borrado')
                <h1> Selecciona el usuario a borrar </h1>
                <table>
                    <th>
                        <tr>
                            <td>Nombre</td>
                            
                            <td>Administrador</td>
                        </tr>
                    </th>
                    @foreach($usuarios as $usuario)
                        <tr>
                            <td>{{ $usuario->name }}</td>
                            
                            @if($usuario->administrador == 0)
                                <td>No</td>
                            @else
                                <td>Si</td>
                            @endif

                            <td> <a href = "{{ '/usuarioB/' . $usuario->id }}" title = "Borrar usuario">  X </a></td>
                        </tr>
                    
                    @endforeach
                </table>

            @else 

                <h1> Selecciona el usuario a modificar </h1>
                <table>
                    <th>
                        <tr>
                            <td>Nombre</td>
                            
                            <td>Administrador</td>
                        </tr>
                    </th>
                    @foreach($usuarios as $usuario)
                        <tr>
                            <td>{{ $usuario->name }}</td>
                            
                            @if($usuario->administrador == 0)
                                <td>No</td>
                            @else
                                <td>Si</td>
                            @endif

                            <td> <a href = "{{ '/usuarioM/' . $usuario->id }}" title = "Modificar usuario">  =C </a></td>
                        </tr>
                    
                    @endforeach
                </table>
            @endif

            
        @else
            <h1> En estos momentos no hay nadie registrado en el sistema </h1>
        @endif

        @if(Auth::check())
            <a href = "/menuLogin"> Volver al perfil </a>
        @endif
        <a href = "/"> Inicio </a>
<footer class = "footer"> 
        <h2 class = "footer-h2">Creado por Ricardo </h2>
        <h3 class = "footer-h3"> Contacto </h3>
        <h4 class = "footer-h4"> Teléfono </h4>
        <h4 class = "footer-h4"> Correo </h4>
        <h5 class = "footer-h5"> 123456789 </h5>
        <h5 class = "footer-h5"> micorreo@correo.es </h5>
    </footer>

</body>
</html>