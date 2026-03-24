<?php
require 'auth.php';
require 'config.php';
soloStaff();

$mensaje = "";

// --- LÓGICA DE PROCESAMIENTO MASIVO ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['items_seleccionados'])) {
    $ids = $_POST['items_seleccionados'];
    $accion = $_POST['accion_masiva'];

    try {
        $pdo->beginTransaction();

        // 1. MARCAR COMO PAGADO
        if ($accion == 'pagar_masivo') {
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $pdo->prepare("UPDATE pedido SET estado = 'entregado' WHERE pedido_id IN ($placeholders)")->execute($ids);
            $mensaje = "✅ " . count($ids) . " ventas marcadas como PAGADAS.";
        } 
        
        // 2. DESHACER (BORRAR + DEVOLVER STOCK) - Solo Admin
        if ($accion == 'deshacer_masivo' && $_SESSION['rol'] == 1) {
            foreach ($ids as $id) {
                // Devolver stock al inventario
                $stmtItems = $pdo->prepare("SELECT producto_id, cantidad FROM detalle_pedido WHERE pedido_id = ?");
                $stmtItems->execute([$id]);
                foreach ($stmtItems->fetchAll() as $item) {
                    $pdo->prepare("UPDATE producto SET stock = stock + ? WHERE producto_id = ?")
                        ->execute([$item['cantidad'], $item['producto_id']]);
                }
                // Borrar registros
                $pdo->prepare("DELETE FROM detalle_pedido WHERE pedido_id = ?")->execute([$id]);
                $pdo->prepare("DELETE FROM pedido WHERE pedido_id = ?")->execute([$id]);
            }
            $mensaje = "🔄 " . count($ids) . " ventas anuladas y stock restaurado.";
        }

        // 3. ELIMINAR (BORRAR PERMANENTE SIN TOCAR STOCK) - Solo Admin
        if ($accion == 'eliminar_masivo' && $_SESSION['rol'] == 1) {
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            // Borrar detalles primero por integridad referencial
            $pdo->prepare("DELETE FROM detalle_pedido WHERE pedido_id IN ($placeholders)")->execute($ids);
            $pdo->prepare("DELETE FROM pedido WHERE pedido_id IN ($placeholders)")->execute($ids);
            $mensaje = "🗑️ " . count($ids) . " registros eliminados permanentemente.";
        }

        $pdo->commit();
    } catch (Exception $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        $mensaje = "❌ Error: " . $e->getMessage();
    }
}

// Consulta de pedidos
$pedidos = $pdo->query("SELECT p.*, c.nombre, c.apellido 
                        FROM pedido p 
                        JOIN cliente c ON p.cliente_id = c.cliente_id 
                        ORDER BY p.pedido_id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pedidos | Sweet Spot</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        .bg-pendiente { background-color: #fff9db !important; }
        .table-card { border-radius: 15px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .sticky-tools { position: sticky; top: 0; z-index: 1000; background: #f8f9fa; padding: 15px 0; border-bottom: 1px solid #dee2e6; }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark px-4 shadow">
    <a class="navbar-brand fw-bold text-warning" href="index.php">🍯 SWEET SPOT</a>
    <a href="index.php" class="btn btn-outline-light btn-sm">Volver al Panel</a>
</nav>

<div class="container mt-4 pb-5">
    <?php if($mensaje): ?>
        <div class="alert alert-info shadow-sm alert-dismissible fade show">
            <?php echo $mensaje; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <form action="pedidos.php" method="POST" id="formPedidos">
        
        <div class="sticky-tools mb-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="fw-bold mb-0">Historial de Ventas</h4>
                    <small class="text-muted">Selecciona registros para realizar acciones en masa</small>
                </div>
                <div class="d-flex gap-2">
                    <select name="accion_masiva" id="accionSelect" class="form-select form-select-sm w-auto border-primary" required>
                        <option value="">-- Acciones --</option>
                        <option value="pagar_masivo">✅ Marcar como PAGADO</option>
                        <?php if($_SESSION['rol'] == 1): ?>
                            <option value="deshacer_masivo" class="text-danger">🔄 DESHACER (Borrar + Devolver Stock)</option>
                            <option value="eliminar_masivo" class="text-danger fw-bold">🗑️ ELIMINAR (Solo borrar registro)</option>
                        <?php endif; ?>
                    </select>
                    <button type="submit" class="btn btn-primary btn-sm px-4" onclick="return confirmarAccion()">Aplicar</button>
                </div>
            </div>
        </div>

        <div class="card table-card border-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark text-center">
                        <tr>
                            <th width="40"><input type="checkbox" id="selectAll" class="form-check-input"></th>
                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Total</th>
                            <th>Estado</th>
                            <th>Fecha</th>
                            <th>Pago/Ref</th>
                        </tr>
                    </thead>
                    <tbody class="text-center">
                        <?php foreach($pedidos as $p): ?>
                        <tr class="<?php echo ($p['estado'] == 'pendiente') ? 'bg-pendiente' : ''; ?>">
                            <td><input type="checkbox" name="items_seleccionados[]" value="<?php echo $p['pedido_id']; ?>" class="form-check-input itemCheck"></td>
                            <td class="fw-bold">#<?php echo $p['pedido_id']; ?></td>
                            <td><?php echo $p['nombre'] . " " . $p['apellido']; ?></td>
                            <td class="fw-bold text-success">$<?php echo number_format($p['total'], 2); ?></td>
                            <td>
                                <?php if($p['estado'] == 'pendiente'): ?>
                                    <span class="badge bg-warning text-dark"><i class="bi bi-clock"></i> PENDIENTE</span>
                                <?php else: ?>
                                    <span class="badge bg-success"><i class="bi bi-check-circle"></i> PAGADO</span>
                                <?php endif; ?>
                            </td>
                            <td class="small text-muted"><?php echo date('d/m/y H:i', strtotime($p['fecha_pedido'])); ?></td>
                            <td class="small"><?php echo $p['direccion_envio']; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </form>
</div>

<script>
    // Seleccionar todos los checkboxes
    document.getElementById('selectAll').addEventListener('change', function() {
        document.querySelectorAll('.itemCheck').forEach(cb => cb.checked = this.checked);
    });

    function confirmarAccion() {
        const accion = document.getElementById('accionSelect').value;
        const total = document.querySelectorAll('.itemCheck:checked').length;

        if (total === 0) {
            alert("⚠️ Selecciona al menos una venta.");
            return false;
        }

        if (accion === 'eliminar_masivo') {
            return confirm(`❗ ¿ESTÁS SEGURO?\nVas a eliminar ${total} registros permanentemente.\nEsto NO devolverá los productos al inventario.`);
        }
        
        if (accion === 'deshacer_masivo') {
            return confirm(`🔄 ¿Confirmar anulación?\nSe borrarán ${total} ventas y los productos volverán al stock.`);
        }

        return true;
    }
</script>

</body>
</html>