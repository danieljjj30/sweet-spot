<?php
// 1. SEGURIDAD: Verifica si el usuario está logueado

require 'auth.php';
soloStaff(); // Esto impedirá que si un cliente escribe "inventario.php" en la URL, pueda entrar.
// 2. CONEXIÓN: Carga la configuración de la base de datos
require 'config.php';

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $desc = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];
    $cat = $_POST['categoria_id'];
    
    // --- LÓGICA DE SUBIDA DE IMAGEN ---
    $nombre_imagen = "default.png"; // Imagen por defecto
    
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
        $ruta_destino = "img/";
        
        // Creamos la carpeta si no existe
        if (!file_exists($ruta_destino)) {
            mkdir($ruta_destino, 0777, true);
        }

        // Obtenemos la extensión del archivo (jpg, png, etc)
        $ext = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
        // Generamos un nombre único para evitar duplicados: ej: prod_65f123abc.jpg
        $nombre_imagen = "prod_" . uniqid() . "." . $ext;
        
        // Movemos el archivo de la memoria temporal a nuestra carpeta img/
        move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta_destino . $nombre_imagen);
    }

    // --- GUARDAR EN BASE DE DATOS ---
    try {
        $sql = "INSERT INTO producto (nombre, descripcion, precio, stock, categoria_id, imagen, activo) 
                VALUES (?, ?, ?, ?, ?, ?, 1)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nombre, $desc, $precio, $stock, $cat, $nombre_imagen]);
        
        header("Location: inventario.php?msj=AgregadoExitoso");
        exit();
    } catch (PDOException $e) {
        $mensaje = "Error al guardar: " . $e->getMessage();
    }
}

// Obtener categorías actuales de la base de datos
$categorias = $pdo->query("SELECT * FROM categoria ORDER BY nombre ASC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Producto | Sweet Spot</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #fff9f2; }
        .card-form { border-radius: 20px; border: none; }
        .btn-save { background-color: #e67e22; color: white; border: none; }
        .btn-save:hover { background-color: #d35400; }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card card-form shadow-lg p-4">
                    <h2 class="text-center fw-bold mb-4" style="color: #e67e22;">🍭 Nuevo Producto</h2>
                    
                    <?php if($mensaje): ?>
                        <div class="alert alert-danger"><?php echo $mensaje; ?></div>
                    <?php endif; ?>

                    <form method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label class="form-label fw-bold">Nombre del Producto</label>
                                <input type="text" name="nombre" class="form-control" placeholder="Ej: Galletas de Chocolate" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Categoría</label>
                                <select name="categoria_id" class="form-select" required>
                                    <option value="">Seleccionar...</option>
                                    <?php foreach($categorias as $c): ?>
                                        <option value="<?php echo $c['categoria_id']; ?>">
                                            <?php echo htmlspecialchars($c['nombre']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Precio de Venta ($)</label>
                                <input type="number" step="0.01" name="precio" class="form-control" placeholder="0.00" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Cantidad Inicial (Stock)</label>
                                <input type="number" name="stock" class="form-control" placeholder="Cant." required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Descripción Corta</label>
                            <textarea name="descripcion" class="form-control" rows="2" placeholder="Detalles del producto..."></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">📸 Foto del Producto</label>
                            <input type="file" name="imagen" class="form-control" accept="image/*">
                            <small class="text-muted">Formatos sugeridos: JPG, PNG o WebP.</small>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-save btn-lg py-3 fw-bold">Guardar y Publicar</button>
                            <a href="inventario.php" class="btn btn-light text-muted">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>