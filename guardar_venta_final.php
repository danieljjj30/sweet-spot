<?php
require 'auth.php';
soloStaff();
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['items_json'])) {
    header("Location: ventas.php?error=Datos_No_Recibidos");
    exit();
}

$items_json = $_POST['items_json'];
$metodo     = $_POST['metodo'] ?? 'Efectivo';
$referencia = $_POST['referencia'] ?? 'N/A';
$estado_pago = $_POST['estado_pago'] ?? 'entregado'; 
$pago_info  = "[$metodo] Ref: $referencia";
$cliente_id = 1; 

try {
    // 1. Llamamos al procedimiento
    $stmt = $pdo->prepare("CALL sp_realizar_pedido(?, ?, ?)");
    $stmt->execute([$cliente_id, $pago_info, $items_json]);
    
    // 2. Extraemos los resultados (pedido_id y total)
    $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

    // --- CLAVE PARA EL ERROR 2014 ---
    // Cerramos el cursor para liberar la conexión y poder hacer más consultas
    $stmt->closeCursor(); 
    // --------------------------------

    if ($resultado && isset($resultado['pedido_id'])) {
        $pedido_id = $resultado['pedido_id'];
        $total_venta = $resultado['total'];
        
        // 3. Ahora que el cursor está cerrado, podemos hacer el UPDATE sin error
        if ($estado_pago === 'pendiente') {
            $update = $pdo->prepare("UPDATE pedido SET estado = 'pendiente' WHERE pedido_id = ?");
            $update->execute([$pedido_id]);
        }

        header("Location: index.php?msj=VentaExitosa&id=$pedido_id&monto=$total_venta");
        exit();
    } else {
        header("Location: ventas.php?error=No_Resultado_Procedimiento");
        exit();
    }

} catch (PDOException $e) {
    // Verificamos si hay transacciones activas antes de hacer rollback
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    die("Error en la venta: " . $e->getMessage());
}