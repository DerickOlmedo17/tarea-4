<?php
session_start();
include('config/db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Limpiamos los datos de entrada
    $email = mysqli_real_escape_string($conexion, $_POST['email']);
    $password = mysqli_real_escape_string($conexion, $_POST['password']);

    // Consultamos la tabla de usuarios de la base 02_tareas
    $query = "SELECT id, nombre, rol FROM usuarios 
              WHERE email = '$email' AND password = '$password'";
    
    $resultado = mysqli_query($conexion, $query);

    if (mysqli_num_rows($resultado) == 1) {
        $user = mysqli_fetch_assoc($resultado);
        
        // Creamos la sesión con los permisos
        $_SESSION['usuario_id'] = $user['id'];
        $_SESSION['nombre'] = $user['nombre'];
        $_SESSION['rol'] = $user['rol']; // 1 para Admin, 2 para Colaborador

        // Redirigimos al Dashboard único que maneja los permisos
        header("Location: vistas/dashboard.php");
        exit();
    } else {
        // Si fallan los datos, regresamos al index con una alerta
        echo "<script>alert('Usuario o contraseña incorrectos'); window.location='index.php';</script>";
    }
}
?>