<?php
require 'auth.php';
soloStaff();
require 'config.php';

// 1. Configurar zona horaria (Ajusta según tu ubicación)
date_default_timezone_set('America/Caracas');
$hoy = date('Y-m-d');

// 2. Total de ventas de HOY (Usamos DATE() para ignorar la hora en la comparación)
try {
    $stmt_hoy = $pdo->prepare("SELECT SUM(total) as total_hoy FROM pedido WHERE DATE(fecha_pedido) = ?");
    $stmt_hoy->execute([$hoy]);
    $res_hoy = $stmt_hoy->fetch();
    $ventas_hoy = $res_hoy['total_hoy'] ?: 0;

    // 3. Resumen de ventas de los últimos 7 días (Historial diario)
    $sql_historial = "SELECT DATE(fecha_pedido) as fecha, SUM(total) as total_dia, COUNT(*) as cant_ventas 
                      FROM pedido 
                      GROUP BY DATE(fecha_pedido) 
                      ORDER BY fecha DESC 
                      LIMIT 7";
    $historial_diario = $pdo->query($sql_historial)->fetchAll();

    // 4. Productos con stock crítico (Menos de 6 unidades)
    $productos_criticos = $pdo->query("SELECT COUNT(*) FROM producto WHERE stock <= 5 AND activo = 1")->fetchColumn();

} catch (PDOException $e) {
    die("Error en la base de datos: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sweet Spot | Panel de Control</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', Roboto, sans-serif; }
        .navbar { background: #2d3436; box-shadow: 0 2px 10px rgba(0,0,0,0.2); }
        
        .stat-card {
            border: none; border-radius: 15px;
            transition: transform 0.3s;
        }
        .stat-card:hover { transform: translateY(-5px); }

        .menu-card {
            border: none; border-radius: 20px; transition: all 0.3s ease;
            cursor: pointer; text-decoration: none; display: flex;
            flex-direction: column; align-items: center; justify-content: center;
            height: 180px; color: white; text-align: center;
        }
        .menu-card:hover { transform: scale(1.02); box-shadow: 0 10px 20px rgba(0,0,0,0.15); }
        
        .bg-sweet-green { background: linear-gradient(45deg, #2ecc71, #27ae60); }
        .bg-sweet-blue { background: linear-gradient(45deg, #3498db, #2980b9); }
        .bg-sweet-orange { background: linear-gradient(45deg, #e67e22, #d35400); }
        .bg-sweet-purple { background: linear-gradient(45deg, #9b59b6, #8e44ad); }

        .table-container { background: white; border-radius: 15px; overflow: hidden; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold text-warning" href="index.php">
            <i class="bi bi-shop me-2"></i>🍯 SWEET SPOT POS
        </a>
        <div class="d-flex align-items-center">
            <div class="text-light me-3 d-none d-md-block">
                <small class="text-muted">Usuario:</small> <strong><?php echo $_SESSION['nombre']; ?></strong>
            </div>
            <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-3">Salir</a>
        </div>
    </div>
</nav>

<div class="container pb-5">

    <?php if(isset($_GET['msj']) && $_GET['msj'] == 'VentaExitosa'): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-check-circle-fill fs-4 me-3"></i>
                <div>
                    <strong>¡Venta procesada con éxito!</strong><br>
                    Pedido #<?php echo $_GET['id']; ?> | Monto: $<?php echo number_format($_GET['monto'], 2); ?>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card stat-card shadow-sm p-4 border-start border-success border-5">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-0 fw-bold text-uppercase small">Ventas de Hoy</p>
                        <h2 class="fw-bold text-success mb-0">$<?php echo number_format($ventas_hoy, 2); ?></h2>
                    </div>
                    <i class="bi bi-currency-dollar fs-1 text-success opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card stat-card shadow-sm p-4 border-start border-danger border-5">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-0 fw-bold text-uppercase small">Alertas de Stock</p>
                        <h2 class="fw-bold text-danger mb-0"><?php echo $productos_criticos; ?> <span class="fs-6 fw-normal">agotándose</span></h2>
                    </div>
                    <i class="bi bi-exclamation-triangle fs-1 text-danger opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-6 col-md-3">
            <a href="ventas.php" class="card menu-card bg-sweet-green shadow-sm">
                <i class="bi bi-plus-circle-dotted display-5 mb-2"></i>
                <span class="fw-bold">NUEVA VENTA</span>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="inventario.php" class="card menu-card bg-sweet-blue shadow-sm">
                <i class="bi bi-box-seam display-5 mb-2"></i>
                <span class="fw-bold">INVENTARIO</span>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="pedidos.php" class="card menu-card bg-sweet-orange shadow-sm">
                <i class="bi bi-receipt-cutoff display-5 mb-2"></i>
                <span class="fw-bold">HISTORIAL</span>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <?php if($_SESSION['rol'] == 1): ?>
                <a href="usuarios.php" class="card menu-card bg-sweet-purple shadow-sm">
                    <i class="bi bi-people display-5 mb-2"></i>
                    <span class="fw-bold">USUARIOS</span>
                </a>
            <?php else: ?>
                <div class="card menu-card bg-secondary opacity-50 shadow-sm" style="cursor: not-allowed;">
                    <i class="bi bi-lock display-5 mb-2"></i>
                    <span class="fw-bold">BLOQUEADO</span>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="table-container shadow-sm border">
        <div class="p-3 bg-white border-bottom d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold text-dark">
                <i class="bi bi-calendar-check me-2 text-primary"></i>Registro de Ventas Diarias
            </h5>
            <span class="badge bg-light text-dark border">Últimos 7 días</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Fecha</th>
                        <th>Cant. Ventas</th>
                        <th class="text-end pe-4">Total Diario</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($historial_diario)): ?>
                        <tr>
                            <td colspan="3" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox display-6"></i><br>No hay ventas registradas aún.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach($historial_diario as $dia): ?>
                        <tr>
                            <td class="ps-4 fw-bold text-dark">
                                <?php echo date('d / m / Y', strtotime($dia['fecha'])); ?>
                                <?php if($dia['fecha'] == $hoy) echo '<span class="badge bg-info ms-2">Hoy</span>'; ?>
                            </td>
                            <td>
                                <span class="badge rounded-pill bg-light text-dark border">
                                    <?php echo $dia['cant_ventas']; ?> transacciones
                                </span>
                            </td>
                            <td class="text-end pe-4 fw-bold text-success fs-5">
                                $<?php echo number_format($dia['total_dia'], 2); ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>