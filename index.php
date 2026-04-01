<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestor de Tareas - Login</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body class="body-login">

    <div class="login-card">
        <h1>Gestor de Tareas</h1>
        <p class="subtitulo">Ingresa para gestionar tus pendientes</p>
        
        <form action="login.php" method="POST">
            <div class="grupo-entrada">
                <label>Correo Electrónico:</label>
                <input type="email" name="email" required placeholder="admin@tareas.com">
            </div>

            <div class="grupo-entrada">
                <label>Contraseña:</label>
                <input type="password" name="password" required placeholder="********">
            </div>

            <button type="submit" class="btn-login">Iniciar Sesión</button>
        </form>
        
        <div class="credenciales-ayuda">
            <p><strong>Admin:</strong> admin@tareas.com / admin123</p>
            <p><strong>User:</strong> user@tareas.com / user123</p>
        </div>
    </div>

</body>
</html>