<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite(['resources/css/index.css'])
</head>
<body>


    
    <header class = "header-login">
        <form class = "form-cerrarSesion"  method = "post" action = "/menuLogin/logout"> 
            <input id = ".div-inicioDeSesion-form-submit " value = "Cerrar sesión"type = "submit" > 
        </form>
    </header>

    @if(Auth::check())
        <h1> Bienvenido {{ auth()->user()->name  }}</h1>

        @if( auth()->user()->administrador == 1)
            <a href = "/menuLogin/proyecto/"> Crear proyecto</a>   
            <a href = "/menuLogin/proyectos/"> Ver proyectos</a>     
        @endif

        <a href = "/menuLogin/tareas/"> Tus tareas asignadas</a>
    @else
        <a href = "/"> Volver al Inicio </a>
    @endif
    
    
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