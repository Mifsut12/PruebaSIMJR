<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio de sesión</title>
    @vite(['resources/css/index.css'])
</head>
<body>
    <!-- Estructura de la página cabecera, contenedor con inicio de sesión , menu lateral y pie de pagina -->
    <header>
        <nav class = "header-nav">
        <ul class = "header-nav-ul">
            <li class="header-nav-ul-li"><a href = "/">Inicio</a></li>
        </ul>    
    </header>
    <h1 class = "main-h1"> Bienvenido al sistema de tareas de SIMJR </h1>
    <main class = "main">

        


        <div class = "div-inicioDeSesion"> 
            <h2 class = "div-inicio de sesión"> Introduzca sus credenciales de acceso</h2>
            <form class = "div-inicioDeSesion-form"  method = "pst" action = "/login">
                <label for="div-inicioDeSesion-form-input"> Correo electrónico</label>    
                <input id = "div-inicioDeSesion-form-input" name = "email" placeholder = "tucorreo@correo.es" required = true>
                <label for="div-inicioDeSesion-form-input"> Contraseña</label>  
                <input id = "div-inicioDeSesion-form-input2" type = "password" name = "password" required = true>
                <input id = ".div-inicioDeSesion-form-submit " value = "Iniciar sesión"type = "submit" > 
            </form>
        </div>

        <!-- Menu con operaciones crud de usuario -->
        <aside class = "aside">
        
            <h2> Menu  </h2>
            <!-- Enlaces a las operaciones del crud(Lo ideal seria que fuesen REST) -->
            <a href="./crearUsuario">Crear usuario</a>
            <a href="./usuario">Ver usuarios</a>
            <a href="./usuarioB">Borrar usuario</a>
            <a href="./usuarioM">Modificar usuario</a>

        </aside>
    </main>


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