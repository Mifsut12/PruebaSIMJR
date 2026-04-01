<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuario</title>
    @vite(['resources/css/index.css'])
</head>
<body>
    <header>
        <nav class = "header-nav">
        <ul class = "header-nav-ul">
            <li class="header-nav-ul-li"><a href = "/">Inicio</a></li>
        </ul>    
    </header>

    <div class = "div-inicioDeSesion"> 
    @if ($user != null)
        <h1> Datos de {{ $user-> name }} </h1>
        <ul>
            <li> {{ $user-> email }} </li>
        </ul>
        @if($operacion != 'especificar')
            @if($operacion == 'eliminar')
                <h2> Estas seguro de que quieres eliminar a este usuario</h2>
                <form action= "../usuario/{{$user->id}}" method = "POST">
                    @csrf
                    @method("DELETE")
                    <button type = "submit"> Si </button>
                </form>

            @else
                <h2> Modificar los datos del usuario</h2>
                @if($user->administrador == 1)

                
                <form class = div-inicioDeSesion-form action = "../usuario/{{$user->id}}" method = "POST" >
                    @csrf
                    @method("PUT")
                    <label for="nombre"> Nombre</label>    
                    <input name = "nombre" type = "text" required = true value = "{{ $user-> name }}" > 
                    <label for="email"> Correo electrónico</label>    
                    <input name = "email" type = "email" placeholder = "tucorreo@correo.es" required = true value = "{{ $user-> email }}">
                    <label for="password"> Contrsaeña</label>  
                    <input  name = "password" type = "password" required = true value = "{{ $user-> password }}">

                    <label for="administrador"> ¿Administrador? </label>
                    <input name = "administrador" type = "checkbox" value = "{{ $user-> administrador }}" checked> 
                    <input id = ".div-inicioDeSesion-form-submit " value = "Registrar" type = "submit"> 
                </form>
                @else
                    <form action = "../usuario/{{$user->id}}" class = "div-inicioDeSesion-form"method = "POST">
                        @csrf
                        @method("PUT")
                        <label for="nombre"> Nombre</label>    
                        <input name = "nombre" type = "text" required = true value = "{{ $user-> name }}" > 
                        <label for="email"> Correo electrónico</label>    
                        <input name = "email" type = "email" placeholder = "tucorreo@correo.es" required = true value = "{{ $user-> email }}">
                        <label for="password"> Contraseña</label>  
                        <input  name = "password" type = "password" required = true value = "{{ $user-> password }}">

                        <label for="administrador"> ¿Administrador? </label>
                        <input name = "administrador" type = "checkbox" value = "{{ $user-> administrador }}" > 
                        <input id = ".div-inicioDeSesion-form-submit " value = "Registrar" type = "submit"> 
                    </form>
                
                @endif
            @endif
        @endif
    @else
        <h1> El usuario especificado no esta registrado en el sistema </h1>
    @endif
    @if(Auth::check())
        <a href = "/menuLogin"> Volver al perfil </a>
    @endif
    <a href = "/"> Inicio </a>



</div>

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
