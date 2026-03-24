<?php
require 'auth.php';
soloAdmin(); 
require 'config.php';
$id = $_GET['id'];
$mensaje = "";
$error = false;

// 1. Cargar datos del producto
$stmt = $pdo->prepare("SELECT * FROM producto WHERE producto_id = ?");
$stmt->execute([$id]);
$p = $stmt->fetch();

// 2. Procesar el formulario
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $clave_confirmacion = $_POST['clave_seguridad'];

    // VALIDACIÓN DE LA CLAVE DE SEGURIDAD
    if ($clave_confirmacion !== CLAVE_AUTORIZACION) {
        $mensaje = "❌ CLAVE DE SEGURIDAD INCORRECTA. No se realizaron cambios.";
        $error = true;
    } else {
        // Si la clave es correcta, procedemos a actualizar
        $nombre = $_POST['nombre'];
        $precio = $_POST['precio'];
        $stock = $_POST['stock'];
        $cat = $_POST['categoria_id'];
        $activo = isset($_POST['activo']) ? 1 : 0;

        try {
            $sql = "UPDATE producto SET nombre=?, precio=?, stock=?, categoria_id=?, activo=? WHERE producto_id=?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nombre, $precio, $stock, $cat, $activo, $id]);
            
            header("Location: inventario.php?msj=EditadoConExito");
            exit();
        } catch (PDOException $e) {
            $mensaje = "Error: " . $e->getMessage();
            $error = true;
        }
    }
}

$categorias = $pdo->query("SELECT * FROM categoria")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Editar con Seguridad | Sweet Spot</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="card mx-auto shadow-lg" style="max-width: 500px; border-radius: 15px;">
            <div class="card-header bg-dark text-white text-center">
                <h4 class="mb-0">Edición Segura</h4>
            </div>
            <div class="card-body p-4">
                
                <?php if($mensaje): ?>
                    <div class="alert <?php echo $error ? 'alert-danger' : 'alert-success'; ?>">
                        <?php echo $mensaje; ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nombre del Producto</label>
                        <input type="text" name="nombre" class="form-control" value="<?php echo $p['nombre']; ?>" required>
                    </div>

                    <div class="row mb-3">
                        <div class="col">
                            <label class="form-label fw-bold">Precio ($)</label>
                            <input type="number" step="0.01" name="precio" class="form-control" value="<?php echo $p['precio']; ?>" required>
                        </div>
                        <div class="col">
                            <label class="form-label fw-bold">Stock</label>
                            <input type="number" name="stock" class="form-control" value="<?php echo $p['stock']; ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Categoría</label>
                        <select name="categoria_id" class="form-select">
                            <?php foreach($categorias as $c): ?>
                                <option value="<?php echo $c['categoria_id']; ?>" <?php echo ($p['categoria_id'] == $c['categoria_id']) ? 'selected' : ''; ?>>
                                    <?php echo $c['nombre']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="p-3 mb-4 border border-warning bg-light rounded text-center">
                        <label class="form-label fw-bold text-danger">🔑 CLAVE DE AUTORIZACIÓN</label>
                        <input type="password" name="clave_seguridad" class="form-control text-center" 
                               placeholder="Ingrese PIN para guardar" required>
                        <small class="text-muted">Se requiere permiso del administrador.</small>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-warning fw-bold">Confirmar y Guardar Cambios</button>
                        <a href="inventario.php" class="btn btn-link">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>