<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Acceso Administrador</title>
</head>
<body>

    <h2>Panel de Administración</h2>
    <p>Seleccione una opción</p>

    <div style="margin-top:20px;">

        <a href="{{ route("admin.auth.login") }}">
            <button>Iniciar sesión</button>
        </a>

        <br><br>

        <a href="{{ route("admin.auth.register") }}">
            <button>Registrarse</button>
        </a>

    </div>

</body>
</html>
