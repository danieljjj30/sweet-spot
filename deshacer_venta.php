<?php
require 'auth.php';
require 'config.php';
soloStaff(); // Vendedores y Admin pueden deshacer si cometieron un error

if (isset($_GET['id'])) {
    $pedido_id = $_GET['id'];

    try {
        $pdo->beginTransaction();

        // 1. Obtener los productos y cantidades de esa venta
        $stmt = $pdo->prepare("SELECT producto_id, cantidad FROM detalle_pedido WHERE pedido_id = ?");
        $stmt->execute([$pedido_id]);
        $items = $stmt->fetchAll();

        // 2. Devolver el stock a la tabla 'producto'
        $updateStock = $pdo->prepare("UPDATE producto SET stock = stock + ? WHERE producto_id = ?");
        foreach ($items as $item) {
            $updateStock->execute([$item['cantidad'], $item['producto_id']]);
        }

        // 3. Borrar detalles y el pedido
        $pdo->prepare("DELETE FROM detalle_pedido WHERE pedido_id = ?")->execute([$pedido_id]);
        $pdo->prepare("DELETE FROM pedido WHERE pedido_id = ?")->execute([$pedido_id]);

        $pdo->commit();
        header("Location: pedidos.php?msj=Deshecho");
        exit();

    } catch (Exception $e) {
        $pdo->rollBack();
        die("Error al deshacer la venta: " . $e->getMessage());
    }
}