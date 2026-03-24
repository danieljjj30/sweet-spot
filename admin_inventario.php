<?php
session_start();
require 'config.php';
if ($_SESSION['rol'] != 1) die("Acceso denegado"); // Solo Admin

// Consulta de stock crítico que definiste en el punto 8
$query = "SELECT nombre, stock, precio FROM producto WHERE stock <= 10 AND activo = TRUE ORDER BY stock ASC";
$criticos = $pdo->query($query)->fetchAll();
?>

<h3>Alertas de Inventario Crítico</h3>
<table border="1" cellpadding="10" style="width:100%; border-collapse: collapse;">
    <tr style="background: #c0392b; color: white;">
        <th>Producto</th>
        <th>Stock Actual</th>
        <th>Precio</th>
        <th>Acción</th>
    </tr>
    <?php foreach($criticos as $c): ?>
    <tr>
        <td><?php echo $c['nombre']; ?></td>
        <td style="color:red; font-weight:bold;"><?php echo $c['stock']; ?> unidades</td>
        <td>$<?php echo $c['precio']; ?></td>
        <td><button>Reponer Stock</button></td>
    </tr>
    <?php endforeach; ?>
</table>