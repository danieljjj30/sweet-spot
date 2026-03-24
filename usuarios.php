<?php
require 'auth.php';
soloAdmin(); 
require 'config.php';

// Consulta usando tus nombres de tabla originales: usuario_sistema y rol
$stmt = $pdo->query("SELECT u.usuario_id, u.nombre_usuario, r.nombre_rol, u.activo 
                     FROM usuario_sistema u 
                     JOIN rol r ON u.rol_id = r.rol_id");
$usuarios = $stmt->fetchAll();

// Traer los roles para el formulario de "Agregar"
$roles_stmt = $pdo->query("SELECT * FROM rol");
$roles = $roles_stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Usuarios - Sweet Spot</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-people-fill"></i> Gestión de Usuarios</h2>
            <div>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalNuevoUsuario">
                    <i class="bi bi-person-plus-fill"></i> Agregar Personal
                </button>
                <a href="index.php" class="btn btn-secondary">Volver al Inicio</a>
            </div>
        </div>

        <div class="card shadow">
            <div class="card-body">
                <table class="table table-striped align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Usuario</th>
                            <th>Rol</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($usuarios as $u): ?>
                        <tr>
                            <td><?php echo $u['usuario_id']; ?></td>
                            <td><strong><?php echo $u['nombre_usuario']; ?></strong></td>
                            <td><span class="badge bg-info text-dark"><?php echo $u['nombre_rol']; ?></span></td>
                            <td><?php echo $u['activo'] ? '✅ Activo' : '❌ Inactivo'; ?></td>
                            <td>
                                <a href="editar_usuario.php?id=<?php echo $u['usuario_id']; ?>" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i> Editar
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalNuevoUsuario" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="guardar_usuario.php" method="POST" class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Registrar Nuevo Personal</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-modal="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nombre de Usuario</label>
                        <input type="text" name="nombre_usuario" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="password" name="contrasena" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Rol del Sistema</label>
                        <select name="rol_id" class="form-select" required>
                            <?php foreach($roles as $rol): ?>
                                <option value="<?php echo $rol['rol_id']; ?>"><?php echo $rol['nombre_rol']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-success">Guardar Usuario</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>