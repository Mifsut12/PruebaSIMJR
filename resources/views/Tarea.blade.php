<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar tarea</title>
    @vite(['resources/css/index.css'])
</head>
<body>
    <header>
        <nav class = "header-nav">
        <ul class = "header-nav-ul">
            <li class="header-nav-ul-li"><a href = "/">Inicio</a></li>
        </ul>    
    </header>

    

    

    @if(Auth::check())
        <a href = "/menuLogin"> Volver al perfil </a>

        @if($proyecto)
        <h1> Introduzca los datos de la tarea para {{$proyecto->Titulo}} </h1>

        <div class = "div-inicioDeSesion">
        <form class = "div-inicioDeSesion-form" method = "post" action = "/menuLogin/proyectos/tarea/nueva">
                @csrf
                <label for="div-inicioDeSesion-form-input-titulo"> Titulo</label>    
                <input id = "div-inicioDeSesion-form-input-titulo" name = "div-inicioDeSesion-form-input-titulo" type = "text" required = true>
                <label for="email"> Correo electrónico del responsable</label>    
                <input id = "div-inicioDeSesion-form-input-email" name = "div-inicioDeSesion-form-input-email" type = "email" placeholder = "tucorreo@correo.es" required = true value = "{{Auth::user()->email}}">
                
                <input type ="hidden" id = "id" name = "id" value = "{{ $proyecto->id}}">
                
                <input id = ".div-inicioDeSesion-form-submit " value = "Registrar" type = "submit"> 
        </form>

    @else
        <h1> El proyecto especificado no existe </h1>
    @endif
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