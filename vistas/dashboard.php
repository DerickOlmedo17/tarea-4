<?php
session_start();
include('../config/db.php');

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../index.php");
    exit();
}

$rol = $_SESSION['rol'];
$nombre_usuario = $_SESSION['nombre'];

// --- Lógica de Procesamiento (Misma que antes) ---
if (isset($_POST['agregar']) && $rol == 1) {
    $desc = mysqli_real_escape_string($conexion, $_POST['tarea']);
    mysqli_query($conexion, "INSERT INTO tareas (descripcion) VALUES ('$desc')");
    header("Location: dashboard.php");
}

if (isset($_GET['completar'])) {
    $id = intval($_GET['completar']);
    mysqli_query($conexion, "UPDATE tareas SET estado = 1 WHERE id = $id");
    header("Location: dashboard.php");
}

if (isset($_GET['eliminar']) && $rol == 1) {
    $id = intval($_GET['eliminar']);
    mysqli_query($conexion, "DELETE FROM tareas WHERE id = $id");
    header("Location: dashboard.php");
}

$tareas = mysqli_query($conexion, "SELECT * FROM tareas ORDER BY estado ASC, fecha_creacion DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Gestor de Tareas</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body class="bg-light">

    <header class="navbar">
        <div class="container">
            <span class="logo">TaskMaster <strong>Pro</strong></span>
            <div class="user-info">
                <span>Bienvenido, <strong><?php echo $nombre_usuario; ?></strong> 
                (<?php echo ($rol == 1) ? 'Admin' : 'Colaborador'; ?>)</span>
                <a href="../logout.php" class="btn-logout">Cerrar Sesión</a>
            </div>
        </div>
    </header>

    <main class="container main-content">
        
        <?php if ($rol == 1): ?>
        <section class="add-task-section">
            <div class="card">
                <h3><span class="icon">➕</span> Nueva Tarea</h3>
                <form method="POST" class="form-inline">
                    <input type="text" name="tarea" placeholder="¿Qué hay que hacer hoy?" required>
                    <button type="submit" name="agregar" class="btn-primary">Añadir Tarea</button>
                </form>
            </div>
        </section>
        <?php endif; ?>

        <section class="task-list-section">
            <div class="card">
                <div class="card-header">
                    <h3><span class="icon">📋</span> Listado de Tareas</h3>
                </div>
                <div class="table-responsive">
                    <table class="task-table">
                        <thead>
                            <tr>
                                <th>Descripción</th>
                                <th>Estado</th>
                                <th class="text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($t = mysqli_fetch_assoc($tareas)): ?>
                            <tr class="<?php echo ($t['estado'] == 1) ? 'task-done' : ''; ?>">
                                <td>
                                    <span class="task-text"><?php echo $t['descripcion']; ?></span>
                                </td>
                                <td>
                                    <?php if ($t['estado'] == 0): ?>
                                        <span class="badge badge-pending">Pendiente</span>
                                    <?php else: ?>
                                        <span class="badge badge-success">Completada</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-right">
                                    <div class="action-buttons">
                                        <?php if ($t['estado'] == 0): ?>
                                            <a href="?completar=<?php echo $t['id']; ?>" class="action-btn btn-check" title="Marcar como lista">✔</a>
                                        <?php endif; ?>
                                        
                                        <?php if ($rol == 1): ?>
                                            <a href="?eliminar=<?php echo $t['id']; ?>" 
                                               onclick="return confirm('¿Seguro que quieres eliminarla?')" 
                                               class="action-btn btn-delete" title="Eliminar">✖</a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </main>

</body>
</html>