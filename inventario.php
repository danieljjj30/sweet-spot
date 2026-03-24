<?php
require 'auth.php';
require 'config.php';
soloStaff();

// 1. Obtener productos
// Ordenamos por 'activo' DESC para que los inactivos (stock 0) queden al final
// Y luego por 'stock' ASC para que veas primero lo que se está agotando
try {
    $stmt = $pdo->query("SELECT p.*, c.nombre as cat_nombre 
                         FROM producto p 
                         LEFT JOIN categoria c ON p.categoria_id = c.categoria_id 
                         ORDER BY p.activo DESC, p.stock ASC");
    $inventario = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Error en la base de datos: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario | Sweet Spot</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f7f6; }
        .table-container { 
            background: white; 
            border-radius: 15px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.05); 
            overflow: hidden; 
        }
        .item-agotado { 
            background-color: #f8f9fa !important; 
            color: #adb5bd; 
        }
        .img-preview {
            width: 45px;
            height: 45px;
            object-fit: cover;
            border-radius: 8px;
            background: #eee;
        }
        .badge-stock { font-size: 0.85rem; padding: 0.5em 0.8em; }
    </style>
</head>
<body>

    <nav class="navbar navbar-dark bg-dark px-4 shadow-sm">
        <a class="navbar-brand fw-bold text-warning" href="index.php">
            <i class="bi bi-box-seam me-2"></i>CONTROL DE INVENTARIO
        </a>
        <div class="d-flex gap-2">
            <a href="agregar_producto.php" class="btn btn-warning btn-sm fw-bold">
                <i class="bi bi-plus-lg"></i> Nuevo Producto
            </a>
            <a href="index.php" class="btn btn-outline-light btn-sm">Volver</a>
        </div>
    </nav>

    <div class="container mt-4 pb-5">
        
        <div class="row mb-4">
            <div class="col-md-8">
                <h3 class="fw-bold">Existencias en Almacén</h3>
                <p class="text-muted">Los productos con stock 0 se desactivan automáticamente de la tienda.</p>
            </div>
            <div class="col-md-4 text-end">
                <div class="card p-2 shadow-sm border-0">
                    <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 10px;">Total de Variedad</small>
                    <span class="h4 mb-0 fw-bold"><?php echo count($inventario); ?> Items</span>
                </div>
            </div>
        </div>

        <div class="table-container border">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Producto</th>
                            <th>Categoría</th>
                            <th>Precio</th>
                            <th>Stock Disponible</th>
                            <th>Estado</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($inventario as $i): 
                            $esAgotado = ($i['stock'] <= 0);
                            $claseFila = $esAgotado ? 'item-agotado' : '';
                        ?>
                        <tr class="<?php echo $claseFila; ?>">
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="img-preview me-3 d-flex align-items-center justify-content-center border">
                                        <i class="bi bi-image text-muted"></i>
                                    </div>
                                    <div>
                                        <span class="fw-bold d-block"><?php echo $i['nombre']; ?></span>
                                        <small class="text-muted">ID: #<?php echo $i['producto_id']; ?></small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">
                                    <?php echo $i['cat_nombre'] ?: 'Sin categoría'; ?>
                                </span>
                            </td>
                            <td class="fw-bold text-dark">
                                $<?php echo number_format($i['precio'], 2); ?>
                            </td>
                            <td>
                                <?php if($esAgotado): ?>
                                    <span class="badge bg-secondary badge-stock">
                                        <i class="bi bi-x-circle me-1"></i> Sin Existencias
                                    </span>
                                <?php elseif($i['stock'] <= 5): ?>
                                    <span class="badge bg-danger badge-stock">
                                        <i class="bi bi-exclamation-triangle me-1"></i> Crítico: <?php echo $i['stock']; ?>
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-success badge-stock">
                                        <i class="bi bi-check2-all me-1"></i> <?php echo $i['stock']; ?> unidades
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($i['activo'] == 1): ?>
                                    <span class="text-success small fw-bold"><i class="bi bi-eye"></i> Visible</span>
                                <?php else: ?>
                                    <span class="text-muted small fw-bold"><i class="bi bi-eye-slash"></i> Oculto</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center pe-4">
                                <a href="editar_stock.php?id=<?php echo $i['producto_id']; ?>" 
                                   class="btn btn-sm <?php echo $esAgotado ? 'btn-primary' : 'btn-outline-primary'; ?> rounded-pill px-3 fw-bold">
                                    <i class="bi bi-pencil-square me-1"></i> Ajustar Stock
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php if(empty($inventario)): ?>
            <div class="text-center py-5">
                <i class="bi bi-box2 display-1 text-muted"></i>
                <p class="mt-3 text-muted">No hay productos registrados en el sistema.</p>
                <a href="agregar_producto.php" class="btn btn-warning fw-bold">Agregar mi primer producto</a>
            </div>
        <?php endif; ?>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>