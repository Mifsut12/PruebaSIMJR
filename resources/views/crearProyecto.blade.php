<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite(['resources/css/index.css'])
</head>
<body>
    
    <header>
        <nav class = "header-nav">
        <ul class = "header-nav-ul">
            <li class="header-nav-ul-li"><a href = "/">Inicio</a></li>
        </ul>    
    </header>

    @if(Auth::check() && auth()->user()->administrador == 1)
        <form class = "form-proyecto" method = "POST" action="">
            
        <label for="form-proyecto-titulo"> Titulo</label>    
        <input id = "form-proyecto-titulo" name = "form-proyecto-titulo" type = "text" required = true>
        <label for="form-proyecto-fechaInicio"> Fecha de inicio</label>    
        <input id = "form-proyecto-fechaInicio" name = "form-proyecto-fechaInicio" type = "date" required = true value = "{{ now()->format('Y-m-d') }}" min = "{{ now()->format('Y-m-d') }}">
        <label for="form-proyecto-fechaFin">  Fecha de finalización</label>  
        <input id = "form-proyecto-fechaFin" name = "form-proyecto-fechaFin" type = "date" required = true value = "{{ now()->format('Y-m-d') }}"  min = "{{ now()->format('Y-m-d') }}" >
        <input id = ".div-inicioDeSesion-form-submit " value = "Registrar" type = "submit"> 
    </form>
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
