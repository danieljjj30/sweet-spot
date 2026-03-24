<?php
require 'auth.php';
soloStaff();
require 'config.php';

if (!isset($_POST['items_json']) || empty($_POST['items_json'])) {
    header("Location: ventas.php");
    exit();
}

$items = json_decode($_POST['items_json'], true);
$total = $_POST['total_venta'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Finalizar Venta | Sweet Spot</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; }
        .card-confirm { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card card-confirm p-4">
                <h3 class="fw-bold mb-4 text-center">Confirmar Transacción</h3>
                
                <form action="guardar_venta_final.php" method="POST">
                    <input type="hidden" name="items_json" value='<?php echo $_POST['items_json']; ?>'>
                    
                    <div class="alert alert-dark text-center">
                        <span class="h2 fw-bold">$<?php echo number_format($total, 2); ?></span>
                    </div>

                    <div class="mb-4 p-3 border rounded bg-light">
                        <label class="fw-bold mb-2">Estado de la Venta:</label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="estado_pago" id="p1" value="entregado" checked>
                            <label class="form-check-label text-success fw-bold" for="p1">PAGADO (Finalizado)</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="estado_pago" id="p2" value="pendiente">
                            <label class="form-check-label text-danger fw-bold" for="p2">PENDIENTE (Cuentas por cobrar)</label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="fw-bold small">Método de Pago:</label>
                        <select name="metodo" class="form-select form-select-lg">
                            <option value="Efectivo">Efectivo</option>
                            <option value="Transferencia">Transferencia / Pago Móvil</option>
                            <option value="Divisas">Divisas (Dólares)</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="fw-bold small">Referencia / Nota:</label>
                        <input type="text" name="referencia" class="form-control" placeholder="Opcional">
                    </div>

                    <button type="submit" class="btn btn-warning btn-lg w-100 fw-bold shadow">FINALIZAR VENTA</button>
                    <a href="ventas.php" class="btn btn-link w-100 text-muted mt-2">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>