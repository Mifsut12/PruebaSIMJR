<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar usuario</title>
    @vite(['resources/css/index.css'])
</head>
<body>
    <header>
        <nav class = "header-nav">
        <ul class = "header-nav-ul">
            <li class="header-nav-ul-li"><a href = "/">Inicio</a></li>
        </ul>    
    </header>
    <h1> Introduzca los datos del usuarios a registrar </h1>

    <div class = "div-inicioDeSesion">
    <form class = "div-inicioDeSesion-form" method = "post" action = "/crearUsuario/registrarUsuario">
            @csrf
            <label for="Nombre"> Nombre</label>    
            <input id = "div-inicioDeSesion-form-input" name = "nombre" type = "text" required = true>
            <label for="email"> Correo electrónico</label>    
            <input id = "div-inicioDeSesion-form-input" name = "email" type = "email" placeholder = "tucorreo@correo.es" required = true>
            <label for="password"> Contraseña</label>  
            <input id = "div-inicioDeSesion-form-input2" name = "password" type = "password" required = true>

            <label for="administrador"> ¿Administrador? </label>
            <input name = "administrador" type = "checkbox"> 
            <input id = ".div-inicioDeSesion-form-submit " value = "Registrar" type = "submit"> 
    </form>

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

</div>
</body>
</html>