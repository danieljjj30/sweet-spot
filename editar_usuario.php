<?php
require 'auth.php';
soloAdmin(); // <--- Si es vendedor o cliente, el sistema lo rebota
require 'config.php';

// 1. Obtener datos del usuario a editar
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM usuario_sistema WHERE usuario_id = ?");
    $stmt->execute([$id]);
    $user = $stmt->fetch();

    if (!$user) {
        die("Usuario no encontrado.");
    }
}

// 2. Procesar la actualización
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre_usuario = $_POST['nombre_usuario'];
    $rol_id = $_POST['rol_id'];
    $activo = isset($_POST['activo']) ? 1 : 0;
    $password = $_POST['password'];

    try {
        if (!empty($password)) {
            // Si el admin escribió una nueva contraseña, la hasheamos con SHA256
            $password_hash = hash('sha256', $password);
            $sql = "UPDATE usuario_sistema SET nombre_usuario = ?, rol_id = ?, activo = ?, password_hash = ? WHERE usuario_id = ?";
            $params = [$nombre_usuario, $rol_id, $activo, $password_hash, $id];
        } else {
            // Si dejó el campo de contraseña vacío, no la actualizamos
            $sql = "UPDATE usuario_sistema SET nombre_usuario = ?, rol_id = ?, activo = ? WHERE usuario_id = ?";
            $params = [$nombre_usuario, $rol_id, $activo, $id];
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        header("Location: usuarios.php?msj=UsuarioActualizado");
        exit();
    } catch (PDOException $e) {
        $error = "Error al actualizar: " . $e->getMessage();
    }
}

// Obtener roles para el desplegable
$roles = $pdo->query("SELECT * FROM rol")->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuario | Sweet Spot</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow border-0 p-4">
                    <h3 class="text-center mb-4">Editar Usuario</h3>
                    
                    <?php if(isset($error)): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nombre de Usuario</label>
                            <input type="text" name="nombre_usuario" class="form-control" 
                                   value="<?php echo htmlspecialchars($user['nombre_usuario']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Rol en el Sistema</label>
                            <select name="rol_id" class="form-select">
                                <?php foreach($roles as $r): ?>
                                    <option value="<?php echo $r['rol_id']; ?>" <?php echo ($user['rol_id'] == $r['rol_id']) ? 'selected' : ''; ?>>
                                        <?php echo $r['nombre_rol']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Nueva Contraseña (Opcional)</label>
                            <input type="password" name="password" class="form-control" 
                                   placeholder="Dejar vacío para no cambiar">
                            <small class="text-muted">Solo escribe aquí si deseas cambiar la clave del usuario.</small>
                        </div>

                        <div class="mb-4">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="activo" 
                                       id="estado" <?php echo ($user['activo']) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="estado">Usuario Activo</label>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                            <a href="usuarios.php" class="btn btn-light">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>